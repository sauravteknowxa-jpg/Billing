
@include('common.header')






<!DOCTYPE html>
<html>
<head>
    <title>Add Supplier</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<body>


<div class="container-fluid">
<div class="row">


@include('common.sidebar')



<!-- Content (Right Side) -->
<div class="col-md-9 col-lg-10 p-4">

<h2>Add New Supplier</h2>


<form action="{{ route('suppliers.store') }}" method="POST">
    @csrf

    <div class="mb-3">
                    <label class="form-label">Name:</label>
                    <input type="text" class="form-control" name="name" placeholder="Customer Name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone:</label>
                    <input type="text" class="form-control" name="phone" placeholder="Phone" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address:</label>
                    <textarea class="form-control" name="address" placeholder="Address"></textarea>
                </div>
    <button type="submit" class="btn btn-primary">Save Supplier</button>

<a href="{{ url('suppliers') }}" class="btn btn-secondary">Back to List</a>

</form>


</div>

</div>
</div>



@include('common.footer')
