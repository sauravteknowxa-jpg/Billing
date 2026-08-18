

@include('common.header')




<div class="container-fluid">

    <div class="row">






@include('common.sidebar')

            <div class="col-md-9 col-lg-10 p-4">


            <h3>Purchase Report</h3>

            <table border="1" width="100%">

                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Supplier</th>
                            <th>Total</th>
                        </tr>

                    @foreach($purchases as $purchase)

                            <tr>
                                <td>{{ $purchase->id }}</td>

                                <!--<td>{{ $purchase->invoice_date }}</td>
                                <td>{{ $purchase->supplier->name ?? '' }}</td>
                                <td>{{ $purchase->grand_total }}</td> -->

                                <td>{{ $purchase->order_date }}</td>
                                <td>{{ $purchase->supplier->name ?? '' }}</td>
                                <td>{{ $purchase->total_amount }}</td>
                            </tr>

                    @endforeach

            </table>

            </div>


</div>
</div>

@include('common.footer')