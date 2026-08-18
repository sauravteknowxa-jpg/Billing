
@include('common.header')







<!DOCTYPE html>
<html>
<head>
    <title>Products List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">



    
    @include('common.sidebar')


        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Products</h3>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    + Add New Product
                </a>
            </div>

            <div class="card shadow">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Price (₹)</th>
                                    <th>Stock</th>
                                    <th>Supplier</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($products as $index => $p)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>₹ {{ $p->price }}</td>






                                    <td>{{ $p->stock }}

                                        @if($p->stock < 5)
                                            <span style="color:red; font-weight:bold;">
                                                (Low Stock)
                                            </span>
                                        @endif

                                    </td>







                                    <td>{{ $p->supplier->name ?? 'N/A' }}</td>
                                    <td>

                                        <a href="{{ route('products.edit', $p->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('products.destroy', $p->id) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                Delete
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>





@include('common.footer')
