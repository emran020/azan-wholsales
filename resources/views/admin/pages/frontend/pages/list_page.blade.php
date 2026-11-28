@extends('admin.layouts.master')
@section('title')
System Settings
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
        <script>
           $(document).ready(function () {
               function active_yn(x) {
                   return x == 1 ? '<div class="text-center"><span class="label label-success">Yes</span></div>' : '<div class="text-center"><span class="label label-default">No</span></div>';  
               }
               function order_center(x) {
                   return '<div class="text-center">'+x+'</div>';  
               }
               oTable = $('#PgData').dataTable({
                   "aaSorting": [[4, "asc"]],
                   "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                   "iDisplayLength": 25,
                   'bProcessing': true, 'bServerSide': true,
                   'sAjaxSource': 'http://localhost/azanwholesale/admin/shop_settings/getPages',
                   'fnServerData': function (sSource, aoData, fnCallback) {
                       aoData.push({
                           "name": "token",
                           "value": "a866e43bdcf7bce73e99527f3dd95459"
                       });
                       $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
                   },
                   "aoColumns": [{"bSortable": false, "mRender": checkbox}, null, null, {"mRender": active_yn}, {"mRender": order_center}, null, {"bSortable": false}]
               });
           });
        </script>
        <form action="http://localhost/azanwholesale/admin/system_settings/currency_actions" id="action-form" method="post" accept-charset="utf-8">
           <input type="hidden" name="token" value="a866e43bdcf7bce73e99527f3dd95459" class="input-xs">
           <div class="box">
              <div class="box-header">
                 <h2 class="blue"><i class="fa-fw fa fa-money"></i>Pages</h2>
                 <div class="box-icon">
                    <ul class="btn-tasks">
                       <li class="dropdown">
                          <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                          <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions"></i>
                          </a>
                          <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                             <li>
                                <a href="http://localhost/azanwholesale/admin/shop_settings/add_page">
                                <i class="fa fa-plus"></i> Add Page                            </a>
                             </li>
                             <li class="divider"></li>
                             <li>
                                <a href="#" id="delete" data-action="delete">
                                <i class="fa fa-trash-o"></i> Delete Pages                            </a>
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
                          <div id="PgData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                             <div class="row">
                                <div class="col-md-6 text-left">
                                   <div id="PgData_length" class="dataTables_length">
                                      <label>
                                         Show 
                                         <div class="select2-container select input-xs" id="s2id_autogen1">
                                            <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">25</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a>
                                      <label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen input-xs" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input input-xs" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div>
                                      <select size="1" name="PgData_length" aria-controls="PgData" tabindex="-1" title="" style="display: none;" class="select input-xs">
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
                                   <div class="dataTables_filter" id="PgData_filter"><label>Search <input type="text" aria-controls="PgData" class="input-xs"></label></div>
                                </div>
                                <div id="PgData_processing" class="dataTables_processing" style="visibility: hidden;">Processing...</div>
                             </div>
                             <table id="PgData" class="table table-bordered table-hover table-striped dataTable" aria-describedby="PgData_info">
                                <thead>
                                   <tr role="row">
                                      <th style="min-width: 30px; width: 12px; text-align: center;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="
                                         ">
                                         <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input class="checkbox checkth input-xs" type="checkbox" name="check" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                      </th>
                                      <th class="col-xs-2 sorting" role="columnheader" tabindex="0" aria-controls="PgData" rowspan="1" colspan="1" aria-label="Name: activate to sort column ascending" style="width: 137px;">Name</th>
                                      <th class="col-xs-2 sorting" role="columnheader" tabindex="0" aria-controls="PgData" rowspan="1" colspan="1" aria-label="Slug: activate to sort column ascending" style="width: 136px;">Slug</th>
                                      <th class="col-xs-1 sorting" role="columnheader" tabindex="0" aria-controls="PgData" rowspan="1" colspan="1" aria-label="Active: activate to sort column ascending" style="width: 63px;">Active</th>
                                      <th class="col-xs-1 sorting_asc" role="columnheader" tabindex="0" aria-controls="PgData" rowspan="1" colspan="1" aria-label="Order: activate to sort column ascending" style="width: 64px;">Order</th>
                                      <th class="col-xs-6 sorting" role="columnheader" tabindex="0" aria-controls="PgData" rowspan="1" colspan="1" aria-label="Title: activate to sort column ascending" style="width: 432px;">Title</th>
                                      <th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
                                   </tr>
                                </thead>
                                <tbody role="alert" aria-live="polite" aria-relevant="all">
                                   <tr class="odd">
                                      <td valign="top" colspan="7" class="dataTables_empty">No data available in table</td>
                                   </tr>
                                </tbody>
                             </table>
                             <div class="row">
                                <div class="col-md-6 text-left">
                                   <div class="dataTables_info" id="PgData_info">Showing 0 to 0 of 0 entries</div>
                                </div>
                                <div class="col-md-6 text-right">
                                   <div class="dataTables_paginate paging_bootstrap">
                                      <ul class="pagination pagination-sm">
                                         <li class="prev disabled"><a href="#"> &lt; Previous</a></li>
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
           
           });
        </script>
        <div class="clearfix"></div>
     </div>
     
</div>
@endsection