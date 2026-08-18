
@include('common.header')



 <!DOCTYPE html>
<html>
<head>
    <title>Purchase Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
    <div class="row">


    
    @include('common.sidebar')





        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Purchase Invoice Details</h5>
                </div>

                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Supplier:</strong> {{ $invoice->supplier->name }}
                        </div>
                        <div class="col-md-6 text-md-end">
                            <strong>Date:</strong> {{ $invoice->invoice_date }}
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price (₹)</th>
                                    <th>Total (₹)</th>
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
                        </table>
                    </div>

                    <div class="text-end mt-3">
                        <h4>
                            Grand Total: ₹ {{ number_format($invoice->total_amount,2) }}
                        </h4>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('purchase.index') }}"
                           class="btn btn-secondary">
                            ← Back to Purchase Invoice List
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>






@include('common.footer')
