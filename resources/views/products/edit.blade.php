
@include('common.header')








<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">




    
    @include('common.sidebar')






        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">Edit Product</h5>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('products.update',$product->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text"
                                   class="form-control"
                                   name="name"
                                   value="{{ $product->name }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="text"
                                   class="form-control"
                                   name="price"
                                   value="{{ $product->price }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="text"
                                   class="form-control"
                                   name="stock"
                                   value="{{ $product->stock }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">-- Select Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                ← Back
                            </a>

                            <button type="submit" class="btn btn-success">
                                Update Product
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>





@include('common.footer')
