

@include('common.header')




<div class="container-fluid">
    
    <div class="row">


        <!-- Sidebar -->

        <div class="col-md-2 bg-dark text-white vh-100 p-0">
            @include('common.sidebar')
        </div>




        <!-- Main Content -->
        <div class="col-md-10 p-4">
            
            <h2 class="mb-4">Dashboard</h2>

            <div class="row">



                <div class="col-md-4 mb-3">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h5>Total Customers</h5>
                            <h3>{{ $totalCustomers ?? 0 }}</h3>
                        </div>
                    </div>
                </div>





                <div class="col-md-4 mb-3">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h5>Total Products</h5>
                            <h3>{{ $totalProducts ?? 0 }}</h3>
                        </div>
                    </div>
                </div>








<div class="col-md-4 mb-3">
<div class="card shadow">
<div class="card-body text-center">
<h5>Total Suppliers</h5>
<h3>{{ $totalSuppliers ?? 0 }}</h3>
</div>
</div>
</div>


















                <div class="col-md-4 mb-3">
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h5>Total Sales</h5>
                            <h3>₹ {{ number_format($totalSales ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>









<div class="col-md-4 mb-3">
<div class="card shadow">
<div class="card-body text-center">
<h5>Low Stock Products</h5>
<h3>{{ $lowStock ?? 0 }}</h3>
</div>
</div>
</div>













            </div>

        </div>








    </div>
</div>

@include('common.footer')


