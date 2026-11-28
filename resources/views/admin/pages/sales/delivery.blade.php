@extends('admin.layouts.master')
@section('title')
    Product List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Deliveries</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-truck"></i>Deliveries</h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export
                                    to Excel file</a></li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" class="bpo" title="<b>Delete Deliveries</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left">
                                    <i class="fa fa-trash-o"></i> Delete Deliveries </a>
                            </li>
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

                    <div id="DOData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                        <div class="row">
                            <div class="col-md-6 text-left">
                                <div id="DOData_length" class="dataTables_length"><label>Show <div
                                            class="select2-container select input-xs" id="s2id_autogen1"><a
                                                href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                    class="select2-chosen" id="select2-chosen-2">25</span><abbr
                                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                    role="presentation"><b role="presentation"></b></span></a><label
                                                for="s2id_autogen2" class="select2-offscreen"></label><input
                                                class="select2-focusser select2-offscreen input-xs" type="text"
                                                aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2"
                                                id="s2id_autogen2">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen2_search"
                                                        class="select2-offscreen"></label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input input-xs" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-2" id="s2id_autogen2_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-2"> </ul>
                                            </div>
                                        </div><select size="1" name="DOData_length" aria-controls="DOData" tabindex="-1"
                                            title="" style="display: none;" class="select input-xs">
                                            <option value="10">10</option>
                                            <option value="25" selected="selected">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="-1">All</option>
                                        </select> </label></div>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="dataTables_filter" id="DOData_filter"><label>Search <input type="text"
                                            aria-controls="DOData" class="input-xs"></label></div>
                            </div>
                            <div id="DOData_processing" class="dataTables_processing" style="visibility: hidden;">
                                Processing...</div>
                        </div>
                        <table id="DOData" class="table table-bordered table-hover table-striped table-condensed dataTable"
                            aria-describedby="DOData_info">
                            <thead>
                                <tr role="row">
                                    <th style="min-width: 30px; width: 18px; text-align: center;" class="sorting_disabled"
                                        role="columnheader" rowspan="1" colspan="1" aria-label="
                                
                            ">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false"
                                            style="position: relative;"><input class="checkbox checkft input-xs"
                                                type="checkbox" name="check"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                        </div>
                                    </th>
                                    <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending"
                                        style="width: 137px;">Date</th>
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1"
                                        aria-label="Delivery Reference No: activate to sort column ascending"
                                        style="width: 142px;">Delivery Reference No</th>
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1"
                                        aria-label="Sale Reference No: activate to sort column ascending"
                                        style="width: 142px;">Sale Reference No</th>
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1" aria-label="Customer: activate to sort column ascending"
                                        style="width: 142px;">Customer</th>
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1" aria-label="Address: activate to sort column ascending"
                                        style="width: 383px;">Address</th>
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1" aria-label="Status: activate to sort column ascending"
                                        style="width: 57px;">Status</th>
                                    <th style="min-width: 30px; width: 18px; text-align: center;" class="sorting_disabled"
                                        role="columnheader" rowspan="1" colspan="1" aria-label=""><i
                                            class="fa fa-chain"></i></th>
                                    <th style="width: 50px; text-align: center;" class="sorting_disabled"
                                        role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                                </tr>
                            </thead>

                            <tfoot class="dtFilter">
                                <tr class="active">
                                    <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false"
                                            style="position: relative;"><input class="checkbox checkft input-xs"
                                                type="checkbox" name="check"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                        </div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div id="dtFilter-filter-wrapper--DOData-1" class="dtFilter-filter-wrapper"><input
                                                type="text" id="dtFilter-filter--DOData-1" class="dtFilter-filter input-xs"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]"
                                                filter_match_mode="contains"
                                                onkeyup="dtFilter.textKeyUP('-DOData', '1');"><button type="button"
                                                id="dtFilter-filter--DOData-1-reset"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-DOData', '1', 'clear'); return false;"
                                                class="dtFilter-filter-reset-button">x</button></div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div id="dtFilter-filter-wrapper--DOData-2" class="dtFilter-filter-wrapper"><input
                                                type="text" id="dtFilter-filter--DOData-2" class="dtFilter-filter input-xs"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);"
                                                placeholder="[Delivery Reference No]" filter_match_mode="contains"
                                                onkeyup="dtFilter.textKeyUP('-DOData', '2');"><button type="button"
                                                id="dtFilter-filter--DOData-2-reset"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-DOData', '2', 'clear'); return false;"
                                                class="dtFilter-filter-reset-button">x</button></div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div id="dtFilter-filter-wrapper--DOData-3" class="dtFilter-filter-wrapper"><input
                                                type="text" id="dtFilter-filter--DOData-3" class="dtFilter-filter input-xs"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);" placeholder="[Sale Reference No]"
                                                filter_match_mode="contains"
                                                onkeyup="dtFilter.textKeyUP('-DOData', '3');"><button type="button"
                                                id="dtFilter-filter--DOData-3-reset"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-DOData', '3', 'clear'); return false;"
                                                class="dtFilter-filter-reset-button">x</button></div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div id="dtFilter-filter-wrapper--DOData-4" class="dtFilter-filter-wrapper"><input
                                                type="text" id="dtFilter-filter--DOData-4" class="dtFilter-filter input-xs"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);" placeholder="[Customer]"
                                                filter_match_mode="contains"
                                                onkeyup="dtFilter.textKeyUP('-DOData', '4');"><button type="button"
                                                id="dtFilter-filter--DOData-4-reset"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-DOData', '4', 'clear'); return false;"
                                                class="dtFilter-filter-reset-button">x</button></div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div id="dtFilter-filter-wrapper--DOData-5" class="dtFilter-filter-wrapper"><input
                                                type="text" id="dtFilter-filter--DOData-5" class="dtFilter-filter input-xs"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);" placeholder="[Address]"
                                                filter_match_mode="contains"
                                                onkeyup="dtFilter.textKeyUP('-DOData', '5');"><button type="button"
                                                id="dtFilter-filter--DOData-5-reset"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-DOData', '5', 'clear'); return false;"
                                                class="dtFilter-filter-reset-button">x</button></div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div id="dtFilter-filter-wrapper--DOData-6" class="dtFilter-filter-wrapper"><input
                                                type="text" id="dtFilter-filter--DOData-6" class="dtFilter-filter input-xs"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);" placeholder="[Status]"
                                                filter_match_mode="contains"
                                                onkeyup="dtFilter.textKeyUP('-DOData', '6');"><button type="button"
                                                id="dtFilter-filter--DOData-6-reset"
                                                onmousedown="dtFilter.stopPropagation(event);"
                                                onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-DOData', '6', 'clear'); return false;"
                                                class="dtFilter-filter-reset-button">x</button></div>
                                    </th>
                                    <th style="min-width:30px; width: 30px; text-align: center;" rowspan="1" colspan="1"><i
                                            class="fa fa-chain"></i></th>
                                    <th style="width:100px; text-align:center;" rowspan="1" colspan="1">Actions</th>
                                </tr>
                            </tfoot>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                <tr class="delivery_link" id="1">
                                    <td class="">
                                        <div class="text-center">
                                            <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false"
                                                style="position: relative;"><input class="checkbox multi-select input-xs"
                                                    type="checkbox" name="val[]" value="1"
                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                    class="iCheck-helper"
                                                    style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                            </div>
                                        </div>
                                    </td>
                                    <td class=" sorting_1">22/02/2021 09:15:00</td>
                                    <td class="">DO2021/02/0001</td>
                                    <td class="">SALE2021/02/0911</td>
                                    <td class="">Rasel </td>
                                    <td class="">
                                        <p>mohakhali Dohs Dhaka Bangladesh<br>Tel: 01855102220 Email:</p>
                                    </td>
                                    <td class="">
                                        <div class="text-center"><span class="label label-warning">Packing</span></div>
                                    </td>
                                    <td class=""></td>
                                    <td class="">
                                        <div class="text-center">
                                            <div class="btn-group text-left"><button type="button"
                                                    class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span
                                                        class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li><a href="#" data-toggle="modal" data-target="#myModal"><i
                                                                class="fa fa-file-text-o"></i> Delivery Details</a></li>
                                                    <li><a href="#" data-toggle="modal" data-target="#myModal"><i
                                                                class="fa fa-edit"></i> Edit Delivery</a></li>
                                                    <li><a href="#"><i class="fa fa-file-pdf-o"></i> Download as PDF</a>
                                                    </li>
                                                    <li><a href="#" class="po" title="<b>Delete Delivery</b>"
                                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/sales/delete_delivery/1'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                            rel="popover"><i class="fa fa-trash-o"></i> Delete
                                                            Delivery</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-md-6 text-left">
                                <div class="dataTables_info" id="DOData_info">Showing 1 to 1 of 1 entries</div>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="dataTables_paginate paging_bootstrap">
                                    <ul class="pagination pagination-sm">
                                        <li class="prev disabled"><a href="#"> &lt; Previous</a></li>
                                        <li class="active"><a href="#">1</a></li>
                                        <li class="next disabled"><a href="#">Next &gt; </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
