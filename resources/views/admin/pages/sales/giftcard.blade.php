@extends('admin.layouts.master')
@section('title')
Product List
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li class="active">Gift Card</li>
            <li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            
            </li>
        </ul>
    </div>
 </div>

 <div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-gift"></i>Gift Cards</h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="http://localhost/azanwholesale/admin/sales/add_gift_card" data-toggle="modal" data-target="#myModal">
                                <i class="fa fa-plus"></i> Add Gift Card                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel" data-action="export_excel">
                                <i class="fa fa-file-excel-o"></i> Export to Excel file                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#" id="delete" data-action="delete">
                                <i class="fa fa-trash-o"></i> Delete Gift Cards                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext">Please use the table below to navigate or filter the results. You can download the table as excel and pdf.</p>

                <div class="table-responsive">
                    <div id="GCData_wrapper" class="dataTables_wrapper form-inline" role="grid"><div class="row"><div class="col-md-6 text-left"><div id="GCData_length" class="dataTables_length"><label>Show <div class="select2-container select input-xs" id="s2id_autogen1"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen input-xs" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input input-xs" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div><select size="1" name="GCData_length" aria-controls="GCData" tabindex="-1" title="" style="display: none;" class="select input-xs"><option value="10">10</option><option value="25" selected="selected">25</option><option value="50">50</option><option value="100">100</option><option value="-1">All</option></select> </label></div></div><div class="col-md-6 text-right"><div class="dataTables_filter" id="GCData_filter"><label>Search <input type="text" aria-controls="GCData" class="input-xs"></label></div></div><div id="GCData_processing" class="dataTables_processing" style="visibility: hidden;">Processing...</div></div><table id="GCData" class="table table-bordered table-hover table-striped dataTable" aria-describedby="GCData_info">
                        <thead>
                        <tr role="row"><th style="min-width: 30px; width: 19px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                                
                            ">
                                <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkth input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                            </th><th class="sorting" role="columnheader" tabindex="0" aria-controls="GCData" rowspan="1" colspan="1" aria-label="Card No: activate to sort column ascending" style="width: 161px;">Card No</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="GCData" rowspan="1" colspan="1" aria-label="Value: activate to sort column ascending" style="width: 161px;">Value</th><th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="GCData" rowspan="1" colspan="1" aria-label="Balance: activate to sort column ascending" style="width: 161px;">Balance</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="GCData" rowspan="1" colspan="1" aria-label="Created by: activate to sort column ascending" style="width: 162px;">Created by</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="GCData" rowspan="1" colspan="1" aria-label="Customer: activate to sort column ascending" style="width: 161px;">Customer</th><th class="sorting" role="columnheader" tabindex="0" aria-controls="GCData" rowspan="1" colspan="1" aria-label="Expiry: activate to sort column ascending" style="width: 161px;">Expiry</th><th style="width:65px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th></tr>
                        </thead>
                        
                    <tbody role="alert" aria-live="polite" aria-relevant="all"><tr class="odd"><td valign="top" colspan="8" class="dataTables_empty">No data available in table</td></tr></tbody></table><div class="row"><div class="col-md-6 text-left"><div class="dataTables_info" id="GCData_info">Showing 0 to 0 of 0 entries</div></div><div class="col-md-6 text-right"><div class="dataTables_paginate paging_bootstrap"><ul class="pagination pagination-sm"><li class="prev disabled"><a href="#"> &lt; Previous</a></li><li class="next disabled"><a href="#">Next &gt; </a></li></ul></div></div></div></div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

