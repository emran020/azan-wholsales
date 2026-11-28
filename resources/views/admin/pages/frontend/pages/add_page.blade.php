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
        <div class="box">
           <div class="box-header">
              <h2 class="blue"><i class="fa-fw fa fa-cog"></i>Add Page</h2>
           </div>
           <div class="box-content">
              <div class="row">
                 <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are required input fields.</p>
                    <form action="http://localhost/azanwholesale/admin/shop_settings/add_page" data-toggle="validator" role="form" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form">
                       <button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"></button>
                       <input type="hidden" name="token" value="a866e43bdcf7bce73e99527f3dd95459">
                       <div class="row">
                          <div class="col-md-12">
                             <div class="col-md-6">
                                <div class="form-group">
                                   <label for="name">Name *</label>                                <input type="text" name="name" value="" class="form-control" id="name" pattern=".{3,15}" required="" data-fv-notempty-message="Title is required" data-bv-field="name">
                                   <small class="help-block" data-bv-validator="notEmpty" data-bv-for="name" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small><small class="help-block" data-bv-validator="regexp" data-bv-for="name" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value matching the pattern</small>
                                </div>
                             </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                   <label for="slug">Slug *</label>                                <input type="text" name="slug" value="" class="form-control" id="slug" required="" data-fv-notempty-message="Slug is required" data-bv-field="slug">
                                   <small class="help-block" data-bv-validator="notEmpty" data-bv-for="slug" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                </div>
                             </div>
                             <div class="clearfix"></div>
                             <div class="col-md-8">
                                <div class="form-group">
                                   <label for="title">Title *</label>                                <input type="text" name="title" value="" class="form-control" id="title" pattern=".{3,60}" required="" data-fv-notempty-message="Title is required" data-bv-field="title">
                                   <small class="help-block" data-bv-validator="notEmpty" data-bv-for="title" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small><small class="help-block" data-bv-validator="regexp" data-bv-for="title" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value matching the pattern</small>
                                </div>
                             </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                   <label for="order_no">Menu Order *</label>                                <input type="text" name="order_no" value="" class="form-control" id="order_no" required="" data-bv-field="order_no">
                                   <small class="help-block" data-bv-validator="notEmpty" data-bv-for="order_no" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                </div>
                             </div>
                             <div class="clearfix"></div>
                             <div class="col-md-12">
                                <div class="form-group">
                                   <label for="description">Description *</label> 
								   <input type="text" name="description" value="" class="form-control" id="description" required="" data-fv-notempty-message="Description is required" data-bv-field="description">
                                   <small class="help-block" data-bv-validator="notEmpty" data-bv-for="description" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                </div>
                                <div class="form-group">
                                   <label for="body">Body *</label>                                
                                   <div class="redactor_box">
                                      <ul class="redactor_toolbar" id="redactor_toolbar_0">
                                         <div class="redactor_dropdown redactor_dropdown_box_formatting" style="display: none;"><a href="#" class=" redactor_dropdown_p" tabindex="-1">Normal text</a><a href="#" class="redactor_format_pre redactor_dropdown_pre" tabindex="-1">Code</a><a href="#" class="redactor_format_h3 redactor_dropdown_h3" tabindex="-1">Header 3</a><a href="#" class="redactor_format_h4 redactor_dropdown_h4" tabindex="-1">Header 4</a></div>
                                         <li><a href="javascript:;" title="Formatting" tabindex="-1" class="redactor_btn redactor_btn_formatting"></a></li>
                                         <li class="redactor_separator"></li>
                                         <li><a href="javascript:;" title="Align text to the left" tabindex="-1" class="redactor_btn redactor_btn_alignleft"></a></li>
                                         <li><a href="javascript:;" title="Center text" tabindex="-1" class="redactor_btn redactor_btn_aligncenter"></a></li>
                                         <li><a href="javascript:;" title="Align text to the right" tabindex="-1" class="redactor_btn redactor_btn_alignright"></a></li>
                                         <li><a href="javascript:;" title="Justify text" tabindex="-1" class="redactor_btn redactor_btn_justify"></a></li>
                                         <li class="redactor_separator"></li>
                                         <li><a href="javascript:;" title="Bold" tabindex="-1" class="redactor_btn redactor_btn_bold"></a></li>
                                         <li><a href="javascript:;" title="Italic" tabindex="-1" class="redactor_btn redactor_btn_italic"></a></li>
                                         <li><a href="javascript:;" title="Underline" tabindex="-1" class="redactor_btn redactor_btn_underline"></a></li>
                                         <li class="redactor_separator"></li>
                                         <li><a href="javascript:;" title="• Unordered List" tabindex="-1" class="redactor_btn redactor_btn_unorderedlist"></a></li>
                                         <li><a href="javascript:;" title="1. Ordered List" tabindex="-1" class="redactor_btn redactor_btn_orderedlist"></a></li>
                                         <li class="redactor_separator"></li>
                                         <div class="redactor_dropdown redactor_dropdown_box_link" style="display: none;"><a href="#" class=" redactor_dropdown_link" tabindex="-1">Insert link</a><a href="#" class=" redactor_dropdown_unlink" tabindex="-1">Unlink</a></div>
                                         <li><a href="javascript:;" title="Link" tabindex="-1" class="redactor_btn redactor_btn_link"></a></li>
                                         <li class="redactor_separator"></li>
                                         <li><a href="javascript:;" title="HTML" tabindex="-1" class="redactor_btn redactor_btn_html"></a></li>
                                      </ul>
                                      <div class="redactor_form-control redactor_body redactor_editor" contenteditable="true" dir="ltr" style="min-height: 100px;">
                                         <p>​</p>
                                      </div>
                                      <textarea name="body" cols="40" rows="10" class="form-control body" id="body" required="" data-fv-notempty-message="Body is required" dir="ltr" data-bv-field="body" style="display: none;"></textarea>
                                   </div>
                                   <small class="help-block" data-bv-validator="notEmpty" data-bv-for="body" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                </div>
                                <label class="checkbox" for="active">
                                   <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false" style="position: relative;"><input type="checkbox" name="active" value="1" id="active" checked="checked" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
                                   Show in top menus                            
                                </label>
                                <input type="submit" name="add_page" value="Add Page" class="btn btn-primary">
                             </div>
                          </div>
                       </div>
                    </form>
                 </div>
              </div>
           </div>
        </div>
        <div class="clearfix"></div>
     </div>
     
</div>
@endsection