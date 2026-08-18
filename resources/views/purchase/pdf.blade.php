 

<!DOCTYPE html>
<html>
<head>
    <title>Purchase Invoice</title>
</head>
<body>

<h2>Purchase Invoice</h2>

<p><strong>Invoice ID:</strong> {{ $invoice->id }}</p>
<p><strong>Supplier:</strong> {{ $invoice->supplier->name }}</p>
<p><strong>Date:</strong> {{ $invoice->invoice_date }}</p>

<hr>

<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Total</th>
    </tr>

    @foreach($invoice->items as $item)
    <tr>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->quantity }}</td>
        <td>{{ $item->price }}</td>
        <td>{{ $item->total }}</td>
    </tr>
    @endforeach
</table>

<h3>Total Amount: {{ $invoice->total_amount }}</h3>

</body>
</html>