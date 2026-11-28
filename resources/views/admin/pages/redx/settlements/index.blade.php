@extends('admin.layouts.master')
@section('title')
    RedX Settlements List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">RedX Settlements</li>
            </ul>
        </div>
    </div>

    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-list"></i> RedX Settlements
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.sales.redx-settlement.create') }}">
                            <i class="icon fa fa-plus"></i> Create Settlement
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results.</p>
                    <div class="">
                        <form id="filter-form" action="{{ route('admin.sales.redx-settlement.index') }}" method="GET">
                            <table class="table">
                                <tr>
                                    <th style="width: 150px">
                                        <select class="form-control" name="per_page" onchange="this.form.submit()" id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ (isset($per_page) && $per_page == '10') ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ (isset($per_page) && $per_page == '25') ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ (isset($per_page) && $per_page == '50') ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ (isset($per_page) && $per_page == '100') ? 'selected' : '' }}>100</option>
                                        </select>
                                    </th>
                                    <th style="width: 180px">
                                        <input type="date" name="start_date" value="{{ $start_date ?? '' }}" class="form-control" title="Start Date">
                                    </th>
                                    <th style="width: 180px">
                                        <input type="date" name="end_date" value="{{ $end_date ?? '' }}" class="form-control" title="End Date">
                                    </th>
                                    <th style="width: 350px">
                                        <div class="input-group">
                                            <input type="text" name="keyword" value="{{ $keyword ?? '' }}" id="keyword" class="form-control"
                                                placeholder="Search..." autocomplete="off">
                                            <span class="input-group-btn">
                                                <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Filter</button>
                                                <a href="{{ route('admin.sales.redx-settlement.index') }}" class="btn btn-default"><i class="fa fa-refresh"></i> Clear</a>
                                            </span>
                                        </div>
                                    </th>
                                </tr>
                            </table>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Settlement ID</th>
                                    <th>Date</th>
                                    <th>Total Orders</th>
                                    <th>Total RedX Collection</th>
                                    <th>Total Delivery Charge</th>
                                    <th>Total RedX Delivery Charge</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($settlements as $settlement)
                                    <tr class="settlement_row" data-id="{{ $settlement->id }}" style="cursor: pointer;">
                                        <td>#{{ $settlement->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($settlement->created_at)->format('d-m-Y H:i A') }}</td>
                                        <td>{{ $settlement->total_orders }}</td>
                                        <td>{{ number_format($settlement->total_amount, 2) }}</td>
                                        <td>{{ number_format($settlement->total_delivery_charge, 2) }}</td>
                                        <td>{{ number_format($settlement->total_redx_delivery_charge, 2) }}</td>
                                        <td>{{ $settlement->created_by_user ? $settlement->created_by_user->name : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No RedX settlements found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-right">
                        {{ $settlements->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Settlement Modal -->
    <div class="modal fade" id="settlementModal" tabindex="-1" role="dialog" aria-labelledby="settlementModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="settlementModalLabel">Settlement Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" id="settlement_modal_body">
            <div class="text-center">Loading...</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.settlement_row').on('click', function() {
            var id = $(this).data('id');
            $('#settlement_modal_body').html('<div class="text-center">Loading...</div>');
            $('#settlementModal').modal('show');

            $.ajax({
                url: "{{ url('admin/sales/redx-settlement') }}/" + id,
                method: 'GET',
                success: function(response) {
                    if(response.html) {
                        $('#settlement_modal_body').html(response.html);
                    } else {
                        $('#settlement_modal_body').html('<div class="text-center text-danger">Failed to load data.</div>');
                    }
                },
                error: function() {
                    $('#settlement_modal_body').html('<div class="text-center text-danger">Failed to load data.</div>');
                }
            });
        });
    });
</script>
@endpush
