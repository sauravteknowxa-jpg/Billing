

 @include('common.header')



<div class="container-fluid">
<div class="row">

@include('common.sidebar')



<div class="col-md-9 col-lg-10 p-4">

        <h2>Edit Purchase Order</h2>

    <form action="{{ route('purchase-order.update',$purchase->id) }}" method="POST">
          @csrf
          @method('PUT')


       {{-- Supplier --}}

        <div>

        <label>Supplier</label>

            <select name="supplier_id" required>

                   <option value="">Select Supplier</option>

            @foreach($suppliers as $supplier)

                        <option value="{{ $supplier->id }}"
                        {{ $supplier->id == $purchase->supplier_id ? 'selected' : '' }}>

                        {{ $supplier->name }}

                        </option>

            @endforeach

            </select>

        </div>




<br>


         {{-- Date --}}

                <div>

                        <label>Date</label>
                        <input type="date" name="order_date" value="{{ $purchase->order_date }}" required>

                </div>

<hr>


<h4>Add Products</h4>

                <select id="productSelect">

                        <option value="">Select Product</option>

                        @foreach($products as $product)

                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                   {{ $product->name }}
                            </option>

                        @endforeach

                </select>



        <button type="button" class="btn btn-warning" onclick="addProduct()"> Add </button>

<br><br>

<table border="1" width="100%" cellpadding="8">




<thead>

            <tr>

                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>

            </tr>




</thead>

            <tbody id="productTableBody">

            @foreach($purchase->items as $item)

            <!-- <tr id="row_{{ $item->product_id }}"> -->
            <tr id="row_{{ $item->id }}">
                <td>

                    {{ $item->product->name }}

                    <input type="hidden"
                    name="products[{{ $item->product_id }}][selected]"
                    value="1">

                </td>


                <td>

                    <input type="number"
                    name="products[{{ $item->product_id }}][quantity]"
                    value="{{ $item->quantity }}"
                    oninput="calculateRow({{ $item->product_id }})"
                    id="qty_{{ $item->product_id }}"
                    min="1">

                </td>



                <td>

                    <input type="number"
                    name="products[{{ $item->product_id }}][price]"
                    value="{{ $item->price }}"
                    step="0.01"
                    oninput="calculateRow({{ $item->product_id }})"
                    id="price_{{ $item->product_id }}"
                    readonly>

                </td>



                <td>

                    <input type="text"
                    id="total_{{ $item->product_id }}"
                    value="{{ $item->quantity * $item->price }}"
                    readonly>

                </td>





                <td>
                        <a href="{{ url('/purchase-order-item-delete/'.$item->id) }}" 
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this item?')">
                            Remove
                        </a>
                </td>

            </tr>


            @endforeach

            </tbody>



</table>






<br>

<h3>Grand Total: ₹ <span id="grandTotal">0.00</span></h3>



<br>

            <button type="submit" class="btn btn-warning">

                   Update Purchase Order

            </button>

</form>









    <script>


            function addProduct()
        {

            let dropdown = document.getElementById("productSelect");
            let price = dropdown.options[dropdown.selectedIndex].getAttribute("data-price");
            let productId = dropdown.value;
            let productName = dropdown.options[dropdown.selectedIndex].text;


            if(productId === "") 
            {
            alert("Select product first");
            return;
            }

            if(document.getElementById("row_"+productId)) 
            {
            alert("Product already added");
            return;
            }


            let table = document.getElementById("productTableBody");
            let row = `

            <tr id="row_${productId}">

                <td>

                    ${productName}

                    <input type="hidden"
                    name="products[${productId}][selected]"
                    value="1">

                </td>


                <td>

                    <input type="number"
                    name="products[${productId}][quantity]"
                    oninput="calculateRow(${productId})"
                    id="qty_${productId}"
                    min="1" required>

                </td>



                <td>

                    <input type="number"
                    name="products[${productId}][price]"
                    value="${price}"
                    step="0.01"
                    oninput="calculateRow(${productId})"
                    id="price_${productId}"
                    readonly>

                </td>


                <td>

                    <input type="text"
                    id="total_${productId}"
                    readonly>

                </td>


                <td>

                    <button type="button" onclick="removeRow(${productId})">
                          Remove
                    </button>

                </td>


            </tr>

            `;

            table.insertAdjacentHTML("afterbegin", row);

            dropdown.value = "";

            }

            function calculateRow(id) {

            let qty = document.getElementById("qty_"+id).value;
            let price = document.getElementById("price_"+id).value;
            qty = qty ? parseFloat(qty) : 0;
            price = price ? parseFloat(price) : 0;
            let total = qty * price;


            document.getElementById("total_"+id).value = total.toFixed(2);

            calculateGrandTotal();

            }



            function calculateGrandTotal() {

            let totals = document.querySelectorAll("[id^='total_']");
            let grandTotal = 0;
            totals.forEach(function(input) {
            let value = parseFloat(input.value);

            if(!isNaN(value)) {

            grandTotal += value;

            }

            });

            document.getElementById("grandTotal").innerText = grandTotal.toFixed(2);

            }

            function removeRow(id) {

            document.getElementById("row_"+id).remove();

            calculateGrandTotal();

            }

            window.onload = function(){

            calculateGrandTotal();

            }












$(document).on("click", ".remove-btn", function(){

let id = $(this).data("id");
let row = $("#row_"+id);

$.ajax({
url: "/purchase-order-item-delete/" + id,
type: "POST",
headers: {
'X-CSRF-TOKEN': "{{ csrf_token() }}"
},
success: function(response){

if(response.success){

row.remove();
calculateGrandTotal();

}

}

});

});






    </script>

</div>
</div>
</div>

@include('common.footer')