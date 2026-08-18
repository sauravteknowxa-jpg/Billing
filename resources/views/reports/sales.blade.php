

@include('common.header')




<div class="container-fluid">

    <div class="row">





@include('common.sidebar')


            <div class="col-md-9 col-lg-10 p-4">

            <h3>Sales Report</h3>

            <table border="1" width="100%">

                    <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Total</th>
                    </tr>

                @foreach($sales as $sale)
            
                    <tr>

                        <td>{{ $sale->id }}</td>
                        <td>{{ $sale->invoice_date }}</td>
                        <td>{{ $sale->customer->name ?? '' }}</td>

                        <!-- <td>{{ $sale->grand_total }}</td> -->
                        <td>{{ $sale->total_amount }}</td>

                    </tr>

                @endforeach


            </table>

            </div>


    </div>

</div>

@include('common.footer')