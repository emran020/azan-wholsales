@extends('admin.layouts.master')

@section('title')
    Add Notifications
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
      <ul class="breadcrumb">
        <li>
          <a href="#">Home
          </a>
        </li>
        <li>
          Notifications
        </li>
        {{-- <li class="active">Add Adjustment
        </li> --}}
        <li class="right_log hidden-xs">
          Your IP Address ::1 
          <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )
          </span>                            
        </li>
      </ul>
    </div>
  </div>
  <div class="box">
    <div class="box-header">
      <h2 class="blue">
        <i class="fa-fw fa fa-info-circle">
        </i>Notifications
      </h2>
      <div class="box-icon">
        <ul class="btn-tasks">
          <li class="dropdown">
            <a href="" data-toggle="modal" data-target="#modalSubscriptionForm">
              <i class="icon fa fa-plus">
              </i>
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="box-content">
      <div class="row">
        <div class="col-lg-12">
          <p class="introtext">Please use the table below to navigate or filter the results. You can download the table as excel and pdf.
          </p>
          <div class="table-responsive">
            <div id="NTTable_wrapper" class="dataTables_wrapper form-inline" role="grid">
              <div class="row">
                <div class="col-md-6 text-left">
                </div>
              </div>
              <table id="example" cellpadding="0" cellspacing="0" border="0" class="table table-bordered table-hover table-striped dataTable" aria-describedby="NTTable_info">
                <thead>
                  <tr role="row">
                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="NTTable" rowspan="1" colspan="1" aria-label="Notifications: activate to sort column ascending" style="width: 742px;">Notifications
                    </th>
                    <th style="width: 122px;" class="sorting_asc" role="columnheader" tabindex="0" aria-controls="NTTable" rowspan="1" colspan="1" aria-label="Submitted at: activate to sort column ascending">Submitted at
                    </th>
                    <th style="width: 122px;" class="sorting_asc" role="columnheader" tabindex="0" aria-controls="NTTable" rowspan="1" colspan="1" aria-label="From: activate to sort column ascending">From
                    </th>
                    <th style="width: 122px;" class="sorting" role="columnheader" tabindex="0" aria-controls="NTTable" rowspan="1" colspan="1" aria-label="Till: activate to sort column ascending">Till
                    </th>
                    <th style="width: 62px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions
                    </th>
                  </tr>
                </thead>
                <tbody role="alert" aria-live="polite" aria-relevant="all">
                  <tr class="odd">
                    <td class="">
                      <p>Thank you for purchasing Stock Manager Advance. Please do not forget to check the documentation in help folder. If you find any error/bug, please email to support@tecdiary.com with details. You can send us your valued suggestions/feedback too.
                      </p>
                      <p>Please rate Stock Manager Advance on your download page of codecanyon.net
                      </p>
                    </td>
                    <td class=" sorting_1">15/08/2014 05:00:57
                    </td>
                    <td class=" sorting_2">01/01/2015 00:00:00
                    </td>
                    <td class="">01/01/2017 00:00:00
                    </td>
                    <td class="">
                      <div class="text-center">
                        <a href="http://localhost/azanholesale/admin/notifications/edit/1" data-toggle="modal" data-target="#myModal" class="tip" title="" data-original-title="Edit Notifications">
                          <i class="fa fa-edit">
                          </i>
                        </a> 
                        <a href="#" class="tip po" title="" data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/notifications/delete/1'>Yes I'm sure</a> <button class='btn po-close'>No</button>" rel="popover" data-original-title="<b>Delete Notifications</b>">
                          <i class="fa fa-trash-o">
                          </i>
                        </a>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <!--<p><a href="http://localhost/azanholesale/admin/notifications/add" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Add Notifications</a></p>-->
        </div>
      </div>
    </div>
  </div> 
  {{-- Start Insert Modal --}}
<div class="modal fade" id="modalSubscriptionForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
   <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title w-100 font-weight-bold">ADD NOTIFICATIONS</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
     </div>
      <form action="" data-toggle="validator" role="form" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form">
        <div class="modal-body">
          <p>Please fill in the information below. The field labels marked with * are required input fields.
          </p>
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group has-feedback">
                <label for="from_date">From 
                </label>                        
                <div class="controls">
                  <input type="date" name="from_date" value="" class="form-control datetime" id="from_date" required="required" data-bv-field="from_date">
                  <i class="form-control-feedback" data-bv-icon-for="from_date" style="display: none;">
                  </i>
                </div>
                <small class="help-block" data-bv-validator="notEmpty" data-bv-for="from_date" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value
                </small>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group has-feedback">
                <label for="to_date">Till
                </label>                        
                <div class="controls">
                  <input type="date" name="to_date" value="" class="form-control datetime" id="to_date" required="required" data-bv-field="to_date">
                  <i class="form-control-feedback" data-bv-icon-for="to_date" style="display: none;">
                  </i>
                </div>
                <small class="help-block" data-bv-validator="notEmpty" data-bv-for="to_date" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value
                </small>
              </div>
            </div>
          </div>
          <div class="form-group has-feedback">
            <label for="comment">comment 
            </label>                
            <textarea name="" id="comment" cols="30" rows="10" required="required"></textarea>
            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="comment" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value
            </small>
          </div>
          <div class="form-group">
            <div class="iradio_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
              <input type="radio" class="checkbox" name="scope" value="1" id="customer" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
              {{-- <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
              </ins> --}}
            </div>
            <label for="customer" class="padding05">For Customers only
            </label>
            <div class="iradio_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;">
              <input type="radio" class="checkbox" name="scope" value="2" id="staff" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
              {{-- <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
              </ins> --}}
            </div>
            <label for="staff" class="padding05">For Staff only
            </label>
            <div class="iradio_square-blue " aria-checked="false" aria-disabled="false" style="position: relative;">
              <input type="radio" class="checkbox" name="scope" value="3" id="both" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
              {{-- <ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;">
              </ins> --}}
            </div>
            <label for="both" class="padding05">For Both
            </label>
          </div>
        </div>
        <div class="modal-footer">
          <input type="submit" name="add_notification" value="Add Notifications" class="btn btn-primary">
        </div>
      </form>
      
   </div>
</div>
</div>
{{-- End Insert Modal --}}
@endsection
@push('scripts')
    <script>
          $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

            
        });
    </script>
    {{-- <script>
     (jQuery);    $.extend(true, $.fn.dataTable.defaults, {"oLanguage":{"sEmptyTable":"No data available in table","sInfo":"Showing _START_ to _END_ of _TOTAL_ entries","sInfoEmpty":"Showing 0 to 0 of 0 entries","sInfoFiltered":"(filtered from _MAX_ total entries)","sInfoPostFix":"","sInfoThousands":",","sLengthMenu":"Show _MENU_ ","sLoadingRecords":"Loading...","sProcessing":"Processing...","sSearch":"Search","sZeroRecords":"No matching records found","oAria":{"sSortAscending":": activate to sort column ascending","sSortDescending":": activate to sort column descending"},"oPaginate":{"sFirst":"<< First","sLast":"Last >>","sNext":"Next >","sPrevious":"< Previous"}}});
      // $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
  </script> --}}
  @endpush