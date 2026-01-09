<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('products.index',['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
                $validator = Validator::make($request->all(), [
                    'name'   => 'required',
                    'sku'    => 'required|unique:products,sku',
                    'price'  => 'required|numeric|min:0',
                    'status' => 'required',
                    'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                ]);

                if ($validator->fails()) {
                    return redirect()
                        ->route('products.create')
                        ->withErrors($validator)
                        ->withInput();
                }

                $product = new Product();
                $product->name = $request->input('name');
                $product->sku = $request->input('sku');
                $product->price = $request->input('price');
                $product->status = $request->input('status');  
                $product->save();

                if ($request->hasFile('image')) {
                    $image = $request->file('image');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('uploads/products'), $imageName);
                    $product->image = $imageName;
                    $product->save();
                }

                return redirect()
                    ->route('products.index')
                    ->with('success', 'Product created successfully.');
   }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('products.edit', ['product' => $product]);
}

/**
 * Update the specified resource in storage.
 */
public function update($id, Request $request)
{
    $product = Product::findOrFail($id);
    $oldImage = $product->image;

    // Fix: Exclude current product from unique SKU validation
    $validator = Validator::make($request->all(), [
        'name'   => 'required',
        'sku'    => 'required|unique:products,sku,' . $id,
        'price'  => 'required|numeric|min:0',
        'status' => 'required',
        'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()
            ->route('products.edit', $product->id)
            ->withErrors($validator)
            ->withInput();
    }

    // Update basic fields
    $product->name = $request->input('name');
    $product->sku = $request->input('sku');
    $product->price = $request->input('price');
    $product->status = $request->input('status');  
    
    // Handle image upload
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if($oldImage != null && File::exists(public_path('uploads/products/' . $oldImage))) {
            File::delete(public_path('uploads/products/' . $oldImage));
        }

        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/products'), $imageName);
        $product->image = $imageName;
    }

    // Save once at the end
    $product->save();

    return redirect()
        ->route('products.index')
        ->with('success', 'Product updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    try {
        $product = Product::findOrFail($id);

        // Delete image if exists
        if($product->image != null && File::exists(public_path('uploads/products/' . $product->image))) {
            File::delete(public_path('uploads/products/' . $product->image));
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
            
    } catch (\Exception $e) {
        return redirect()
            ->route('products.index')
            ->with('error', 'Failed to delete product. Please try again.');
    }
}
}
