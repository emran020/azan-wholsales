@extends('admin.layouts.master')

@section('title')
    Add Product
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Transfers</a></li>
                <li><a href="">Add Transfers by CSV</a></li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Transfer by CSV</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
    
                    <p class="introtext">Please fill in the information below. The field labels marked with * are required input fields.</p>
                    <form action="http://localhost/azanholesale/admin/transfers/transfer_by_csv" data-toggle="validator" role="form" enctype="multipart/form-data" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form"><button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"></button>
    <input type="hidden" name="token" value="d230a57cbe40deeb7fdc77cfbefd0d26">                    
    
    
                    <div class="row">
                        <div class="col-lg-12">
    
                                                        <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="todate">Date *</label>                                    <input type="text" name="date" value="" class="form-control input-tip datetime" id="todate" required="required" data-original-title="" title="" data-bv-field="date">
                                    <small class="help-block" data-bv-validator="notEmpty" data-bv-for="date" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
                                </div>
                                                    <div class="col-md-4">
                                <div class="form-group">
                                    <label for="toref">Reference No</label>                                <input type="text" name="reference_no" value="TR1740" class="form-control input-tip" id="toref" data-original-title="" title="">
                                </div>
                            </div>
    
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="to_warehouse">To Warehouse *</label>                                <div class="select2-container form-control input-tip select" id="s2id_to_warehouse" style="width:100%;" data-original-title="" title=""><a href="javascript:void(0)" class="select2-choice select2-default" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-1">Select To Warehouse</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen1" class="select2-offscreen">To Warehouse</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen1_search" class="select2-offscreen">To Warehouse</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-1" id="s2id_autogen1_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-1">   </ul></div></div><select name="to_warehouse" id="to_warehouse" class="form-control input-tip select" data-placeholder="Select To Warehouse" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="To Warehouse" data-bv-field="to_warehouse">
    <option value="" selected="selected"></option>
    <option value="6">Azan Wholesale</option>
    <option value="7">Eurasia Supplies</option>
    <option value="8">Shop Eurasia Supplies</option>
    <option value="9">Eurasia SKS Shop</option>
    </select>
                                <small class="help-block" data-bv-validator="notEmpty" data-bv-for="to_warehouse" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
                            </div>
    
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tostatus">Status *</label>                                <div class="select2-container form-control input-tip select" id="s2id_tostatus" style="width:100%;" data-original-title="" title=""><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">Completed</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen">Status</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen">Status</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div><select name="status" id="tostatus" class="form-control input-tip select" data-placeholder="Select Status" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Status" data-bv-field="status">
    <option value="completed">Completed</option>
    <option value="pending">Pending</option>
    <option value="sent">Sent</option>
    </select>
                                <small class="help-block" data-bv-validator="notEmpty" data-bv-for="status" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
                            </div>
    
                            <div class="col-md-4">
                                <div class="form-group" style="margin-bottom:5px;">
                                    <label for="toshipping">Shipping</label>                                <input type="text" name="shipping" value="" class="form-control input-tip" id="toshipping" data-original-title="" title="">
                                </div>
                            </div>
    
                            <div class="col-md-12">
                                <div class="panel panel-warning">
                                    <div class="panel-heading">Please select these before adding any product</div>
                                    <div class="panel-body" style="padding: 5px;">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="from_warehouse">From Warehouse *</label>                                            <div class="select2-container form-control input-tip select" id="s2id_from_warehouse" style="width:100%;" data-original-title="" title=""><a href="javascript:void(0)" class="select2-choice select2-default" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-3">Select From Warehouse</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen3" class="select2-offscreen">From Warehouse</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-3" id="s2id_autogen3"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen3_search" class="select2-offscreen">From Warehouse</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-3" id="s2id_autogen3_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-3">   </ul></div></div><select name="from_warehouse" id="from_warehouse" class="form-control input-tip select" data-placeholder="Select From Warehouse" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="From Warehouse" data-bv-field="from_warehouse">
    <option value="" selected="selected"></option>
    <option value="6">Azan Wholesale</option>
    <option value="7">Eurasia Supplies</option>
    <option value="8">Shop Eurasia Supplies</option>
    <option value="9">Eurasia SKS Shop</option>
    </select>
                                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="from_warehouse" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
                                        </div>
    
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
    
                            <div class="col-md-12" id="sticker">
                                <div class="well well-sm">
                                    <a href="http://localhost/azanholesale/assets/csv/sample_transfer_products.csv" class="btn btn-info pull-right"><i class="icon-download icon-white"></i> Download
                                        Sample File</a>
                                    <span class="text-warning">The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span><br>The correct column order is <span class="text-info">(Product Code, Unit Cost, Quantity                                    , Product Variant, Expiry                                    )</span> &amp; you must follow this.<br>Please make sure the csv file is UTF-8 encoded and not saved with byte order mark (BOM).<br>
                                    <strong>First two columns are required and others are optional.</strong>
                                </div>
                                <div class="clearfix"></div>
                            </div>
    
                            <div class="clearfix"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="csv_file">CSV File *</label>                                <span class="file-input file-input-new">
    <div class="input-group ">
       <div tabindex="-1" class="form-control file-caption  kv-fileinput-caption">
       <div class="file-caption-name"></div>
    </div>
       <div class="input-group-btn">
           <button type="button" class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i class="fa fa-ban-circle"></i> Remove</button>
           
           <div class="btn btn-primary btn-file"> <i class="fa fa-folder-open"></i> &nbsp;Browse ... <input id="csv_file" type="file" data-browse-label="Browse ..." name="userfile" required="required" data-show-upload="false" data-show-preview="false" class="form-control file" data-bv-field="userfile"></div>
       </div>
    </div></span>
                                <small class="help-block" data-bv-validator="notEmpty" data-bv-for="userfile" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="document">Attach Document</label>                                <span class="file-input file-input-new">
    <div class="input-group ">
       <div tabindex="-1" class="form-control file-caption  kv-fileinput-caption">
       <div class="file-caption-name"></div>
    </div>
       <div class="input-group-btn">
           <button type="button" class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i class="fa fa-ban-circle"></i> Remove</button>
           
           <div class="btn btn-primary btn-file"> <i class="fa fa-folder-open"></i> &nbsp;Browse ... <input id="document" type="file" data-browse-label="Browse ..." name="document" data-show-upload="false" data-show-preview="false" class="form-control file"></div>
       </div>
    </div></span>
                                </div>
                            </div>
    
                            <div class="clearfix"></div>
    
                            <div class="col-md-12">
                                <div class="from-group">
                                    <label for="tonote">Note</label>                                <div class="redactor_box"><ul class="redactor_toolbar" id="redactor_toolbar_0"><div class="redactor_dropdown redactor_dropdown_box_formatting" style="display: none;"><a href="#" class=" redactor_dropdown_p" tabindex="-1">Normal text</a><a href="#" class="redactor_format_pre redactor_dropdown_pre" tabindex="-1">Code</a><a href="#" class="redactor_format_h3 redactor_dropdown_h3" tabindex="-1">Header 3</a><a href="#" class="redactor_format_h4 redactor_dropdown_h4" tabindex="-1">Header 4</a></div><li><a href="javascript:;" title="Formatting" tabindex="-1" class="redactor_btn redactor_btn_formatting"></a></li><li class="redactor_separator"></li><li><a href="javascript:;" title="Align text to the left" tabindex="-1" class="redactor_btn redactor_btn_alignleft"></a></li><li><a href="javascript:;" title="Center text" tabindex="-1" class="redactor_btn redactor_btn_aligncenter"></a></li><li><a href="javascript:;" title="Align text to the right" tabindex="-1" class="redactor_btn redactor_btn_alignright"></a></li><li><a href="javascript:;" title="Justify text" tabindex="-1" class="redactor_btn redactor_btn_justify"></a></li><li class="redactor_separator"></li><li><a href="javascript:;" title="Bold" tabindex="-1" class="redactor_btn redactor_btn_bold"></a></li><li><a href="javascript:;" title="Italic" tabindex="-1" class="redactor_btn redactor_btn_italic"></a></li><li><a href="javascript:;" title="Underline" tabindex="-1" class="redactor_btn redactor_btn_underline"></a></li><li class="redactor_separator"></li><li><a href="javascript:;" title="• Unordered List" tabindex="-1" class="redactor_btn redactor_btn_unorderedlist"></a></li><li><a href="javascript:;" title="1. Ordered List" tabindex="-1" class="redactor_btn redactor_btn_orderedlist"></a></li><li class="redactor_separator"></li><div class="redactor_dropdown redactor_dropdown_box_link" style="display: none;"><a href="#" class=" redactor_dropdown_link" tabindex="-1">Insert link</a><a href="#" class=" redactor_dropdown_unlink" tabindex="-1">Unlink</a></div><li><a href="javascript:;" title="Link" tabindex="-1" class="redactor_btn redactor_btn_link"></a></li><li class="redactor_separator"></li><li><a href="javascript:;" title="HTML" tabindex="-1" class="redactor_btn redactor_btn_html"></a></li></ul><div class="redactor_form-control redactor_editor" contenteditable="true" dir="ltr" style="min-height: 100px;"><p>​</p></div><textarea name="note" cols="40" rows="10" id="tonote" class="form-control" style="margin-top: 10px; height: 100px; display: none;" dir="ltr"></textarea></div>
                                </div>
    
    
                                <div class="from-group"><input type="submit" name="add_transfer" value="Submit" id="add_transfer" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
    </div>
                            </div>
    
                        </div>
                    </div>
    
    
                    </form>
                </div>
    
            </div>
        </div>
    </div>
@endsection
