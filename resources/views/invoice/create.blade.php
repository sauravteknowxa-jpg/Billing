
@include('common.header')




<!DOCTYPE html>
<html>
<head>
    <title>Create Invoice</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>




<div class="container-fluid">
    <div class="row">



    @include('common.sidebar')







        <!-- Content Area -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="card shadow">
                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <h3>Create Invoice</h3>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('invoices.store') }}">
                        @csrf

                        <div class="row">



                            <!-- Customer -->
                             <div class="col-md-6 mb-3">
                                <label class="form-label">Customer</label>
                                <select name="customer_id" class="form-select" required>
                                    <option value="" disabled selected>Select Customer</option>
                                    @foreach($customers as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Supplier --> 
                             <!--                                                     
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Supplier</label>
                                <select name="supplier_id" class="form-select" required>
                                    <option value="" disabled selected>Select Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>  -->

            </div>






                        <div class="row">


                            <div class="col-12 mb-3">

                                <table class="table table-bordered" id="productTable">

                                    <thead>

                                        <tr>
                                            <th>Product</th>
                                            <th width="150">Quantity</th>
                                            <!-- <th width="100">Action</th> -->
                                        </tr>

                                    </thead>



                                    <tbody>


                                        <tr>
                                            <td>
                                                <select name="product_id[]" class="form-select" required>
                                                    <option value="">Select Product</option>
                                                    @foreach($products as $p)
                                                        <option value="{{ $p->id }}">
                                                            <!-- {{ $p->name }} -->
                                                            {{ $p->name }} (₹{{ $p->price }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td>
                                                <input type="number"
                                                    name="quantity[]"
                                                    class="form-control"
                                                    min="1"
                                                    required>
                                            </td>

                                            <!-- <td>
                                                <button type="button" class="btn btn-danger removeRow">
                                                    X
                                                </button>
                                            </td> -->

                                        </tr>


                                    </tbody>


                                </table>


                                <button type="button" class="btn btn-primary" id="addRow">
                                    + Add Product
                                </button>

                                </div>






                            <!-- Date -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Invoice Date</label>
                                <input type="date"
                                       name="invoice_date"
                                       class="form-control"
                                       value="{{ date('Y-m-d') }}">
                            </div>

                        </div>




                        <button type="submit" class="btn btn-success">
                            Create Bill
                        </button>

                        <a href="{{ route('invoices.index') }}"
                           class="btn btn-secondary ms-2">
                            Back
                        </a>

                    </form>

                </div>
            </div>

        </div>
        

    </div>
</div>








<script>
document.getElementById('addRow').addEventListener('click', function () {

    let table = document.querySelector('#productTable tbody');
    let row = table.rows[0].cloneNode(true);

    row.querySelectorAll('input').forEach(input => input.value = '');
    row.querySelectorAll('select').forEach(select => select.selectedIndex = 0);

    table.appendChild(row);
});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('removeRow')){
        let rows = document.querySelectorAll('#productTable tbody tr');
        if(rows.length > 1){
            e.target.closest('tr').remove();
        }
    }
});
</script>







@include('common.footer')
