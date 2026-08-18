
@include('common.header')




<div class="container-fluid">

    <div class="row">





@include('common.sidebar')

                <div class="col-md-9 col-lg-10 p-4">

                <h3>Stock Report</h3>

        <table border="1" width="100%">

            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>

            @foreach($products as $product)

            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->stock }}</td>
            </tr>

            @endforeach

        </table>

                </div>


    </div>
    
</div>               

@include('common.footer')