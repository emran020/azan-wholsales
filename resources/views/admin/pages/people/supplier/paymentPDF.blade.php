<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">
    <h2 class="text-center"> Supplier Balance Report 
             <small>
            @if($p_start_date && $p_end_date)
                (<b>{{ $p_start_date }}</b> - <b>{{ $p_end_date }}</b>)
            @else
                (All Time)
            @endif
        </small>
    </h2>
    {{-- supplier data --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <td>{{ $supplier->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ $supplier->email ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ $supplier->phone ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ $supplier->address ?? 'N/A' }}</td>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Paid By</th>
            <th>Amount</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->date }}</td>
                <td>{{ $item->paid_by }}</td>
                <td>{{ $item->amount }}</td>
                <td>{{  ($item->note) ? $item->note : 'N/A' }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3">Total</td>
            <td>{{ $payment_sum }}</td>
        </tr>
    </tfoot>
</table>