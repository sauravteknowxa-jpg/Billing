@include('common.header')


<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order List</title>
    <meta charset="UTF-8">
</head>
<body>



<div class="container-fluid">
    <div class="row">



@include('common.sidebar')




<div class="col-md-9 col-lg-10 p-4">


<h2>Purchase Order List</h2>

@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('purchase-order.create') }}">
    <button  class="btn btn-warning">Create New Purchase Order</button>
</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Supplier</th>
            <th>Date</th>
            <th>Total Amount</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($purchaseOrders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->supplier->name ?? 'N/A' }}</td>
                <td>{{ $order->order_date }}</td>
                <td>₹ {{ $order->total_amount }}</td>
                <td>{{ $order->created_at->format('d-m-Y') }}</td>


                <td>


                <a href="{{ route('purchase-order.edit', $order->id) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>





                    <a href="{{ route('purchase-order.show',$order->id) }}" 
                        class="btn btn-success btn-sm">
                        View Bill
                    </a>

                    

                    <a href="{{ route('purchase-order.pdf',$order->id) }}"
                       class="btn btn-primary btn-sm">
                       Download PDF
                    </a>

                    

                    <!-- <a href="{{ route('purchase-order.show',$order->id) }}" target="_blank"
                    class="btn btn-primary btn-sm">
                        Print
                    </a> -->

                    </td>



            </tr>

        @empty
            <tr>
                <td colspan="5">No Purchase Orders Found</td>

            </tr>
        @endforelse
    </tbody>
</table>






</div>

</div>
</div>





@include('common.footer')
