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
                <li class="active">Finalize Stock Count</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Finalize Stock Count</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="#" enctype="multipart/form-data" method="POST">

                        <button type="submit" class="bv-hidden-submit"
                            style="display: none; width: 0px; height: 0px;"></button>
                     

                        <input type="hidden" name="count_id" value="72">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            Stock Count </div>
                                        <div class="panel-body">
                                            <table class="table table-striped table-bordered" style="margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td>Warehouse</td>
                                                        <td>Eurasia Supplies ( 2 )</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Date</td>
                                                        <td>09/09/2021 00:37</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Reference</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Type</td>
                                                        <td>Full</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="panel panel-default download_csv">
                                        <div class="panel-body">
                                            <a href="#"
                                                class="btn btn-primary pull-right">
                                                <i class="fa fa-download"></i> Download CSV file of current stock </a>
                                            <span class="text-success">
                                                The first line in downloaded csv file should remain as it is. Please do not
                                                change the order of columns.</span><br>The correct column order is
                                            <span class="text-info">
                                                (Product Code, Product Name, Variant, Expected, Counted)
                                            </span>
                                            &amp; you must follow this.<br>Please make sure the csv file is UTF-8 encoded
                                            and not saved with byte order mark (BOM).<br>
                                            <strong>You just need to update the COUNTED column in the downloaded csv
                                                file.</strong>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="csv_file">Upload File *</label>
                                        <span class="file-input file-input-new">
                                            <div class="input-group ">
                                                <div tabindex="-1" class="form-control file-caption  kv-fileinput-caption">
                                                    <div class="file-caption-name"></div>
                                                </div>
                                                <div class="input-group-btn">
                                                    <button type="button"
                                                        class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i
                                                            class="fa fa-ban-circle"></i> Remove</button>

                                                    <div class="btn btn-primary btn-file"> <i class="fa fa-folder-open"></i>
                                                        &nbsp;Browse ... <input type="file" data-browse-label="Browse ..."
                                                            name="csv_file" class="form-control file"
                                                            data-show-upload="false" data-show-preview="false" id="csv_file"
                                                            required="required" data-bv-field="csv_file"></div>
                                                </div>
                                            </div>
                                        </span>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="csv_file"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="qanote">Note</label>
                                        <div class="redactor_box">
                                            <ul class="redactor_toolbar" id="redactor_toolbar_0">
                                                <div class="redactor_dropdown redactor_dropdown_box_formatting"
                                                    style="display: none;"><a href="#" class=" redactor_dropdown_p"
                                                        tabindex="-1">Normal text</a><a href="#"
                                                        class="redactor_format_pre redactor_dropdown_pre"
                                                        tabindex="-1">Code</a><a href="#"
                                                        class="redactor_format_h3 redactor_dropdown_h3" tabindex="-1">Header
                                                        3</a><a href="#" class="redactor_format_h4 redactor_dropdown_h4"
                                                        tabindex="-1">Header 4</a></div>
                                                <li><a href="javascript:;" title="Formatting" tabindex="-1"
                                                        class="redactor_btn redactor_btn_formatting"></a></li>
                                                <li class="redactor_separator"></li>
                                                <li><a href="javascript:;" title="Align text to the left" tabindex="-1"
                                                        class="redactor_btn redactor_btn_alignleft"></a></li>
                                                <li><a href="javascript:;" title="Center text" tabindex="-1"
                                                        class="redactor_btn redactor_btn_aligncenter"></a></li>
                                                <li><a href="javascript:;" title="Align text to the right" tabindex="-1"
                                                        class="redactor_btn redactor_btn_alignright"></a></li>
                                                <li><a href="javascript:;" title="Justify text" tabindex="-1"
                                                        class="redactor_btn redactor_btn_justify"></a></li>
                                                <li class="redactor_separator"></li>
                                                <li><a href="javascript:;" title="Bold" tabindex="-1"
                                                        class="redactor_btn redactor_btn_bold"></a></li>
                                                <li><a href="javascript:;" title="Italic" tabindex="-1"
                                                        class="redactor_btn redactor_btn_italic"></a></li>
                                                <li><a href="javascript:;" title="Underline" tabindex="-1"
                                                        class="redactor_btn redactor_btn_underline"></a></li>
                                                <li class="redactor_separator"></li>
                                                <li><a href="javascript:;" title="• Unordered List" tabindex="-1"
                                                        class="redactor_btn redactor_btn_unorderedlist"></a></li>
                                                <li><a href="javascript:;" title="1. Ordered List" tabindex="-1"
                                                        class="redactor_btn redactor_btn_orderedlist"></a></li>
                                                <li class="redactor_separator"></li>
                                                <div class="redactor_dropdown redactor_dropdown_box_link"
                                                    style="display: none;"><a href="#" class=" redactor_dropdown_link"
                                                        tabindex="-1">Insert link</a><a href="#"
                                                        class=" redactor_dropdown_unlink" tabindex="-1">Unlink</a></div>
                                                <li><a href="javascript:;" title="Link" tabindex="-1"
                                                        class="redactor_btn redactor_btn_link"></a></li>
                                                <li class="redactor_separator"></li>
                                                <li><a href="javascript:;" title="HTML" tabindex="-1"
                                                        class="redactor_btn redactor_btn_html"></a></li>
                                            </ul>
                                            <div class="redactor_form-control redactor_editor" contenteditable="true"
                                                dir="ltr" style="min-height: 100px;">
                                                <p>​</p>
                                            </div><textarea name="note" cols="40" rows="10" class="form-control"
                                                id="qanote" style="margin-top: 10px; height: 100px; display: none;"
                                                dir="ltr"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>

                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="stock_count" value="Submit" id="stock_count"
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <button type="button" class="btn btn-danger" id="reset">Reset</button>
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
