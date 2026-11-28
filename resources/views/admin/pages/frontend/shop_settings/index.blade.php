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
          <h2 class="blue"><i class="fa-fw fa fa-cog"></i>Shop Settings</h2>
       </div>
       <div class="box-content">
          <div class="row">
             <div class="col-lg-12">
                <p class="introtext">Please update the information below. The field labels marked with * are required input fields.</p>
                <form action="http://localhost/azanwholesale/admin/shop_settings" data-toggle="validator" role="form" enctype="multipart/form-data" method="post" accept-charset="utf-8" novalidate="novalidate" class="bv-form">
                   <button type="submit" class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"></button>
                   <input type="hidden" name="token" value="a866e43bdcf7bce73e99527f3dd95459">
                   <div class="row">
                      <div class="col-md-6">
                         <div class="form-group">
                            <label for="shop_name">Shop Name *</label>                            <input type="text" name="shop_name" value="Azan WholeSale" class="form-control tip" id="shop_name" required="required" data-original-title="" title="" data-bv-field="shop_name">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="shop_name" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="description">Description *</label>                            <input type="text" name="description" value="Demo Ecommerce Shop that would help you to sell your products from your site." class="form-control tip" id="description" required="required" data-original-title="" title="" data-bv-field="description">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="description" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="products_description">Products page description *</label>                            <input type="text" name="products_description" value="Lightweight and long lasting, a lip color that has all the bold style of it&amp;amp;amp;amp;amp;amp;#039;s creator." class="form-control tip" id="products_description" required="required" data-original-title="" title="" data-bv-field="products_description">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="products_description" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                      </div>
                      <div class="col-md-6">
                         <div class="form-group">
                            <label for="shipping">Shipping</label>                            <input type="text" name="shipping" value="0" class="form-control tip" id="shipping" data-original-title="" title="">
                         </div>
                         <div class="form-group">
                            <label for="warehouse">Warehouse *</label>                                                        
                            <div class="select2-container form-control tip" id="s2id_warehouse" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-1">Azan Wholesale (1)</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen1" class="select2-offscreen">Warehouse</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen1_search" class="select2-offscreen">Warehouse</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-1" id="s2id_autogen1_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-1">   </ul>
                               </div>
                            </div>
                            <select name="warehouse" class="form-control tip" id="warehouse" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Warehouse" data-bv-field="warehouse">
                               <option value="">Select Warehouse</option>
                               <option value="6" selected="selected">Azan Wholesale (1)</option>
                               <option value="7">Eurasia Supplies (2)</option>
                               <option value="8">Shop Eurasia Supplies (3)</option>
                               <option value="9">Eurasia SKS Shop (4)</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="warehouse" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="biller">Biller *</label>                                                        
                            <div class="select2-container form-control tip" id="s2id_biller" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-2">Rasel Mahmud- Azan</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen2" class="select2-offscreen">Biller</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen2_search" class="select2-offscreen">Biller</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-2" id="s2id_autogen2_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-2">   </ul>
                               </div>
                            </div>
                            <select name="biller" class="form-control tip" id="biller" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Biller" data-bv-field="biller">
                               <option value="">Select Biller</option>
                               <option value="24" selected="selected">Rasel Mahmud- Azan</option>
                               <option value="142">Rasel Mahmud- ES</option>
                               <option value="143">Nazmul Hasan- Azan</option>
                               <option value="144">Bristy - ES</option>
                               <option value="145">Nazmul Hasan- ES</option>
                               <option value="146">Jehad - ES</option>
                               <option value="149">Bristy- Azan</option>
                               <option value="333">Eshrafil ES</option>
                               <option value="577">Rubina- ES</option>
                               <option value="592">Kanta - ES</option>
                               <option value="739">Euraisa Supplies</option>
                               <option value="742">Zakir- ES</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="biller" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                      </div>
                      <div class="col-md-6">
                         <div class="form-group">
                            <label for="phone">Phone *</label>                            <input type="text" name="phone" value="+88 01778897676" class="form-control tip" id="phone" required="required" data-original-title="" title="" data-bv-field="phone">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="phone" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="email">Email *</label>                            <input type="text" name="email" value="ms.azanenterprise@gmail.com " class="form-control tip" id="email" required="required" data-original-title="" title="" data-bv-field="email">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="email" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="products_page">Products page (grid style) *</label>                                                        
                            <div class="select2-container form-control tip" id="s2id_products_page" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-3">Leave gap below</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen3" class="select2-offscreen">Products page (grid style)</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen3_search" class="select2-offscreen">Products page (grid style)</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-3" id="s2id_autogen3_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-3">   </ul>
                               </div>
                            </div>
                            <select name="products_page" class="form-control tip" id="products_page" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Products page (grid style)" data-bv-field="products_page">
                               <option value="0" selected="selected">Leave gap below</option>
                               <option value="1">Re-arrange products</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="products_page" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="about_link">About Page *</label>                            
                            <div style="border:1px solid #990000;padding-left:20px;margin:0 0 10px 0;">
                               <h4>A PHP Error was encountered</h4>
                               <p>Severity: Warning</p>
                               <p>Message:  Invalid argument supplied for foreach()</p>
                               <p>Filename: shop/index.php</p>
                               <p>Line Number: 86</p>
                               <p>Backtrace:</p>
                               <p style="margin-left:10px">
                                  File: E:\laragon\www\azanwholesale\themes\default\admin\views\shop\index.php<br>
                                  Line: 86<br>
                                  Function: _error_handler			
                               </p>
                               <p style="margin-left:10px">
                                  File: E:\laragon\www\azanwholesale\app\core\MY_Loader.php<br>
                                  Line: 132<br>
                                  Function: _ci_load			
                               </p>
                               <p style="margin-left:10px">
                                  File: E:\laragon\www\azanwholesale\app\core\MY_Controller.php<br>
                                  Line: 125<br>
                                  Function: view			
                               </p>
                               <p style="margin-left:10px">
                                  File: E:\laragon\www\azanwholesale\app\controllers\admin\Shop_settings.php<br>
                                  Line: 185<br>
                                  Function: page_construct			
                               </p>
                               <p style="margin-left:10px">
                                  File: E:\laragon\www\azanwholesale\index.php<br>
                                  Line: 273<br>
                                  Function: require_once			
                               </p>
                            </div>
                            <div class="select2-container form-control tip" id="s2id_about_link" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-4">Select Page</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen4" class="select2-offscreen">About Page</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-4" id="s2id_autogen4">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen4_search" class="select2-offscreen">About Page</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-4" id="s2id_autogen4_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-4">   </ul>
                               </div>
                            </div>
                            <select name="about_link" class="form-control tip" id="about_link" required="required" tabindex="-1" title="" style="display: none;" data-original-title="About Page" data-bv-field="about_link">
                               <option value="" selected="selected">Select Page</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="about_link" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="terms_link">Terms Page *</label>                            
                            <div class="select2-container form-control tip" id="s2id_terms_link" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-5">Select Page</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen5" class="select2-offscreen">Terms Page</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-5" id="s2id_autogen5">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen5_search" class="select2-offscreen">Terms Page</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-5" id="s2id_autogen5_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-5">   </ul>
                               </div>
                            </div>
                            <select name="terms_link" class="form-control tip" id="terms_link" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Terms Page" data-bv-field="terms_link">
                               <option value="" selected="selected">Select Page</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="terms_link" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="privacy_link">Privacy Policy Page *</label>                            
                            <div class="select2-container form-control tip" id="s2id_privacy_link" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-6">Select Page</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen6" class="select2-offscreen">Privacy Policy Page</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-6" id="s2id_autogen6">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen6_search" class="select2-offscreen">Privacy Policy Page</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-6" id="s2id_autogen6_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-6">   </ul>
                               </div>
                            </div>
                            <select name="privacy_link" class="form-control tip" id="privacy_link" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Privacy Policy Page" data-bv-field="privacy_link">
                               <option value="" selected="selected">Select Page</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="privacy_link" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="contact_link">Contact Page *</label>                            
                            <div class="select2-container form-control tip" id="s2id_contact_link" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-7">Select Page</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen7" class="select2-offscreen">Contact Page</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-7" id="s2id_autogen7">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen7_search" class="select2-offscreen">Contact Page</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-7" id="s2id_autogen7_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-7">   </ul>
                               </div>
                            </div>
                            <select name="contact_link" class="form-control tip" id="contact_link" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Contact Page" data-bv-field="contact_link">
                               <option value="" selected="selected">Select Page</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="contact_link" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="payment_text">Payment Text *</label>                            <input type="text" name="payment_text" value="We accept PayPal or you can pay with your credit/debit cards." class="form-control tip" id="payment_text" required="required" data-original-title="" title="" data-bv-field="payment_text">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="payment_text" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="private">Private shop (for members only) *</label>                                                        
                            <div class="select2-container form-control tip" id="s2id_private" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-8">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen8" class="select2-offscreen">Private shop (for members only)</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-8" id="s2id_autogen8">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen8_search" class="select2-offscreen">Private shop (for members only)</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-8" id="s2id_autogen8_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-8">   </ul>
                               </div>
                            </div>
                            <select name="private" class="form-control tip" id="private" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Private shop (for members only)" data-bv-field="private">
                               <option value="0" selected="selected">No</option>
                               <option value="1">Yes</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="private" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                      </div>
                      <div class="col-md-6">
                         <div class="form-group">
                            <label for="follow_text">Follow Text *</label>                            <input type="text" name="follow_text" value="Please click the link below to follow us on social media." class="form-control tip" id="follow_text" required="required" data-original-title="" title="" data-bv-field="follow_text">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="follow_text" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="facebook">Facebook *</label>                            <input type="text" name="facebook" value="https://www.facebook.com/AzanWholesale" class="form-control tip" id="facebook" required="required" data-original-title="" title="" data-bv-field="facebook">
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="facebook" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="twitter">Twitter</label>                            <input type="text" name="twitter" value="#" class="form-control tip" id="twitter" data-original-title="" title="">
                         </div>
                         <div class="form-group">
                            <label for="google_plus">Google Plus</label>                            <input type="text" name="google_plus" value="" class="form-control tip" id="google_plus" data-original-title="" title="">
                         </div>
                         <div class="form-group">
                            <label for="instagram">Instgram</label>                            <input type="text" name="instagram" value="" class="form-control tip" id="instagram" data-original-title="" title="">
                         </div>
                         <div class="form-group">
                            <label for="cookie_message">Cookie Message</label>                            <input type="text" name="cookie_message" value="We use cookies to improve your experience on our website. By browsing this website, you agree to our use of cookies." class="form-control tip" id="cookie_message" data-original-title="" title="">
                         </div>
                         <div class="form-group">
                            <label for="cookie_link">Cookie Page</label>                            
                            <div class="select2-container form-control tip" id="s2id_cookie_link" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-9">Select Page</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen9" class="select2-offscreen">Cookie Page</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-9" id="s2id_autogen9">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen9_search" class="select2-offscreen">Cookie Page</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-9" id="s2id_autogen9_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-9">   </ul>
                               </div>
                            </div>
                            <select name="cookie_link" class="form-control tip" id="cookie_link" tabindex="-1" title="" style="display: none;" data-original-title="Cookie Page">
                               <option value="" selected="selected">Select Page</option>
                            </select>
                         </div>
                         <div class="form-group">
                            <label for="hide0">Hide Brands/Categories with 0 product *</label>                                                        
                            <div class="select2-container form-control tip" id="s2id_hide0" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-10">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen10" class="select2-offscreen">Hide Brands/Categories with 0 product</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-10" id="s2id_autogen10">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen10_search" class="select2-offscreen">Hide Brands/Categories with 0 product</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-10" id="s2id_autogen10_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-10">   </ul>
                               </div>
                            </div>
                            <select name="hide0" class="form-control tip" id="hide0" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Hide Brands/Categories with 0 product" data-bv-field="hide0">
                               <option value="0" selected="selected">No</option>
                               <option value="1">Yes</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="hide0" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                         <div class="form-group">
                            <label for="hide_price">Disable cart &amp; price *</label>                                                        
                            <div class="select2-container form-control tip" id="s2id_hide_price" data-original-title="" title="">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-11">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen11" class="select2-offscreen">Disable cart &amp; price</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-11" id="s2id_autogen11">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen11_search" class="select2-offscreen">Disable cart &amp; price</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-11" id="s2id_autogen11_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-11">   </ul>
                               </div>
                            </div>
                            <select name="hide_price" class="form-control tip" id="hide_price" required="required" tabindex="-1" title="" style="display: none;" data-original-title="Disable cart &amp; price" data-bv-field="hide_price">
                               <option value="0" selected="selected">No</option>
                               <option value="1">Yes</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="hide_price" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                      </div>
                      <div class="col-md-6">
                         <div class="form-group">
                            <label for="stripe">Stripe *</label>                            
                            <div class="select2-container form-control" id="s2id_stripe">
                               <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-12">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen12" class="select2-offscreen">Stripe</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-12" id="s2id_autogen12">
                               <div class="select2-drop select2-display-none select2-with-searchbox">
                                  <div class="select2-search">       <label for="s2id_autogen12_search" class="select2-offscreen">Stripe</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-12" id="s2id_autogen12_search" placeholder="">   </div>
                                  <ul class="select2-results" role="listbox" id="select2-results-12">   </ul>
                               </div>
                            </div>
                            <select name="stripe" class="form-control" id="stripe" required="required" tabindex="-1" title="Stripe" data-bv-field="stripe" style="display: none;">
                               <option value="0" selected="selected">No</option>
                               <option value="1">Yes</option>
                            </select>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="stripe" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                         </div>
                      </div>
                      <div class="col-md-6">
                         <div class="form-group">
                            <label for="logo">Logo</label>                            
                            <span class="file-input file-input-new">
                               <div class="input-group ">
                                  <div tabindex="-1" class="form-control file-caption  kv-fileinput-caption">
                                     <div class="file-caption-name"></div>
                                  </div>
                                  <div class="input-group-btn">
                                     <button type="button" class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"><i class="fa fa-ban-circle"></i> Remove</button>
                                     <div class="btn btn-primary btn-file"> <i class="fa fa-folder-open"></i> &nbsp;Browse ... <input id="logo" type="file" data-browse-label="Browse ..." name="logo" data-show-upload="false" data-show-preview="false" class="form-control file"></div>
                                  </div>
                               </div>
                            </span>
                         </div>
                      </div>
                      <div class="col-md-12">
                         <div class="form-group">
                            <label for="bank_details">Bank Details</label> (if you want to accept direct bank-in/transfer payments)                            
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
                               <div class="redactor_form-control redactor_tip redactor_editor" contenteditable="true" dir="ltr" style="min-height: 100px;">
                                  <p>​</p>
                               </div>
                               <textarea name="bank_details" cols="40" rows="10" class="form-control tip" id="bank_details" dir="ltr" data-original-title="" title="" style="display: none;"></textarea>
                            </div>
                         </div>
                      </div>
                      <div class="col-md-12">
                         <a href="http://localhost/azanwholesale/admin/shop_settings/slugify" class="btn btn-default pull-right">Auto Generate &amp; Update Product Slugs</a>
                         <input type="submit" name="update" value="Update" class="btn btn-primary">
                      </div>
                   </div>
                </form>
                <div class="row" style="margin-top: 15px;">
                   <div class="col-md-12">
                      <div class="form-inline well well-sm">
                         <div class="form-group col-sm-12">
                            <div class="row">
                               <label for="sitemap" class="col-sm-2 control-label" style="margin-top:8px;">Sitemap</label>
                               <div class="col-sm-10">
                                  <div class="input-group col-sm-12">
                                     <input type="text" class="form-control" value="http://localhost/azanwholesale/sitemap.xml" readonly="">
                                     <a href="http://localhost/azanwholesale/sitemap.xml" target="_blank" class="input-group-addon btn btn-primary" id="basic-addon2">Visit</a>
                                     <a href="http://localhost/azanwholesale/admin/shop_settings/sitemap" target="_blank" class="input-group-addon btn btn-warning" id="basic-addon2">Update</a>
                                  </div>
                               </div>
                            </div>
                         </div>
                         <div class="clearfix"></div>
                      </div>
                   </div>
                   <div class="clearfix"></div>
                   <div class="col-md-12">
                      <div class="well well-sm" style="margin-bottom:0;">
                         <p>If you want to use social auth, your callback url should be as below</p>
                         <p class="text-info">
                            <code>http://localhost/azanwholesale/social_auth/endpoint?hauth_done=XXXXXX</code><br>
                            <code>http://localhost/azanwholesale/index.php/social_auth/endpoint?hauth_done=XXXXXX</code>
                         </p>
                         <p>Please replace XXXXXX with provider i.e, Google, Facebook, Twitter etc</p>
                         <p><strong>You can enable/disable providers in the following config file</strong></p>
                         <p><code>app/config/hybridauthlib.php</code></p>
                         <p>More info at: <a href="http://hybridauth.github.io/hybridauth/userguide.html" target="_blank">http://hybridauth.github.io/hybridauth/userguide.html</a></p>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>
    <div class="clearfix"></div>
 </div>
</div>
@endsection