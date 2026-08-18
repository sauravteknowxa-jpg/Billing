
@include('common.header')




<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">



    @include('common.sidebar')










        <!-- Right Content -->
        <div class="col-md-9 col-lg-10 p-4">

            <h2 class="mb-4">Edit Customer</h2>

            <div class="card p-4 shadow-sm">






                <form method="POST" action="{{ route('customers.update', $customer->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" class="form-control" name="name"
                               value="{{ $customer->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone"
                               value="{{ $customer->phone }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="{{ $customer->email }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control"
                                  name="address">{{ $customer->address }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Update Customer
                    </button>

                    <a href="{{ route('customers.index') }}"
                       class="btn btn-secondary ms-2">
                        Back
                    </a>

                </form>





                

            </div>

        </div>






    </div>
</div>






@include('common.footer')
