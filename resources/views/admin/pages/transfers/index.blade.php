@extends('admin.layouts.master')
@section('title')
    Trasnfer List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Transfers</a></li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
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
                                                {{-- @php
                                                    $i = $transfers->perPage() * ($transfers->currentPage() - 1);
                                                @endphp --}}
                                                {{-- {{ $i }} --}}
                                                {{-- {{ $loop->iteration + $i }} --}}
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
                                                {{ ucfirst($transfer->warehouse->name) }}</td>
                                            <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ ucfirst($transfer->toWarehouse->name) }}</td>
                                            <td class="text-center" onClick="transferDetails({{ $transfer->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{-- <div class="text-right"> {{ $transfer->quantity }}</div> --}}
                                                <div class="text-right">  {{ $transfer->transfer_items? $transfer->transfer_items->sum('unit_quantity') : 0 }}</div>
                                            </td>
                                            <td>
                                                <div class="text-center">
                                                    @if ($transfer->transfer_status == 1)
                                                        <span
                                                            class="row_status label label-info">{{ 'Pending' }}</span>
                                                    @elseif($transfer->transfer_status == 2)
                                                        <span
                                                            class="row_status label label-success">{{ 'Complete' }}</span>
                                                    @elseif($transfer->transfer_status == 0)
                                                        <span
                                                            class="row_status label label-danger">{{ 'Cancel' }}</span>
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

                                                            @if ($transfer->transfer_status == 1)
                                                                <li><a
                                                                        href="{{ route('admin.transfer.edit', $transfer->id) }}"><i
                                                                            class="fa fa-edit"></i> Edit Transfer</a>
                                                                </li>
                                                            @endif

                                                            @if ($transfer->transfer_status == 1)
                                                                <li><a
                                                                        href="{{ route('admin.transfer.change.status', $transfer->id) }}"><i
                                                                            class="fa fa-check"></i>Complete</a></li>
                                                            @endif
                                                            @if ($transfer->transfer_status == 2)
                                                                <li><a
                                                                        href="{{ route('admin.transfer.change.status', $transfer->id) }}"><i
                                                                            class="fa fa-circle-o-notch"></i>Pending</a>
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
                                                            @if ($transfer->transfer_status == 1)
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
                                        {{-- @php
                                            $report_quantity = 0;
                                        @endphp
                                        @foreach ($transfers as $report_data)
                                           
                                            @php
                                                $report_quantity += $report_data->quantity;
                                         
                                            @endphp
                                        @endforeach --}}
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
            {{-- <div class="modal fade" id="modalTransferDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        
                        <div class="modal-body">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                                <i class="fa fa-2x">×</i>
                            </button>
                            <button type="button" class="btn btn-xs btn-default no-print pull-right"
                                style="margin-right:15px;" onclick="window.print();">
                                <i class="fa fa-print"></i> Print </button>
                            <div class="text-center" style="margin-bottom:20px;">
                                <img src="http://localhost/azanwholesale/assets/uploads/logos/logo2.png"
                                    alt="Azan Wholesale">
                            </div>
                            <div class="well well-sm">
                                <div class="row bold">
                                    <div class="col-xs-4">Date: 26/09/2021 18:52 <br>Reference: TR1738 </div>
                                    <div class="col-xs-6 pull-right text-right order_barcodes">
                                        <img src="http://localhost/azanwholesale/admin/misc/barcode/VFIxNzM4/code128/74/0/1"
                                            alt="TR1738" class="bcimg">
                                        <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAF4AAABeCAYAAACq0qNuAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAEJklEQVR4nO1c267cMAjMVv3/X06fcrSyfOEyMKSHkSp1dx3sTAjGA+3nvu/7aqTjD3sBvxVNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAl/rRd+Ph/zpN+C6LcdiVA6m3dn7zR+Z1cCq7jbHk+C2eO9WHmY1ENn14zjdl6sfdPQgBBvDRGIuUa7z++SkCOdYwbv/cA8frcQqUdpPHQ2VvoWSUhD3M8OtFAz88zVGIktiwcyq57lYnymrdXekAEa8TPsPHckZxXLpUA+eAtKEa+NxZosZncdA/QY/8CahUj2Csn82SgR4z0kWELGKgXNBIx49OItnjy+KSspQTN/FCDER2xUllx79VlLYsbG+wqtZpXRSD+f7DHwCuK12Y70TWDiU7VpdSWWeWL47vpspOjxKJEKFcNXNmcP5vTZilIHqBUkD056mKrygr+CeBRO+Xvm3uCO8ZKYu5vCU/rz6ua70mBZWXinh3tqmpoKlPcEqqmCzX73PICwdPK+758/TGjWkJn/h8V4hIZisWep2UrnmMV868OAEi/xGI0KubJnuVlNLRbZ/rFCalaDWvx3jPXUT0/fR4bJFMlgpqXMbmp3o9pYvRu/Wo+W6PIHKGk+7NVkxu+9sT3S8yEeL/UWVHbhsYsgEWHHfICKVPis7RrZoOTxkqduibHPb9aYO7vuv8rjI7IJ7RjpdZ4zwGk8NY+X6uLeEOL1OOk5IuO0XSKPl2ou3riv9fySebwm9/WeQFGxfvwdMY8VKd3CDEh0nxNx2hOyBmmhZtUnc/p+9RlVglvNU1aPf+DJGCwxX2IHVYOVjHuFOvk9zlL5sQJ1WkUCSvzM89CKpHespT0kIstxEy+JiePY8e+S8avvo9+QqKQhdHPd9cF4NkdUdQtdJdMApsdr9G+0/XFMluZCyeM1HmvtT4nybGsXATLshIYabY31GXNd+j0DsT7pekrk8TtoPM1yY1F9NePvu+J3iTz+unTVfK0d61qkdnbrLJvHI3pivNd47Uhqr6h1lYnxyJqtZj0PLAcrD14V46UboRSeCpkXKeokovIkvV6aw1vXg4r1Jfrjs+I5qoKFIJ/2b6C8erc3azrNV1aPjyxaa/NzxBtjOYlT+moioLkRSf+Mt8/mZMeDEjH+ATrrQe8dM+2mTF/NCqfwkdHfsrOn7XjwPlTa/0nmWbi3y8yqOiKzmtfEeI3en/mmWFEqxo+o0qsTsXeUIH5Wi9X2YEr6YzQ13+h6QAnirwtT0TrVciVaT9ZbVob4EajswWMn8lBflniEhu/NQiR9QvQKVIbks9PPrZIxawMv+3+SIeeRemnmQygbar5h8eiMWq2rOZYlC/92lDq5/iY08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08ST8AwQsh/mqWFEzAAAAAElFTkSuQmCC"
                                            alt="http://localhost/azanwholesale/admin/transfers/view/1741"
                                            class="qrimg">
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="row">
                                <div class="col-xs-6">
                                    To:<br>
                                    <h3 style="margin-top:10px;">Shop Eurasia Supplies ( 3 )</h3>
                                    <p></p>
                                    <p>Gulshan Shopping Center Gulshan Dhaka&nbsp;</p>
                                    <p></p>
                                    <p><br></p>
                                </div>
                                <div class="col-xs-6">
                                    From:
                                    <h3 style="margin-top:10px;">Eurasia Supplies ( 2 )</h3>
                                    <p></p>
                                    <p>DOHS Mohakhali Dhaka</p>
                                    <p></p>
                                    <p><br></p>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped order-table">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center; vertical-align:middle;">No.</th>
                                            <th style="vertical-align:middle;">Description</th>
                                            <th style="text-align:center; vertical-align:middle;">Quantity</th>
                                            <th style="text-align:center; vertical-align:middle;">Unit Cost</th>
                                            <th style="text-align:center; vertical-align:middle;">Tax</th>
                                            <th style="text-align:center; vertical-align:middle;">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align:center; width:25px;">1</td>
                                            <td style="text-align:left;">
                                                5028197911096 - The Body Shop Japanese Charry Blossom Strawberry Kiss Body
                                                Mist
                                                100ml
                                            </td>
                                            <!-- td style="text-align:center; width:80px; ">12.00 1</td -->
                                            <td style="text-align:center; width:80px; ">12 (Pcs)</td>
                                            <td style="width: 100px; text-align:right; vertical-align:middle;">780.00</td>
                                            <td style="width: 80px; text-align:right; vertical-align:middle;"> 0.00</td>
                                            <td style="width:100px; text-align:right; vertical-align:middle;">9,360.00</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center; width:25px;">51</td>
                                            <td style="text-align:left;">
                                                5028197283483 - The Body Shop Spa of the World™ Balkan Juniper Bath &amp;
                                                Shower
                                                Gel
                                                250ml
                                            </td>
                                            <!-- td style="text-align:center; width:80px; ">1.00 1</td -->
                                            <td style="text-align:center; width:80px; ">1 (Pcs)</td>
                                            <td style="width: 100px; text-align:right; vertical-align:middle;">590.00</td>
                                            <td style="width: 80px; text-align:right; vertical-align:middle;"> 0.00</td>
                                            <td style="width:100px; text-align:right; vertical-align:middle;">590.00</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right;">Total (BDT)
                                            </td>
                                            <td style="text-align:right;">
                                                0.00
                                            </td>
                                            <td style="text-align:right;">
                                                162,710.00
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                            </td>
                                            <td style="text-align:right; font-weight:bold;">162,710.00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                </div>
                                <div class="col-xs-4 pull-left">
                                    <p>Created by: Jasim Uddin </p>
                                    <p>Updated by: Jasim Uddin </p>
                                    <p>&nbsp;</p>
                                    <hr>
                                    <p>Stamp &amp; Signature</p>
                                </div>
                                <div class="col-xs-4 col-xs-offset-1 pull-right">
                                    <p>Received by: </p>
                                    <p>&nbsp;</p>
                                    <p>&nbsp;</p>
                                    <hr>
                                    <p>Stamp &amp; Signature</p>
                                </div>
                            </div>
                            <div class="buttons">
                                <div class="btn-group btn-group-justified">
                                    <div class="btn-group">
                                        <a href="http://localhost/azanwholesale/admin/transfers/email/1741"
                                            data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title=""
                                            data-original-title="Email">
                                            <i class="fa fa-envelope-o"></i>
                                            <span class="hidden-sm hidden-xs">Email</span>
                                        </a>
                                    </div>
                                    <div class="btn-group">
                                        <a href="http://localhost/azanwholesale/admin/transfers/pdf/1741"
                                            class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                                            <i class="fa fa-download"></i>
                                            <span class="hidden-sm hidden-xs">PDF</span>
                                        </a>
                                    </div>
                                    <div class="btn-group">
                                        <a href="http://localhost/azanwholesale/admin/transfers/edit/1741"
                                            class="tip btn btn-warning sledit" title="" data-original-title="Edit">
                                            <i class="fa fa-edit"></i>
                                            <span class="hidden-sm hidden-xs">Edit</span>
                                        </a>
                                    </div>
                                    <div class="btn-group">
                                        <a href="#" class="tip btn btn-danger bpo" title=""
                                            data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanwholesale/admin/transfers/delete/1741'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                                            data-html="true" data-placement="top" data-original-title="<b>Delete</b>">
                                            <i class="fa fa-trash-o"></i>
                                            <span class="hidden-sm hidden-xs">Delete</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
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
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
