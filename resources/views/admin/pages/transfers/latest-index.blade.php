@extends('admin.layouts.master')
@section('title')
    @php
        use Carbon\Carbon;
    @endphp
    Trasnfer List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Transfers</a></li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-star-o"></i>Transfers </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                               data-original-title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('transfer-create')
                                <li>
                                    <a href="{{ route('admin.transfer.create') }}">
                                        <i class="fa fa-plus-circle"></i> Add Transfer</a>
                                </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file</a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file </a>
                            </li>
                            <li class="divider"></li>

                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.</p>
                    @include('admin.alert_message')
                    <form id="filter-form" action="{{ route('admin.transfer.index') }}" method="GET">
                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                                id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse
                                            (From)</label>
                                        <select name="warehouse_id" onchange="getProductsByFilter()" id="warehouse_id"
                                                class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouses as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="to_warehouse_id">Warehouse
                                            (To)</label>
                                        <select name="to_warehouse_id" onchange="getProductsByFilter()" id="to_warehouse_id"
                                                class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouses as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->to_warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </th>

                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="date" name="start_date" id="start_date"
                                               class="form-control validate"
                                               value="{{ request()->start_date ? request()->start_date : '' }}"
                                               onchange="getProductsByFilter()">
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="date" name="end_date" onchange="getProductsByFilter()"
                                               id="end_date" class="form-control"
                                               value="{{ request()->end_date ? request()->end_date : date('Y-m-d') }}">
                                    </div>
                                </th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                               onkeyup="getProductsByFilter()" id="keyword"
                                               class="form-control ui-autocomplete-input" placeholder="Search"
                                               autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>

                    </form>

                    <div class="">
                        <div id="" class="" role="">
                            <table id="examplee" cellpadding="0" cellspacing="0" border="0"
                                   class="table table-bordered table-condensed table-hover table-striped dataTable"
                                   aria-describedby="TOData_info">
                                <thead>
                                <tr class="active" role="row">
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Transfer ID</th>
                                    <th>Reference No</th>
                                    <th>Warehouse (From)</th>
                                    <th>Warehouse (To)</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>

                                </thead>
                                @php
                                    $total_quantity = 0;
                                @endphp
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($transfers as $transfer)
                                    <tr class="">
                                        <td>
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $transfer->date }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                // $total_quantity += $transfer->quantity;
                                                $total_quantity += $transfer->transfer_items? $transfer->transfer_items->sum('unit_quantity') : 0;
                                                $extrastr = $transfer->id;
                                                if (strlen($transfer->id) < 6) {
                                                    $extrastr = substr(
                                                        '000000',
                                                        0,
                                                        floor(6 - strlen($transfer->id)),
                                                    );
                                                }
                                            @endphp
                                            TRF-{{ date('Ymd', strtotime($transfer->date)) . '-' . $extrastr . $transfer->id }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $transfer->reference_no }}</td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $transfer->fromWarehouse->name }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $transfer->toWarehouse?->name }}
                                        </td>
                                        <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{-- <div class="text-right"> {{ $transfer->quantity }}</div> --}}
                                            <div class="text-right">  {{ $transfer->transfer_items? $transfer->transfer_items->sum('unit_quantity') : 0 }}</div>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                @if ($transfer->action == 'pending')
                                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                                @elseif($transfer->action == 'complete')
                                                    @if ($transfer->created_at < Carbon::parse('2026-05-21'))
                                                        <span class="row_status label label-success">{{ 'Received' }}</span>
                                                    @else
                                                        <span class="row_status label label-warning">{{ 'Forwarded' }}</span>
                                                    @endif
                                                @elseif($transfer->action == 'received')
                                                    <span class="row_status label label-success">{{ 'Received' }}</span>
                                                @endif

                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                            class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                            data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li><a
                                                                href="{{ route('admin.transfer.show', $transfer->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> Transfer Details</a>
                                                        </li>

                                                        @if ($transfer->action == 'pending')
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.transfer.edit', $transfer->id) }}"><i
                                                                        class="fa fa-edit"></i> Edit Transfer</a>
                                                            </li>
                                                        @endif
                                                        @if ($transfer->action == 'pending')
                                                            <li><a
                                                                    href="{{ route('admin.transfer.complete', $transfer->id) }}"><i
                                                                        class="fa fa-check"></i>Complete</a></li>
                                                        @endif

                                                        @if ($transfer->action == 'complete' && $transfer->completed_by != Auth::id())
                                                            <li>
                                                                <a href="#" onclick="transferReceivedForm({{ $transfer->id }}, 'received')">
                                                                    <i class="fa fa-check"></i>Transfer Received
                                                                </a>
                                                                <form id="adjust-form-{{ $transfer->id }}"
                                                                      action="{{ route('admin.transfer.transfer-received') }}"
                                                                      method="POST"
                                                                      style="display:none;">
                                                                    @csrf
                                                                    <input type="hidden" name="id" value="{{ $transfer->id }}">
                                                                    <input type="hidden" name="action_type" id="action-type-{{ $transfer->id }}">
                                                                </form>
                                                            </li>
                                                        @endif
                                                        <li><a
                                                                href="{{ route('admin.transfer.generatePDF', $transfer->id) }}"><i
                                                                    class="fa fa-file-pdf-o"></i> Download as
                                                                PDF</a></li>
                                                        <li><a href="#" data-toggle="modal"
                                                               data-target="#myModal"><i class="fa fa-envelope"></i>
                                                                Email Transfer</a></li>
                                                        <li><a href="#"><i class="fa fa-print"></i> Print
                                                                Barcodes</a></li>
                                                        @if ($transfer->action == 'pending')
                                                            <li>
                                                                <a href="#" class="tip" title=""
                                                                   data-original-title="Delete Transfer"
                                                                   onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $transfer->id }}').submit(); }">
                                                                    <i class="fa fa-trash-o"></i>Delete Transfer
                                                                </a>
                                                                <form method="POST"
                                                                      id="delete-form-{{ $transfer->id }}"
                                                                      action="{{ route('admin.transfer.destroy', [$transfer->id]) }}">
                                                                    @csrf
                                                                    <input type="hidden" name="_method"
                                                                           value="DELETE">
                                                                </form>

                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="6" class="text-right">Total=</td>
                                    <td class="text-right">{{ $total_quantity }}</td>
                                    <td class="text-right"><br></td>
                                    <td class="text-right"><br></td>
                                </tr>
                                </tfoot>
                            </table>
                            <br>
                            @hasanyrole('SuperAdmin')
                            <div class="mt-3">
                                <table class="table table-bordered table-hover table-striped reports-table">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="text-center">Quantity</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th>TOTAL</th>
                                        <th class="text-center">{{ $report_total_quantity }}</th>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            @endhasanyrole

                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6"> {{ $transfers->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" onclick="closeprint();" class="close" data-dismiss="modal"
                            aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                            onclick="printDiv('printableArea')">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Transfer Details</h4>
                </div>
                <div class="modal-body">

                    <span id="details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function getProductsByFilter() {
            setTimeout(() => {
                $('#filter-form').submit();
            }, 2000);
        }

        function closeprint() {
            $("#modalDetails").css("display", "none");
            $("#modal-loading").css("display", "none");
            $(".modal-backdrop").css("display", "none");
        }

        function transferDetails(transferId) {
            // console.log(transferId);
            $.ajax({
                url: '{{ route('admin.transfer.modal', ':ID') }}'.replace(':ID', transferId),
                type: 'GET',
                data: {
                    id: transferId
                },

            })
                .done(function(data) {

                    $("#details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
        function transferReceivedForm(id, action) {
            document.getElementById('action-type-' + id).value = action;
            document.getElementById('adjust-form-' + id).submit();
        }
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
