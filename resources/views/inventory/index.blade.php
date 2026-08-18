@include('common.header')

<div class="container-fluid">

<div class="row">

@include('common.sidebar')

<div class="col-md-9 col-lg-10 p-4">

<h2>Inventory / Stock</h2>

<table class="table table-bordered">

<thead>
<tr>
<th>Product</th>
<th>Total Purchase</th>
<th>Total Sale</th>
<th>Current Stock</th>
</tr>
</thead>

<tbody>

@foreach($stockData as $row)

<tr>

<td>{{ $row['product'] }}</td>
<td>{{ $row['purchase'] }}</td>
<td>{{ $row['sale'] }}</td>


<!-- <td>{{ $row['stock'] }}</td> -->


   <td>

        @if($row['stock'] <= 0)

        <span class="badge bg-danger">Out Of Stock</span>

           @elseif($row['stock'] < 5)

        <span class="badge bg-warning text-dark">
        {{ $row['stock'] }} Low Stock
        </span>

           @else

        <span class="badge bg-success">
        {{ $row['stock'] }}
        </span>

        @endif

  </td>





</tr>

@endforeach

</tbody>

</table>

</div>

</div>
</div>



@include('common.footer')
