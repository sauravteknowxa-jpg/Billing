
@include('common.header')

<div class="container-fluid">

<div class="row">


@include('common.sidebar')

<div class="col-md-9 col-lg-10 p-4">


    <div class="card shadow">

        
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0">Stock History</h4>
                    </div>



                        <div class="card-body">

                            <table class="table table-striped table-hover text-center">

                                    <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Type</th>
                                                <th>Date</th>
                                            </tr>
                                    </thead>



                                    <tbody>

                                            @forelse($histories as $key => $history)

                                                <tr>
                                                        
                                                        <td>{{ $key + 1 }}</td>

                                                        <td>{{ $history->product->name }}</td>

                                                        <td>
                                                            @if($history->quantity > 0)
                                                                <span class="badge bg-success">
                                                                    +{{ $history->quantity }}
                                                                </span>
                                                            @else
                                                                <span class="badge bg-danger">
                                                                    {{ $history->quantity }}
                                                                </span>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            @if($history->type == 'purchase')
                                                                <span class="badge bg-primary">Purchase</span>
                                                            @else
                                                                <span class="badge bg-warning text-dark">Sale</span>
                                                            @endif
                                                        </td>

                                                        <td>{{ $history->created_at->format('d M Y H:i') }}</td>

                                                </tr>


                                            @empty

                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        No Stock History Found
                                                    </td>
                                                </tr>

                                            @endforelse

                                    </tbody>
                                    

                                </table>

                        </div>

    </div>

</div>

</div>

</div>

@include('common.footer')