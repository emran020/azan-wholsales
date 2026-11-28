@extends('admin.layouts.master')

@section('title')
    Add Product
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
       <ul class="breadcrumb">
          <li><a href="#">Home</a></li>
          <li><a href="#">Products</a></li>
          <li class="active">Stock Counts</li>
          <li class="right_log hidden-xs">
             Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            
          </li>
       </ul>
    </div>
 </div>
 <div class="box">
    <div class="box-header">
       <h2 class="blue">
          <i class="fa-fw fa fa-barcode"></i>
          Stock Counts (All Warehouses)        
       </h2>
       <div class="box-icon">
          <ul class="btn-tasks">
             <li class="dropdown">
                <a href="{{route('admin.product.count_stock')}}" class="tip" data-placement="top" title="" data-original-title="Count Stock">
                <i class="icon fa fa-plus tip" data-original-title="" title=""></i>
                </a>
             </li>
             <li class="dropdown">
                <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-building-o tip" data-placement="left" title="" data-original-title="Warehouses"></i></a>
                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                   <li><a href="http://localhost/azanholesale/admin/products/stock_counts"><i class="fa fa-building-o"></i> All Warehouses</a></li>
                   <li class="divider"></li>
                   <li><a href="http://localhost/azanholesale/admin/products/stock_counts/6"><i class="fa fa-building"></i>Azan Wholesale</a></li>
                   <li><a href="http://localhost/azanholesale/admin/products/stock_counts/7"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                   <li><a href="http://localhost/azanholesale/admin/products/stock_counts/8"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
                   <li><a href="http://localhost/azanholesale/admin/products/stock_counts/9"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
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
                <div id="STData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                   <table id="example" class="table table-bordered table-condensed table-hover table-striped dataTable" aria-describedby="STData_info">
                      <thead>
                         <tr class="primary" role="row">
                            <th style="width: 190px;">Date</th>
                            <th  style="width: 192px;">Reference</th>
                            <th  style="width: 193px;">Warehouse</th>
                            <th  style="width: 90px;">Type</th>
                            <th  style="width: 191px;">Brands</th>
                            <th style="width: 193px;">Categories</th>
                            <th ><i class="fa fa-file-o"></i></th>
                            <th ><i class="fa fa-chain"></i></th>
                            <th>Actions</th>
                         </tr>
                      </thead>
                      <tfoot class="dtFilter">
                         <tr class="active">
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--STData-1" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--STData-1" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Date (yyyy-mm-dd)]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-STData', '1');"><button type="button" id="dtFilter-filter--STData-1-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-STData', '1', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--STData-2" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--STData-2" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Reference]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-STData', '2');"><button type="button" id="dtFilter-filter--STData-2-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-STData', '2', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--STData-3" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--STData-3" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Warehouse]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-STData', '3');"><button type="button" id="dtFilter-filter--STData-3-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-STData', '3', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--STData-4" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--STData-4" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Type]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-STData', '4');"><button type="button" id="dtFilter-filter--STData-4-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-STData', '4', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--STData-5" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--STData-5" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Brands]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-STData', '5');"><button type="button" id="dtFilter-filter--STData-5-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-STData', '5', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th rowspan="1" colspan="1">
                               <div id="dtFilter-filter-wrapper--STData-6" class="dtFilter-filter-wrapper"><input type="text" id="dtFilter-filter--STData-6" class="dtFilter-filter input-xs" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);" placeholder="[Categories]" filter_match_mode="contains" onkeyup="dtFilter.textKeyUP('-STData', '6');"><button type="button" id="dtFilter-filter--STData-6-reset" onmousedown="dtFilter.stopPropagation(event);" onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-STData', '6', 'clear'); return false;" class="dtFilter-filter-reset-button">x</button></div>
                            </th>
                            <th style="max-width:30px; text-align:center;" rowspan="1" colspan="1"><i class="fa fa-file-o"></i></th>
                            <th style="max-width:30px; text-align:center;" rowspan="1" colspan="1"><i class="fa fa-chain"></i></th>
                            <th style="width:65px; text-align:center;" rowspan="1" colspan="1">Actions</th>
                         </tr>
                      </tfoot>
                      <tbody>
                         <tr>
                            <td>09/09/2021 00:37:00</td>
                            <td>AA</td>
                            <td>Eurasia Supplies</td>
                            <td>
                               <div class="text-center"><label class="label label-success">Full</label></div>
                            </td>
                            <td>AA</td>
                            <td>AA</td>
                            <td>
                               <div class="text-center"><a href="" class="tip" title="" data-original-title="Download"><i class="fa fa-file-o"></i></a></div>
                            </td>
                            <td>AA</td>
                            <td>
                               <div class="text-center"><a href="" class="tip" title="" data-toggle="modal" data-target="#myModal" data-original-title="Details"><label class="label label-primary pointer">Details</label></a></div>
                            </td>
                         </tr>
                       
                      </tbody>
                   </table>
                </div>
             </div>
          </div>
       </div>
    </div>
 </div>
@endsection
@push('scripts')
    <script>
          $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

           
            
        });
    </script>
    <script>
     (jQuery);    $.extend(true, $.fn.dataTable.defaults, {"oLanguage":{"sEmptyTable":"No data available in table","sInfo":"Showing _START_ to _END_ of _TOTAL_ entries","sInfoEmpty":"Showing 0 to 0 of 0 entries","sInfoFiltered":"(filtered from _MAX_ total entries)","sInfoPostFix":"","sInfoThousands":",","sLengthMenu":"Show _MENU_ ","sLoadingRecords":"Loading...","sProcessing":"Processing...","sSearch":"Search","sZeroRecords":"No matching records found","oAria":{"sSortAscending":": activate to sort column ascending","sSortDescending":": activate to sort column descending"},"oPaginate":{"sFirst":"<< First","sLast":"Last >>","sNext":"Next >","sPrevious":"< Previous"}}});
      // $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
  </script>
@endpush