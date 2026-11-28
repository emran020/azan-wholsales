@extends('admin.layouts.master')
@section('title')
    Expenses
@endsection
@push('styles')

@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="http://localhost/azanwholesale/">Home</a></li>
                <li class="active">Expenses</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 14/11/2021 18:13 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>

            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-dollar"></i>Expenses</h2>

                    <div class="box-icon">
                        <ul class="btn-tasks">
                            <li class="dropdown">
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                    <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                        data-original-title="Actions"></i>
                                </a>
                                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                    <li>
                                        <a href="http://localhost/azanwholesale/admin/purchases/add_expense"
                                            data-toggle="modal" data-target="#myModal">
                                            <i class="fa fa-plus-circle"></i> Add Expense </a>
                                    </li>
                                    <li>
                                        <a href="#" id="excel" data-action="export_excel">
                                            <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                                    </li>
                                    <li class="divider"></li>
                                    <li>
                                        <a href="#" class="bpo" title="<b>Delete Expenses</b>"
                                            data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                            data-html="true" data-placement="left">
                                            <i class="fa fa-trash-o"></i> Delete Expenses </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-lg-12">

                            <p class="introtext">Please use the table below to navigate or filter the results. You
                                can download the table as excel and pdf.</p>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped" id="myTable">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Reference No</th>
                                            <th>Supplier</th>
                                            <th>Purchase Status</th>
                                            <th>Grand Total</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th>Payment Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                        <tr>
                                            <td>Date</td>
                                            <td>Reference No</td>
                                            <td>Supplier</td>
                                            <td>Purchase Status</td>
                                            <td>Grand Total</td>
                                            <td>Paid</td>
                                            <td>Balance</td>
                                            <td>Payment Status</td>
                                            <td>Actions</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div style="display: none;">
                <input type="hidden" name="form_action" value="" id="form_action" class="input-xs">
                <input type="submit" name="performAction" value="performAction" id="action-form-submit"
                    class="input-xs">
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
@push('scripts')

    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
    </script>
@endpush
