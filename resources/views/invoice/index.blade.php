
@include('common.header')





<!DOCTYPE html>
<html>
<head>
    <title>All Invoices</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">





    @include('common.sidebar')









        <!-- Content Area -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>All Invoices</h2>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Customer / Supplier</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th width="120">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($invoices as $invoice)
                                    <tr>
                                        <td>{{ $invoice->id }}</td>

                                        <td>
                                            @if($invoice->customer)
                                                {{ $invoice->customer->name }}
                                                <span class="badge bg-primary">Customer</span>
                                            @elseif($invoice->supplier)
                                                {{ $invoice->supplier->name }}
                                                <span class="badge bg-info">Supplier</span>
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td>{{ $invoice->invoice_date }}</td>

                                        <td>
                                            ₹ {{ number_format($invoice->total_amount,2) }}
                                        </td>

                                        <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('invoices.show', $invoice->id) }}"
                                               class="btn btn-sm btn-success">
                                                View Bill
                                            </a>






                                            <a href="{{ route('invoice.pdf', $invoice->id) }}"
                                               class="btn btn-sm btn-danger">
                                                PDF
                                            </a>

                                        </div>

                                        </td>




                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No invoices found.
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
</div>






@include('common.footer')
