
@include('common.header')








<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">




    
    @include('common.sidebar')






        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Add New Product</h5>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('products.store') }}">
                        @csrf

                        <!-- Product Name -->
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Enter product name"
                                   required>
                        </div>

                        <!-- Price -->
                        <div class="mb-3">
                            <label class="form-label">Price (₹)</label>
                            <input type="number"
                                   step="0.01"
                                   name="price"
                                   class="form-control"
                                   placeholder="Enter price"
                                   required>
                        </div>





















                        





                        <!-- Stock -->
                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number"
                                   name="stock"
                                   class="form-control"
                                   placeholder="Enter stock"
                                   required>
                        </div>




























                        <!-- Supplier -->
                        <div class="mb-3">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id"
                                    class="form-select"
                                    required>
                                <option value="">-- Select Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">
                                        {{ $supplier->name }} - {{ $supplier->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('products.index') }}"
                               class="btn btn-secondary">
                                ← Back
                            </a>

                            <button type="submit"
                                    class="btn btn-success">
                                Save Product
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>




@include('common.footer')
