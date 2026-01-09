<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel 12 crude</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    <div class="bg-dark text-center text-white p-3">
            <h1>CRUD</h1>
    </div>
    <div class="container">
        <div class="row">
          <div class="d-flex justify-content-end mt-3 p-0">
            <a href="{{ route('products.create') }}" class="btn btn-dark">Create</a>
          </div>
          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

            <div class="card p-0 mt-3">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4">
                        Products
                    </h4>
                </div>
                <div class="card-body shadow-lg">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @if($products->isEmpty())
                        <tr>
                          <td colspan="7" class="text-center">No products found.</td>
                        </tr>
                      @else
                        @foreach($products as $product)
                       <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                          @if(empty($product->image))
                            <img src="{{ asset('uploads/products/default.png') }}" alt="Product Image" width="50" height="50" class="rounded">
                          @else
                            <img src="{{ asset('uploads/products/' . $product->image) }}" alt="Product Image" width="50" height="50" class="rounded">
                          @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->sku }}</td>
                        <td>${{ number_format($product->price) }}</td>
                        <td>
                          @if($product->status == 'Active')
                            <span class="badge bg-success">Active</span>
                          @else
                            <span class="badge bg-secondary">Inactive</span>
                          @endif
                        </td>
                        <td class="text-center">
                          <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>

 <form action="{{ route('products.destroy', $product->id) }}"
                             class="d-inline"
                             method="POST"
                             onsubmit="return confirm('Are you sure you want to delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                          </form>
                        </td>
                      </tr>
                      @endforeach
                      @endif
                    </tbody>
                  </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>