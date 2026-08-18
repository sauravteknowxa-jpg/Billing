
@include('common.header')






 <!DOCTYPE html>
<html>
<head>
    <title>Customers List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">

    @include('common.sidebar')







        <!-- Right Content -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Customers</h2>
                <a href="{{ route('customers.create') }}"
                   class="btn btn-primary">
                    + Add Customer
                </a>
            </div>




            <div class="card shadow-sm">
                <div class="card-body">

                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($customers as $index => $c)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $c->name }}</td>
                                    <td>{{ $c->phone }}</td>
                                    <td>{{ $c->email }}</td>
                                    <td>{{ $c->address }}</td>
                                    <td>
                                        <a href="{{ route('customers.edit', $c->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('customers.destroy', $c->id) }}"
                                              style="display:inline;">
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
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        No customers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>
            </div>





            

        </div>

    </div>
</div>






@include('common.footer')
