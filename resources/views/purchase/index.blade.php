
@include('common.header')








<!DOCTYPE html>
<html>
<head>
    <title>Purchase Invoice List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">



        @include('common.sidebar')



        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Purchase Invoice List</h3>
                <a href="{{ route('purchase.create') }}" class="btn btn-primary">
                    + Create New Purchase Invoice
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card shadow">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Supplier</th>
                                    <th>Date</th>
                                    <th>Total Amount (₹)</th>
                                    <th width="120">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($invoices as $invoice)
                                    <tr>
                                        <td>{{ $invoice->id }}</td>
                                        <td>{{ $invoice->supplier->name ?? 'N/A' }}</td>
                                        <td>{{ $invoice->invoice_date }}</td>
                                        <td>₹ {{ number_format($invoice->total_amount, 2) }}</td>
                                        <td>
                                        <div class="d-flex gap-2">

                                            <a href="{{ route('purchase.show', $invoice->id) }}"
                                               class="btn btn-sm btn-info text-white">
                                                View
                                            </a>


                                            <!-- <a href="{{ route('purchase.pdf', $invoice->id) }}" 
                                                class="btn btn-danger btn-sm">
                                                PDF
                                            </a>
                                             -->
                                             <a href="{{ route('purchase.pdf', $invoice->id) }}" 
                                                class="btn btn-danger btn-sm">
                                                Download PDF
                                              </a>
                                        </div>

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
