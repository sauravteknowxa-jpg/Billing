
@include('common.header')





 <!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">




            @include('common.sidebar')




        <!-- Content (Right Side) -->
        <div class="col-md-9 col-lg-10 p-4">

            <h1>Add New Customer</h1>

            <form method="POST" action="{{ route('customers.store') }}">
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
                    <label class="form-label">Email:</label>
                    <input type="email" class="form-control" name="email" placeholder="Email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address:</label>
                    <textarea class="form-control" name="address" placeholder="Address"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save Customer</button>
                
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>

            </form>

        </div>

    </div>
</div>



@include('common.footer')


