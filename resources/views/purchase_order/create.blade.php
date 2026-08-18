
@include('common.header')





<!DOCTYPE html>
<html>
<head>
    <title>Create Purchase Order</title>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>



<div class="container-fluid">
    <div class="row">



@include('common.sidebar')






<div class="col-md-9 col-lg-10 p-4">


    <h2>Create Purchase Order</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif




    <form action="{{ route('purchase-order.store') }}" method="POST">
        @csrf

        {{-- Supplier --}}
        <div>
            <label>Supplier</label>

            <select name="supplier_id" required>
                <option value="">Select Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        {{-- Date --}}
        <div>
            <label>Date</label>
            <input type="date" name="order_date" required>
        </div>


        {{-- Products List --}}



        <hr>


            <h4>Add Products</h4>

                <select id="productSelect">
                    <option value="">Select Product</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                                data-price="{{ $product->price }}">
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>






            <button type="button" class="btn btn-warning" onclick="addProduct()">Add</button>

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
                </tbody>
            </table>





            <br>

                <h3>Grand Total: ₹ <span id="grandTotal">0.00</span></h3>



            <br>

                 <button type="submit" class="btn btn-warning">Save Purchase Order</button>



    </form>






    <script>




            function addProduct() {

                // let dropdown = document.getElementById("productDropdown");
                let dropdown = document.getElementById("productSelect");
                let price = dropdown.options[dropdown.selectedIndex].getAttribute("data-price");





                let productId = dropdown.value;
                let productName = dropdown.options[dropdown.selectedIndex].text;

                if(productId === "") {
                    alert("Select product first");
                    return;
                }

                if(document.getElementById("row_"+productId)) {
                    alert("Product already added");
                    return;
                }







                let table = document.getElementById("productTableBody");

                        let row = `
                        <tr id="row_${productId}">
                        <td>
                        ${productName}
                        <input type="hidden" name="products[${productId}][selected]" value="1">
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
                        <button type="button" onclick="removeRow(${productId})">Remove</button>
                        </td>

                        </tr>
                        `;

                        table.insertAdjacentHTML("afterbegin", row);

                        dropdown.value = "";


            }






            function calculateRow(id)
             {

                    let qty = document.getElementById("qty_"+id).value;
                    let price = document.getElementById("price_"+id).value;

                    qty = qty ? parseFloat(qty) : 0;
                    price = price ? parseFloat(price) : 0;

                    let total = qty * price;

                    document.getElementById("total_"+id).value = total.toFixed(2);

                    calculateGrandTotal();
                    }

                    function calculateGrandTotal()
                    {

                    let totals = document.querySelectorAll("[id^='total_']");
                    let grandTotal = 0;

                    totals.forEach(function(input) 
                    {
                        let value = parseFloat(input.value);

                        if(!isNaN(value))
                             {
                                grandTotal += value;
                             }
                    });

                    document.getElementById("grandTotal").innerText = grandTotal.toFixed(2);
                    }

                    function removeRow(id) 
                    {
                         document.getElementById("row_"+id).remove();
                         calculateGrandTotal();
                    }








                    window.onload = function()
                           {
                            calculateGrandTotal();
                            }










    </script>



</div>

</div>
</div>








@include('common.footer')
