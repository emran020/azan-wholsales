@extends('admin.layouts.master')

@section('title')
    Add Product
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li><li><a href="#">Products</a></li><li class="active">Print Barcodes</li><li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            </li>
        </ul>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
                                                                                                        <div class="alerts-con"></div>
<div class="box">
<div class="box-header no-print">
<h2 class="blue"><i class="fa-fw fa fa-plus"></i>Print Barcode/Label</h2>

<div class="box-icon">
<ul class="btn-tasks">
<li class="dropdown">
    <a href="#" onclick="window.print();return false;" id="print-icon" class="tip" title="" data-original-title="Print">
        <i class="icon fa fa-print"></i>
    </a>
</li>
</ul>
</div>
</div>
<div class="box-content">
<div class="row">
<div class="col-lg-12">
<p class="introtext no-print">You can visit <a href="http://localhost/azanholesale/admin/system_settings/categories">Categories</a>, <a href="http://localhost/azanholesale/admin/system_settings/subcategories">Sub Categories</a>, <a href="http://localhost/azanholesale/admin/purchases">Purchases</a> and <a href="http://localhost/azanholesale/admin/transfers">Transfers</a> to add products to this printing list.</p>

<div class="well well-sm no-print">
    <div class="form-group">
        <label for="add_item">Add Product</label>                        <input type="text" name="add_item" value="" class="form-control ui-autocomplete-input" id="add_item" placeholder="Add Item" autocomplete="off">
    </div>
    <form action="http://localhost/azanholesale/admin/products/print_barcodes" id="barcode-print-form" data-toggle="validator" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form"><button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"></button>
<input type="hidden" name="token" value="a87bb44939469f870da2265662b35dba">                                                                                           
    <div class="controls table-controls">
        <table id="bcTable" class="table items table-striped table-bordered table-condensed table-hover">
            <thead>
            <tr>
                <th class="col-xs-4">Product Name (Product Code)</th>
                <th class="col-xs-1">Quantity</th>
                <th class="col-xs-7">Variants</th>
                <th class="text-center" style="width:30px;">
                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
                </th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

        <div class="form-group">
            <label for="style">Style *</label>                                                        <div class="select2-container form-control tip" id="s2id_style" data-original-title="" title=""><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-1">24 per sheet (a4) (2.48" x 1.334")</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen1" class="select2-offscreen">Style</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen1_search" class="select2-offscreen">Style</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-1" id="s2id_autogen1_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-1">   </ul></div></div><select name="style" class="form-control tip" id="style" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Style" data-bv-field="style">
<option value="">Select Style</option>
<option value="40">40 per sheet (a4) (1.799" x 1.003")</option>
<option value="30">30 per sheet (2.625" x 1")</option>
<option value="24" selected="selected">24 per sheet (a4) (2.48" x 1.334")</option>
<option value="20">20 per sheet (4" x 1")</option>
<option value="18">18 per sheet (a4) (2.5" x 1.835")</option>
<option value="14">14 per sheet (4" x 1.33")</option>
<option value="12">12 per sheet (a4) (2.5" x 2.834")</option>
<option value="10">10 per sheet (4" x 2")</option>
<option value="50">Continuous feed</option>
</select>
            <div class="row cf-con" style="margin-top: 10px; display: none;">
                <div class="col-xs-4">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" name="cf_width" value="" class="form-control" id="cf_width" placeholder="Width">
                            <span class="input-group-addon" style="padding-left:10px;padding-right:10px;">Inches</span>
                        </div>
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" name="cf_height" value="" class="form-control" id="cf_height" placeholder="Height">
                            <span class="input-group-addon" style="padding-left:10px;padding-right:10px;">Inches</span>
                        </div>
                    </div>
                </div>
                <div class="col-xs-4">
                    <div class="form-group">
                                                            <div class="select2-container form-control" id="s2id_cf_orientation"><a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">Portrait</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen"></label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2"><div class="select2-drop select2-display-none select2-with-searchbox">   <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen"></label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>   <ul class="select2-results" role="listbox" id="select2-results-2">   </ul></div></div><select name="cf_orientation" class="form-control" id="cf_orientation" placeholder="Orientation" tabindex="-1" title="" style="display: none;">
<option value="0">Portrait</option>
<option value="1">Landscape</option>
</select>
                    </div>
                </div>
            </div>
            <span class="help-block">Please don't forget to set correct page size and margin for your printer. You can set right and bottom to 0 while left and top margin can be adjusted according to your need.</span>
            <div class="clearfix"></div>
        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="style" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small></div>
        <div class="form-group">
            <span style="font-weight: bold; margin-right: 15px;">Print:</span>
            <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="site_name" type="checkbox" id="site_name" value="1" checked="checked" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="site_name" class="padding05">site name</label>
            <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="product_name" type="checkbox" id="product_name" value="1" checked="checked" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="product_name" class="padding05">Product Name</label>
            <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="price" type="checkbox" id="price" value="1" checked="checked" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="price" class="padding05">Price</label>
            <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="currencies" type="checkbox" id="currencies" value="1" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="currencies" class="padding05">Currencies</label>
            <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="unit" type="checkbox" id="unit" value="1" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="unit" class="padding05">Unit</label>
            <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="category" type="checkbox" id="category" value="1" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="category" class="padding05">Category</label>
            <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="variants" type="checkbox" id="variants" value="1" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="variants" class="padding05">Variants</label>
            <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="product_image" type="checkbox" id="product_image" value="1" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="product_image" class="padding05">Product Image</label>
            <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false" style="position: relative;"><input name="check_promo" type="checkbox" id="check_promo" value="1" checked="checked" style="display: block; position: absolute; top: -20%; left: -20%; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>
            <label for="check_promo" class="padding05">Check promotional price</label>
        </div>

    <div class="form-group">
        <input type="submit" name="print" value="Update" class="btn btn-primary">
        <button type="button" id="reset" class="btn btn-danger">Reset</button>
    </div>
    </form>                    <div class="clearfix"></div>
</div>
<div id="barcode-con">
                    </div>
</div>
</div>
</div>
</div>
<script type="text/javascript">
var ac = false; bcitems = {};
if (localStorage.getItem('bcitems')) {
bcitems = JSON.parse(localStorage.getItem('bcitems'));
}
$(document).ready(function() {
if (localStorage.getItem('bcitems')) {
loadItems();
}
$("#add_item").autocomplete({
source: 'http://localhost/azanholesale/admin/products/get_suggestions',
minLength: 1,
autoFocus: false,
delay: 250,
response: function (event, ui) {
if ($(this).val().length >= 16 && ui.content[0].id == 0) {
    //audio_error.play();
    bootbox.alert('No product found', function () {
        $('#add_item').focus();
    });
    $(this).val('');
}
else if (ui.content.length == 1 && ui.content[0].id != 0) {
    ui.item = ui.content[0];
    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
    $(this).autocomplete('close');
    $(this).removeClass('ui-autocomplete-loading');
}
else if (ui.content.length == 1 && ui.content[0].id == 0) {
    //audio_error.play();
    bootbox.alert('No product found', function () {
        $('#add_item').focus();
    });
    $(this).val('');

}
},
select: function (event, ui) {
event.preventDefault();
if (ui.item.id !== 0) {
    var row = add_product_item(ui.item);
    if (row) {
        $(this).val('');
    }
} else {
    //audio_error.play();
    bootbox.alert('No product found');
}
}
});
check_add_item_val();

$('#style').change(function (e) {
localStorage.setItem('bcstyle', $(this).val());
if ($(this).val() == 50) {
$('.cf-con').slideDown();
} else {
$('.cf-con').slideUp();
}
});
if (style = localStorage.getItem('bcstyle')) {
$('#style').val(style);
$('#style').select2("val", style);
if (style == 50) {
$('.cf-con').slideDown();
} else {
$('.cf-con').slideUp();
}
}

$('#cf_width').change(function (e) {
localStorage.setItem('cf_width', $(this).val());
});
if (cf_width = localStorage.getItem('cf_width')) {
$('#cf_width').val(cf_width);
}

$('#cf_height').change(function (e) {
localStorage.setItem('cf_height', $(this).val());
});
if (cf_height = localStorage.getItem('cf_height')) {
$('#cf_height').val(cf_height);
}

$('#cf_orientation').change(function (e) {
localStorage.setItem('cf_orientation', $(this).val());
});
if (cf_orientation = localStorage.getItem('cf_orientation')) {
$('#cf_orientation').val(cf_orientation);
}

$(document).on('ifChecked', '#site_name', function(event) {
localStorage.setItem('bcsite_name', 1);
});
$(document).on('ifUnchecked', '#site_name', function(event) {
localStorage.setItem('bcsite_name', 0);
});
if (site_name = localStorage.getItem('bcsite_name')) {
if (site_name == 1)
$('#site_name').iCheck('check');
else
$('#site_name').iCheck('uncheck');
}

$(document).on('ifChecked', '#product_name', function(event) {
localStorage.setItem('bcproduct_name', 1);
});
$(document).on('ifUnchecked', '#product_name', function(event) {
localStorage.setItem('bcproduct_name', 0);
});
if (product_name = localStorage.getItem('bcproduct_name')) {
if (product_name == 1)
$('#product_name').iCheck('check');
else
$('#product_name').iCheck('uncheck');
}

$(document).on('ifChecked', '#price', function(event) {
localStorage.setItem('bcprice', 1);
});
$(document).on('ifUnchecked', '#price', function(event) {
localStorage.setItem('bcprice', 0);
$('#currencies').iCheck('uncheck');
});
if (price = localStorage.getItem('bcprice')) {
if (price == 1)
$('#price').iCheck('check');
else
$('#price').iCheck('uncheck');
}

$(document).on('ifChecked', '#currencies', function(event) {
localStorage.setItem('bccurrencies', 1);
});
$(document).on('ifUnchecked', '#currencies', function(event) {
localStorage.setItem('bccurrencies', 0);
});
if (currencies = localStorage.getItem('bccurrencies')) {
if (currencies == 1)
$('#currencies').iCheck('check');
else
$('#currencies').iCheck('uncheck');
}

$(document).on('ifChecked', '#unit', function(event) {
localStorage.setItem('bcunit', 1);
});
$(document).on('ifUnchecked', '#unit', function(event) {
localStorage.setItem('bcunit', 0);
});
if (unit = localStorage.getItem('bcunit')) {
if (unit == 1)
$('#unit').iCheck('check');
else
$('#unit').iCheck('uncheck');
}

$(document).on('ifChecked', '#category', function(event) {
localStorage.setItem('bccategory', 1);
});
$(document).on('ifUnchecked', '#category', function(event) {
localStorage.setItem('bccategory', 0);
});
if (category = localStorage.getItem('bccategory')) {
if (category == 1)
$('#category').iCheck('check');
else
$('#category').iCheck('uncheck');
}
$(document).on('ifChecked', '#check_promo', function(event) {
localStorage.setItem('bccheck_promo', 1);
});
$(document).on('ifUnchecked', '#check_promo', function(event) {
localStorage.setItem('bccheck_promo', 0);
});
if (check_promo = localStorage.getItem('bccheck_promo')) {
if (check_promo == 1)
$('#check_promo').iCheck('check');
else
$('#check_promo').iCheck('uncheck');
}

$(document).on('ifChecked', '#product_image', function(event) {
localStorage.setItem('bcproduct_image', 1);
});
$(document).on('ifUnchecked', '#product_image', function(event) {
localStorage.setItem('bcproduct_image', 0);
});
if (product_image = localStorage.getItem('bcproduct_image')) {
if (product_image == 1)
$('#product_image').iCheck('check');
else
$('#product_image').iCheck('uncheck');
}

$(document).on('ifChecked', '#variants', function(event) {
localStorage.setItem('bcvariants', 1);
});
$(document).on('ifUnchecked', '#variants', function(event) {
localStorage.setItem('bcvariants', 0);
});
if (variants = localStorage.getItem('bcvariants')) {
if (variants == 1)
$('#variants').iCheck('check');
else
$('#variants').iCheck('uncheck');
}

$(document).on('ifChecked', '.checkbox', function(event) {
var item_id = $(this).attr('data-item-id');
var vt_id = $(this).attr('id');
bcitems[item_id]['selected_variants'][vt_id] = 1;
localStorage.setItem('bcitems', JSON.stringify(bcitems));
});
$(document).on('ifUnchecked', '.checkbox', function(event) {
var item_id = $(this).attr('data-item-id');
var vt_id = $(this).attr('id');
bcitems[item_id]['selected_variants'][vt_id] = 0;
localStorage.setItem('bcitems', JSON.stringify(bcitems));
});

$(document).on('click', '.del', function () {
var id = $(this).attr('id');
delete bcitems[id];
localStorage.setItem('bcitems', JSON.stringify(bcitems));
$(this).closest('#row_' + id).remove();
});

$('#reset').click(function (e) {

bootbox.confirm(lang.r_u_sure, function (result) {
if (result) {
    if (localStorage.getItem('bcitems')) {
        localStorage.removeItem('bcitems');
    }
    if (localStorage.getItem('bcstyle')) {
        localStorage.removeItem('bcstyle');
    }
    if (localStorage.getItem('bcsite_name')) {
        localStorage.removeItem('bcsite_name');
    }
    if (localStorage.getItem('bcproduct_name')) {
        localStorage.removeItem('bcproduct_name');
    }
    if (localStorage.getItem('bcprice')) {
        localStorage.removeItem('bcprice');
    }
    if (localStorage.getItem('bccurrencies')) {
        localStorage.removeItem('bccurrencies');
    }
    if (localStorage.getItem('bcunit')) {
        localStorage.removeItem('bcunit');
    }
    if (localStorage.getItem('bccategory')) {
        localStorage.removeItem('bccategory');
    }
    // if (localStorage.getItem('cf_width')) {
    //     localStorage.removeItem('cf_width');
    // }
    // if (localStorage.getItem('cf_height')) {
    //     localStorage.removeItem('cf_height');
    // }
    // if (localStorage.getItem('cf_orientation')) {
    //     localStorage.removeItem('cf_orientation');
    // }

    $('#modal-loading').show();
    window.location.replace("http://localhost/azanholesale/admin/products/print_barcodes");
}
});
});

var old_row_qty;
$(document).on("focus", '.quantity', function () {
old_row_qty = $(this).val();
}).on("change", '.quantity', function () {
var row = $(this).closest('tr');
if (!is_numeric($(this).val())) {
$(this).val(old_row_qty);
bootbox.alert(lang.unexpected_value);
return;
}
var new_qty = parseFloat($(this).val()),
item_id = row.attr('data-item-id');
bcitems[item_id].qty = new_qty;
localStorage.setItem('bcitems', JSON.stringify(bcitems));
});

});

function add_product_item(item) {
ac = true;
if (item == null) {
return false;
}
item_id = item.id;
if (bcitems[item_id]) {
bcitems[item_id].qty = parseFloat(bcitems[item_id].qty) + 1;
} else {
bcitems[item_id] = item;
bcitems[item_id]['selected_variants'] = {};
$.each(item.variants, function () {
bcitems[item_id]['selected_variants'][this.id] = 1;
});
}

localStorage.setItem('bcitems', JSON.stringify(bcitems));
loadItems();
return true;

}

function loadItems () {

if (localStorage.getItem('bcitems')) {
$("#bcTable tbody").empty();
bcitems = JSON.parse(localStorage.getItem('bcitems'));

$.each(bcitems, function () {

var item = this;
var row_no = item.id;
var vd = '';
var newTr = $('<tr id="row_' + row_no + '" class="row_' + item.id + '" data-item-id="' + item.id + '"></tr>');
tr_html = '<td><input name="product[]" type="hidden" value="' + item.id + '"><span id="name_' + row_no + '">' + item.name + ' (' + item.code + ')</span></td>';
tr_html += '<td><input class="form-control quantity text-center" name="quantity[]" type="text" value="' + formatDecimal(item.qty) + '" data-id="' + row_no + '" data-item="' + item.id + '" id="quantity_' + row_no + '" onClick="this.select();"></td>';
if(item.variants) {
    $.each(item.variants, function () {
        vd += '<input name="vt_'+ item.id +'_'+ this.id +'" type="checkbox" class="checkbox" id="'+this.id+'" data-item-id="'+item.id+'" value="'+this.id+'" '+( item.selected_variants[this.id] == 1 ? 'checked="checked"' : '')+' style="display:inline-block;" /><label for="'+this.id+'" class="padding05">'+this.name+'</label>';
    });
}
tr_html += '<td>'+vd+'</td>';
tr_html += '<td class="text-center"><i class="fa fa-times tip del" id="' + row_no + '" title="Remove" style="cursor:pointer;"></i></td>';
newTr.html(tr_html);
newTr.appendTo("#bcTable");
});
$('input[type="checkbox"],[type="radio"]').not('.skip').iCheck({
checkboxClass: 'icheckbox_square-blue',
radioClass: 'iradio_square-blue',
increaseArea: '20%'
});
return true;
}
}

</script>
<div class="clearfix"></div>
</div></div>
@endsection