


<h2>Purchase Order Bill</h2>

    <p>Supplier : {{ $purchase->supplier->name }}</p>

    <p>Date : {{ $purchase->order_date }}</p>


        <table border="1" width="100%">
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>

                @foreach($purchase->items as $item)

                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->total }}</td>
                    </tr>

                @endforeach

        </table>



<h3>Total Amount : ₹ {{ $purchase->total_amount }}</h3>