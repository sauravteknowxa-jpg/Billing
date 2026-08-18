
@include('common.header')











<!DOCTYPE html>
<html>
<head>
    <title>View Invoice</title>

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

                    <div class="d-flex justify-content-between mb-4">
                        <h3>Invoice Details</h3>
                        <a href="{{ route('invoices.index') }}" 
                           class="btn btn-secondary btn-sm">
                            Back
                        </a>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p><strong>Customer:</strong><br>
                                {{ $invoice->customer->name }}
                            </p>
                        </div>

                        <!-- <div class="col-md-4">
                            <p><strong>Supplier:</strong><br>
                                {{ $invoice->items[0]->product->supplier->name ?? 'N/A' }}
                            </p>
                        </div> -->

                        <div class="col-md-4">
                            <p><strong>Date:</strong><br>
                                {{ $invoice->invoice_date }}
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹ {{ number_format($item->price,2) }}</td>
                                    <td>₹ {{ number_format($item->total,2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">
                                        Grand Total
                                    </th>
                                    <th>
                                        ₹ {{ number_format($invoice->total_amount,2) }}
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>






@include('common.footer')
