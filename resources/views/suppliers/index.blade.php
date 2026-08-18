
@include('common.header')






<!DOCTYPE html>
<html>
<head>
    <title>Suppliers List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>




<div class="container-fluid">
<div class="row">




@include('common.sidebar')






 <div class="col-md-9 col-lg-10 p-4">

<div class="d-flex justify-content-between align-items-center mb-3">

    <h1 class="mb-3">Suppliers</h1>

    <a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">
        Add New Supplier
    </a>

</div>



<div class="card shadow-sm">
<div class="card-body">


    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($suppliers as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->phone }}</td>
                <td>{{ $s->address }}</td>
                <td>

                    <a href="{{ url('/suppliers/'.$s->id.'/edit') }}" 
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form method="POST" 
                          action="{{ url('/suppliers/'.$s->id) }}" 
                          class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" 
                                class="btn btn-danger btn-sm"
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
