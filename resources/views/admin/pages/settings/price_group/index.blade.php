@extends('admin.layouts.master')
@section('title')
Pos Sales
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li><a href="#">System Settings</a></li>
            <li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> 
            </li>
        </ul>
    </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
           <div class="alerts-con"></div>
           {{-- <script>
              $(document).ready(function () {
                  oTable = $('#CGData').dataTable({
                      "aaSorting": [[1, "asc"]],
                      "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                      "iDisplayLength": 25,
                      'bProcessing': true, 'bServerSide': true,
                      'sAjaxSource': 'http://localhost/azanwholesale/admin/system_settings/getCustomerGroups',
                      'fnServerData': function (sSource, aoData, fnCallback) {
                          aoData.push({
                              "name": "token",
                              "value": "a866e43bdcf7bce73e99527f3dd95459"
                          });
                          $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
                      },
                      "aoColumns": [{"bSortable": false, "mRender": checkbox}, null, null, {"bSortable": false}]
                  });
              });
           </script> --}}
           <form action="http://localhost/azanwholesale/admin/system_settings/customer_group_actions" id="action-form" method="post" accept-charset="utf-8">
              <input type="hidden" name="token" value="a866e43bdcf7bce73e99527f3dd95459" class="input-xs">
              <div class="box">
                 <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-building"></i>Customer Groups</h2>
                    <div class="box-icon">
                       <ul class="btn-tasks">
                          <li class="dropdown">
                             <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i></a>
                             <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                <li><a href="http://localhost/azanwholesale/admin/system_settings/add_customer_group" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> Add Customer Group</a></li>
                                <li><a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file</a></li>
                                <li class="divider"></li>
                                <li><a href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i> Delete Customer Groups</a></li>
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
                             <div id="CGData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                                <div class="row">
                                   <div class="col-md-6 text-left">
                                      <div id="CGData_length" class="dataTables_length">
                                         <label>
                                            Show 
                                            <div class="select2-container select input-xs" id="s2id_autogen1">
                                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a>
                                         <label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen input-xs" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input input-xs" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div>
                                         <select size="1" name="CGData_length" aria-controls="CGData" tabindex="-1" title="" style="display: none;" class="select input-xs">
                                            <option value="10">10</option>
                                            <option value="25" selected="selected">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="-1">All</option>
                                         </select>
                                         </label>
                                      </div>
                                   </div>
                                   <div class="col-md-6 text-right">
                                      <div class="dataTables_filter" id="CGData_filter"><label>Search <input type="text" aria-controls="CGData" class="input-xs"></label></div>
                                   </div>
                                   <div id="CGData_processing" class="dataTables_processing" style="visibility: hidden;">Processing...</div>
                                </div>
                                <table id="CGData" class="table table-bordered table-hover table-striped reports-table dataTable" aria-describedby="CGData_info">
                                   <thead>
                                      <tr role="row">
                                         <th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                                            ">
                                            <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkth input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                         </th>
                                         <th class="sorting_asc" role="columnheader" tabindex="0" aria-controls="CGData" rowspan="1" colspan="1" aria-label="Name: activate to sort column ascending" style="width: 326px;">Name</th>
                                         <th class="sorting" role="columnheader" tabindex="0" aria-controls="CGData" rowspan="1" colspan="1" aria-label="Percentage: activate to sort column ascending" style="width: 560px;">Percentage</th>
                                         <th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                                      </tr>
                                   </thead>
                                   <tbody role="alert" aria-live="polite" aria-relevant="all">
                                      <tr class="odd">
                                         <td class="">
                                            <div class="text-center">
                                               <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="3" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                            </div>
                                         </td>
                                         <td class=" sorting_1">Distributor</td>
                                         <td class="">-15</td>
                                         <td class="">
                                            <div class="text-center"><a href="http://localhost/azanwholesale/admin/system_settings/edit_customer_group/3" class="tip" title="" data-toggle="modal" data-target="#myModal" data-original-title="Edit Customer Group"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/system_settings/delete_customer_group/3'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Customer Group</b>"><i class="fa fa-trash-o"></i></a></div>
                                         </td>
                                      </tr>
                                      <tr class="even">
                                         <td class="">
                                            <div class="text-center">
                                               <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="1" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                            </div>
                                         </td>
                                         <td class=" sorting_1">General</td>
                                         <td class="">0</td>
                                         <td class="">
                                            <div class="text-center"><a href="http://localhost/azanwholesale/admin/system_settings/edit_customer_group/1" class="tip" title="" data-toggle="modal" data-target="#myModal" data-original-title="Edit Customer Group"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/system_settings/delete_customer_group/1'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Customer Group</b>"><i class="fa fa-trash-o"></i></a></div>
                                         </td>
                                      </tr>
                                      <tr class="odd">
                                         <td class="">
                                            <div class="text-center">
                                               <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="4" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                            </div>
                                         </td>
                                         <td class=" sorting_1">New Customer (+10)</td>
                                         <td class="">10</td>
                                         <td class="">
                                            <div class="text-center"><a href="http://localhost/azanwholesale/admin/system_settings/edit_customer_group/4" class="tip" title="" data-toggle="modal" data-target="#myModal" data-original-title="Edit Customer Group"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/system_settings/delete_customer_group/4'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Customer Group</b>"><i class="fa fa-trash-o"></i></a></div>
                                         </td>
                                      </tr>
                                      <tr class="even">
                                         <td class="">
                                            <div class="text-center">
                                               <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]" value="2" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                            </div>
                                         </td>
                                         <td class=" sorting_1">Reseller</td>
                                         <td class="">-5</td>
                                         <td class="">
                                            <div class="text-center"><a href="http://localhost/azanwholesale/admin/system_settings/edit_customer_group/2" class="tip" title="" data-toggle="modal" data-target="#myModal" data-original-title="Edit Customer Group"><i class="fa fa-edit"></i></a> <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/system_settings/delete_customer_group/2'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Customer Group</b>"><i class="fa fa-trash-o"></i></a></div>
                                         </td>
                                      </tr>
                                   </tbody>
                                </table>
                                <div class="row">
                                   <div class="col-md-6 text-left">
                                      <div class="dataTables_info" id="CGData_info">Showing 1 to 4 of 4 entries</div>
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
              </div>
              <div style="display: none;">
                 <input type="hidden" name="form_action" value="" id="form_action" class="input-xs">
                 <input type="submit" name="submit" value="submit" id="action-form-submit" class="input-xs">
              </div>
           </form>
           <script language="javascript">
              $(document).ready(function () {
              
                  $('#delete').click(function (e) {
                      e.preventDefault();
                      $('#form_action').val($(this).attr('data-action'));
                      $('#action-form-submit').trigger('click');
                  });
              
                  $('#excel').click(function (e) {
                      e.preventDefault();
                      $('#form_action').val($(this).attr('data-action'));
                      $('#action-form-submit').trigger('click');
                  });
              
                  $('#pdf').click(function (e) {
                      e.preventDefault();
                      $('#form_action').val($(this).attr('data-action'));
                      $('#action-form-submit').trigger('click');
                  });
              
              });
           </script>
           <div class="clearfix"></div>
        </div>
     </div>
    
@endsection
