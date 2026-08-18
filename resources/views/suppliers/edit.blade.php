
@include('common.header')









<!DOCTYPE html>
<html>
<head>
    <title>Edit Supplier</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<body>

<div class="container-fluid">
    <div class="row">


    
    @include('common.sidebar')








<div class="col-md-9 col-lg-10 p-4">

<h1 class="mb-4">Edit Supplier</h1>

<div class="card p-4 shadow-sm">





<form action="{{ url('/suppliers/'.$supplier->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
       <label class="form-label">Name:</label>
       <input type="text" class="form-control" name="name" 
              value="{{ $supplier->name }}">
    </div>


    <div class="mb-3">
       <label class="form-label">Phone:</label>
       <input type="text" class="form-control" name="phone" 
              value="{{ $supplier->phone }}">
    </div>


    <div class="mb-3">
       <label class="form-label">Address:</label>
       <input type="text" class="form-control" name="address" 
              value="{{ $supplier->address }}">
    </div>

    <button type="submit" class="btn btn-success">
        Update Supplier
    </button>


    
<a href="{{ route('suppliers.index') }}" 
   class="btn btn-secondary ms-2">
    Back
</a>
</form>



</div>


</div>



</div>
</div>



@include('common.footer')
