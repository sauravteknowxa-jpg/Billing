@include('common.header')





<div class="container-fluid">
    <div class="row">


    
    @include('common.sidebar')




<div class="col-md-9 col-lg-10 p-4">

<div class="container">

     <h2 class="mb-4">Purchase Order Bill</h2>




     <!-- <button onclick="window.print()">Print Bill</button> -->




<div class="row mb-3">

        <div class="col-md-6">
            <b>Supplier :</b> {{ $purchase->supplier->name }}
        </div>

        <div class="col-md-6 text-end">
             <b>Date :</b> {{ $purchase->order_date }}
        </div>

</div>




<table class="table table-bordered text-center">

    <thead class="table-dark">

                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>

    </thead>

        <tbody>

            @foreach($purchase->items as $item)

            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->total }}</td>
            </tr>

            @endforeach

        </tbody>

</table>



        <div class="text-end fs-4">
             <b>Total Amount : ₹ {{ $purchase->total_amount }}</b>
        </div>

</div>



     <a href="{{ route('purchase-order.pdf',$purchase->id) }}">
        <button class="btn btn-success btn-sm">Download PDF</button>
     </a>


     <a href="{{ route('purchase-order.index') }}">
       <button class="btn btn-warning btn-sm">Back to List</button>
    </a>

</div>
</div>
</div>




@include('common.footer')
