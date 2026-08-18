

<!-- ================= SIDEBAR ================= -->
 
<div class="col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-3">

    <h4 class="text-center mb-4">Billing Menu</h4>

    <ul class="nav flex-column">


        <li class="nav-item">
            <a class="nav-link text-warning" href="{{ route('dashboard') }}">
                Dashboard</a>
        </li>




    <hr>


        <li class="nav-item">
            <a class="nav-link text-warning" href="{{ route('inventory.index') }}">
                Inventory
            </a>
        </li>



        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('stock.history') }}">
                Stock History
            </a>
        </li>
                    



    <hr>


    

            <li class="nav-item">
                <a class="nav-link text-warning" href="{{ route('suppliers.index') }}">
                    Suppliers</a>
            </li>


            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('products.index') }}">
                    Products</a>
            </li>


            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('customers.index') }}">
                    Customers</a>
            </li>



    <hr>




            <li class="nav-item">
                <a class="nav-link text-warning" href="{{ route('purchase-order.create') }}">
                    Create Purchase Order
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('purchase-order.index') }}">
                    Purchase Order List
                </a>
            </li>


    <hr>

    

            <li class="nav-item">
                <a class="nav-link text-warning" href="{{ route('purchase.create') }}">
                    Create Purchase Invoice</a>
            </li>


            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('purchase.index') }}">
                    Purchase Invoice List</a>
            </li>



    <hr>




            <li class="nav-item">
                <a class="nav-link text-warning" href="{{ route('invoices.create') }}">
                    Create Sales Invoice</a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('invoices.index') }}">
                    Sales Invoice List</a>
            </li>




    <hr>



    <hr>

                
            <h5 style="color:orange;">Reports</h5>
            
                <!-- 
                <a href="/reports/sales">Sales Report</a><br><br>
                <a href="/reports/purchase">Purchase Report</a><br><br>
                <a href="/reports/stock">Stock Report</a> 
                -->


                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('reports.sales') }}">
                        Sales Report
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('reports.purchase') }}">
                        Purchase Report
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('reports.stock') }}">
                        Stock Report
                    </a>
                </li>














            

    </ul>
</div>

