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
   <div class="col-lg-12">

      <div class="alerts-con"></div>
      <div class="box">
         <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-cog"></i>System Settings</h2>
            <div class="box-icon">

            </div>
         </div>
         <div class="box-content">
            <div class="row">
               <div class="col-lg-12">
                  <p class="introtext">Please update the information below. The field labels marked with * are required
                     input fields.</p>
                  <ul class="nav nav-tabs" role="tablist">
                     @foreach($system_settings as $index => $setting)
                        <li role="presentation" class="{{ $index == 0 ? 'active' : '' }}">
                           <a href="#tab_{{ $setting->web_id }}" role="tab" data-toggle="tab">{{ $setting->site_name }}</a>
                        </li>
                     @endforeach
                  </ul>
                  <div class="tab-content" style="margin-top:15px;">
                     @foreach($system_settings as $index => $setting)
                        <div role="tabpanel" class="tab-pane {{ $index == 0 ? 'active' : '' }}"
                           id="tab_{{ $setting->web_id }}">
                           <form action="{{route('admin.system_settings.update', $setting->web_id)}}" role="form"
                              autocomplete="off" enctype="multipart/form-data" method="POST">
                              @csrf
                              @method('PATCH')
                              <button type="submit" class="bv-hidden-submit"
                                 style="display: none; width: 0px; height: 0px;"></button>
                              <input type="hidden" name="token" value="">
                              @include('admin.alert_message')
                              <div class="row">
                                 <div class="col-lg-12">
                                    <fieldset class="scheduler-border">
                                       <legend class="scheduler-border">{{ $setting->site_name }} - Site Configuration
                                       </legend>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="site_name">Site Name *</label>
                                             <input type="text" name="site_name" value="{{$setting->site_name}}"
                                                class="form-control tip" id="site_name" required="required"
                                                data-original-title="" title="" data-bv-field="site_name">
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="site_name"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="language">Language *</label>
                                             <div class="select2-container form-control tip" id="s2id_language"
                                                style="width:100%;" data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-1">English</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen1" class="select2-offscreen">Language</label><input
                                                   class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                   role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen1_search"
                                                         class="select2-offscreen">Language</label> <input type="text"
                                                         autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-1" id="s2id_autogen1_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-1"> </ul>
                                                </div>
                                             </div>
                                             <select name="language" class="form-control tip" id="language"
                                                required="required" style="width: 100%; display: none;" tabindex="-1" title=""
                                                data-original-title="Language" data-bv-field="language">
                                                <option value="arabic">Arabic</option>
                                                <option value="english" selected="selected">English</option>
                                                <option value="french">French</option>
                                                <option value="german">German</option>
                                                <option value="indonesian">Indonesian</option>
                                                <option value="portuguese-brazilian">Portuguese (Brazil)</option>
                                                <option value="simplified-chinese">Simplified Chinese</option>
                                                <option value="spanish">Spanish</option>
                                                <option value="thai">Thai</option>
                                                <option value="traditional-chinese">Traditional Chinese</option>
                                                <option value="turkish">Turkish</option>
                                                <option value="vietnamese">Vietnamese</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="language"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="currency">Default Currency *</label>
                                             <div class="controls">
                                                <div class="select2-container form-control tip" id="s2id_currency"
                                                   style="width:100%;">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1">
                                                      <span class="select2-chosen" id="select2-chosen-2">BDT </span>
                                                      <abbr class="select2-search-choice-close"></abbr>
                                                      <span class="select2-arrow" role="presentation">
                                                         <b role="presentation"></b>
                                                      </span>
                                                   </a>
                                                   <label for="s2id_autogen2" class="select2-offscreen">Default
                                                      Currency</label>
                                                   <input class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-2"
                                                      id="s2id_autogen2">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search">
                                                         <label for="s2id_autogen2_search" class="select2-offscreen">Default
                                                            Currency</label> <input type="text" autocomplete="off"
                                                            autocorrect="off" autocapitalize="off" spellcheck="false"
                                                            class="select2-input" role="combobox" aria-expanded="true"
                                                            aria-autocomplete="list" aria-owns="select2-results-2"
                                                            id="s2id_autogen2_search" placeholder="">
                                                      </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-2"> </ul>
                                                   </div>
                                                </div>
                                                <select name="currency" class="form-control tip" id="currency"
                                                   required="required" style="width: 100%; display: none;" tabindex="-1"
                                                   title="" data-original-title="Default Currency" data-bv-field="currency">
                                                   <option value="BDT" selected="selected">BDT </option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="currency"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="accounting_method">Accounting Method *</label>
                                             <div class="select2-container form-control tip" id="s2id_accounting_method"
                                                style="width:100%;" data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-3">FIFO (First In First
                                                      Out)</span><abbr class="select2-search-choice-close"></abbr> <span
                                                      class="select2-arrow" role="presentation"><b
                                                         role="presentation"></b></span></a><label for="s2id_autogen3"
                                                   class="select2-offscreen">Accounting Method</label><input
                                                   class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                   role="button" aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen3_search"
                                                         class="select2-offscreen">Accounting Method</label> <input
                                                         type="text" autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-3" id="s2id_autogen3_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-3"> </ul>
                                                </div>
                                             </div>
                                             <select name="accounting_method" class="form-control tip" id="accounting_method"
                                                required="required" style="width: 100%; display: none;" tabindex="-1" title=""
                                                data-original-title="Accounting Method" data-bv-field="accounting_method">
                                                <option value="0" selected="selected">FIFO (First In First Out)</option>
                                                <option value="1">LIFO (Last In First Out)</option>
                                                <option value="2">AVCO (Average Cost Method)</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty"
                                                data-bv-for="accounting_method" data-bv-result="NOT_VALIDATED"
                                                style="display: none;">Please enter/select a value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="email">Default Email *</label>
                                             <input type="text" name="email" value="{{$setting->email}}"
                                                class="form-control tip" required="required" id="email" data-original-title=""
                                                title="" data-bv-field="email">
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="email"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="customer_group">Default Customer Group
                                                *</label>
                                             <div class="select2-container form-control tip" id="s2id_customer_group"
                                                style="width:100%;" data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-4">General</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen4" class="select2-offscreen">Default Customer
                                                   Group</label><input class="select2-focusser select2-offscreen" type="text"
                                                   aria-haspopup="true" role="button" aria-labelledby="select2-chosen-4"
                                                   id="s2id_autogen4">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen4_search"
                                                         class="select2-offscreen">Default Customer Group</label> <input
                                                         type="text" autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-4" id="s2id_autogen4_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-4"> </ul>
                                                </div>
                                             </div>
                                             <select name="customer_group" class="form-control tip" id="customer_group"
                                                style="width: 100%; display: none;" required="required" tabindex="-1" title=""
                                                data-original-title="Default Customer Group" data-bv-field="customer_group">
                                                <option value="1" selected="selected">General</option>
                                                <option value="2">Reseller</option>
                                                <option value="3">Distributor</option>
                                                <option value="4">New Customer (+10)</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty"
                                                data-bv-for="customer_group" data-bv-result="NOT_VALIDATED"
                                                style="display: none;">Please enter/select a value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="price_group">Default Price Group *</label>
                                             <div class="select2-container form-control tip" id="s2id_price_group"
                                                style="width:100%;" data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-5">Default</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen5" class="select2-offscreen">Default Price
                                                   Group</label><input class="select2-focusser select2-offscreen" type="text"
                                                   aria-haspopup="true" role="button" aria-labelledby="select2-chosen-5"
                                                   id="s2id_autogen5">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen5_search"
                                                         class="select2-offscreen">Default Price Group</label> <input
                                                         type="text" autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-5" id="s2id_autogen5_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-5"> </ul>
                                                </div>
                                             </div>
                                             <select name="price_group" class="form-control tip" id="price_group"
                                                style="width: 100%; display: none;" required="required" tabindex="-1" title=""
                                                data-original-title="Default Price Group" data-bv-field="price_group">
                                                <option value="1" selected="selected">Default</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="price_group"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="mmode">Maintenance Mode *</label>
                                             <div class="controls">
                                                <div class="select2-container tip form-control" id="s2id_mmode"
                                                   style="width:100%;" data-original-title="" title="">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                         class="select2-chosen" id="select2-chosen-6">No</span><abbr
                                                         class="select2-search-choice-close"></abbr> <span
                                                         class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen6"
                                                      class="select2-offscreen">Maintenance Mode</label><input
                                                      class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-6"
                                                      id="s2id_autogen6">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search"> <label for="s2id_autogen6_search"
                                                            class="select2-offscreen">Maintenance Mode</label> <input
                                                            type="text" autocomplete="off" autocorrect="off"
                                                            autocapitalize="off" spellcheck="false" class="select2-input"
                                                            role="combobox" aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-6" id="s2id_autogen6_search"
                                                            placeholder=""> </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-6"> </ul>
                                                   </div>
                                                </div>
                                                <select name="mmode" class="tip form-control" required="required" id="mmode"
                                                   style="width: 100%; display: none;" tabindex="-1" title=""
                                                   data-original-title="Maintenance Mode" data-bv-field="mmode">
                                                   <option value="0" selected="selected">No</option>
                                                   <option value="1">Yes</option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="mmode"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="theme">Theme *</label>
                                             <div class="controls">
                                                <div class="select2-container form-control tip" id="s2id_theme"
                                                   style="width:100%;" data-original-title="" title="">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                         class="select2-chosen" id="select2-chosen-7">Default</span><abbr
                                                         class="select2-search-choice-close"></abbr> <span
                                                         class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen7"
                                                      class="select2-offscreen">Theme</label><input
                                                      class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-7"
                                                      id="s2id_autogen7">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search"> <label for="s2id_autogen7_search"
                                                            class="select2-offscreen">Theme</label> <input type="text"
                                                            autocomplete="off" autocorrect="off" autocapitalize="off"
                                                            spellcheck="false" class="select2-input" role="combobox"
                                                            aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-7" id="s2id_autogen7_search"
                                                            placeholder=""> </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-7"> </ul>
                                                   </div>
                                                </div>
                                                <select name="theme" id="theme" class="form-control tip" required="required"
                                                   style="width: 100%; display: none;" tabindex="-1" title=""
                                                   data-original-title="Theme" data-bv-field="theme">
                                                   <option value="default" selected="selected">Default</option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="theme"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="rtl">RTL Support *</label>
                                             <div class="controls">
                                                <div class="select2-container form-control tip" id="s2id_rtl"
                                                   style="width:100%;" data-original-title="" title="">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                         class="select2-chosen" id="select2-chosen-8">Disable</span><abbr
                                                         class="select2-search-choice-close"></abbr> <span
                                                         class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen8"
                                                      class="select2-offscreen">RTL Support</label><input
                                                      class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-8"
                                                      id="s2id_autogen8">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search"> <label for="s2id_autogen8_search"
                                                            class="select2-offscreen">RTL Support</label> <input type="text"
                                                            autocomplete="off" autocorrect="off" autocapitalize="off"
                                                            spellcheck="false" class="select2-input" role="combobox"
                                                            aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-8" id="s2id_autogen8_search"
                                                            placeholder=""> </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-8"> </ul>
                                                   </div>
                                                </div>
                                                <select name="rtl" id="rtl" class="form-control tip" required="required"
                                                   style="width: 100%; display: none;" tabindex="-1" title=""
                                                   data-original-title="RTL Support" data-bv-field="rtl">
                                                   <option value="0" selected="selected">Disable</option>
                                                   <option value="1">Enable</option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="rtl"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="captcha">Login Captcha *</label>
                                             <div class="controls">
                                                <div class="select2-container form-control tip" id="s2id_captcha"
                                                   style="width:100%;" data-original-title="" title="">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                         class="select2-chosen" id="select2-chosen-9">Disable</span><abbr
                                                         class="select2-search-choice-close"></abbr> <span
                                                         class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen9"
                                                      class="select2-offscreen">Login Captcha</label><input
                                                      class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-9"
                                                      id="s2id_autogen9">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search"> <label for="s2id_autogen9_search"
                                                            class="select2-offscreen">Login Captcha</label> <input type="text"
                                                            autocomplete="off" autocorrect="off" autocapitalize="off"
                                                            spellcheck="false" class="select2-input" role="combobox"
                                                            aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-9" id="s2id_autogen9_search"
                                                            placeholder=""> </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-9"> </ul>
                                                   </div>
                                                </div>
                                                <select name="captcha" id="captcha" class="form-control tip"
                                                   required="required" style="width: 100%; display: none;" tabindex="-1"
                                                   title="" data-original-title="Login Captcha" data-bv-field="captcha">
                                                   <option value="0" selected="selected">Disable</option>
                                                   <option value="1">Enable</option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="captcha"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="disable_editing">Number of days to disable
                                                editing *</label>
                                             <input type="text" name="disable_editing" value="90" class="form-control tip"
                                                id="disable_editing" required="required" data-original-title="" title=""
                                                data-bv-field="disable_editing">
                                             <small class="help-block" data-bv-validator="notEmpty"
                                                data-bv-for="disable_editing" data-bv-result="NOT_VALIDATED"
                                                style="display: none;">Please enter/select a value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="rows_per_page">Rows per page *</label>
                                             <div class="select2-container form-control tip" id="s2id_rows_per_page"
                                                style="width:100%;" data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-10">25</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen10" class="select2-offscreen">Rows per page</label><input
                                                   class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                   role="button" aria-labelledby="select2-chosen-10" id="s2id_autogen10">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen10_search"
                                                         class="select2-offscreen">Rows per page</label> <input type="text"
                                                         autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-10" id="s2id_autogen10_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-10"> </ul>
                                                </div>
                                             </div>
                                             <select name="rows_per_page" id="rows_per_page" class="form-control tip"
                                                style="width: 100%; display: none;" required="required" tabindex="-1" title=""
                                                data-original-title="Rows per page" data-bv-field="rows_per_page">
                                                <option value="10">10</option>
                                                <option value="25" selected="selected">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="-1">All (Not Recommended)</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty"
                                                data-bv-for="rows_per_page" data-bv-result="NOT_VALIDATED"
                                                style="display: none;">Please enter/select a value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="dateformat">Date Format *</label>
                                             <div class="controls">
                                                <div class="select2-container form-control tip" id="s2id_dateformat"
                                                   style="width:100%;" data-original-title="" title="">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                         class="select2-chosen" id="select2-chosen-11">dd/mm/yyyy</span><abbr
                                                         class="select2-search-choice-close"></abbr> <span
                                                         class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen11"
                                                      class="select2-offscreen">Date Format</label><input
                                                      class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-11"
                                                      id="s2id_autogen11">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search"> <label for="s2id_autogen11_search"
                                                            class="select2-offscreen">Date Format</label> <input type="text"
                                                            autocomplete="off" autocorrect="off" autocapitalize="off"
                                                            spellcheck="false" class="select2-input" role="combobox"
                                                            aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-11" id="s2id_autogen11_search"
                                                            placeholder=""> </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-11">
                                                      </ul>
                                                   </div>
                                                </div>
                                                <select name="dateformat" id="dateformat" class="form-control tip"
                                                   style="width: 100%; display: none;" required="required" tabindex="-1"
                                                   title="" data-original-title="Date Format" data-bv-field="dateformat">
                                                   <option value="1">mm-dd-yyyy</option>
                                                   <option value="2">mm/dd/yyyy</option>
                                                   <option value="3">mm.dd.yyyy</option>
                                                   <option value="4">dd-mm-yyyy</option>
                                                   <option value="5" selected="selected">dd/mm/yyyy</option>
                                                   <option value="6">dd.mm.yyyy</option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="dateformat"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="timezone">Timezone *</label>
                                             <div class="select2-container form-control tip ui-autocomplete-input"
                                                id="s2id_timezone" data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-12">Asia/Dhaka</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen12" class="select2-offscreen">Timezone</label><input
                                                   class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                   role="button" aria-labelledby="select2-chosen-12" id="s2id_autogen12">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen12_search"
                                                         class="select2-offscreen">Timezone</label> <input type="text"
                                                         autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-12" id="s2id_autogen12_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-12"> </ul>
                                                </div>
                                             </div>
                                             <select name="timezone" class="form-control tip ui-autocomplete-input"
                                                id="timezone" required="required" autocomplete="off" tabindex="-1" title=""
                                                style="display: none;" data-original-title="Timezone"
                                                data-bv-field="timezone">
                                                <option value="Africa/Abidjan">Africa/Abidjan</option>
                                                <option value="Africa/Accra">Africa/Accra</option>
                                                <option value="Africa/Addis_Ababa">Africa/Addis_Ababa</option>


                                                <option value="Pacific/Wake">Pacific/Wake</option>
                                                <option value="Pacific/Wallis">Pacific/Wallis</option>
                                                <option value="UTC">UTC</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="timezone"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="reg_ver">Registration Verification</label>
                                             <div class="controls"> <select name="reg_ver" class="tip form-control"
                                                   required="required" id="reg_ver" style="width:100%;">
                                                   <option value="0" selected="selected">No</option>
                                                   <option value="1">Yes</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="allow_reg">Allow Registration</label>
                                             <div class="controls"> <select name="allow_reg" class="tip form-control"
                                                   required="required" id="allow_reg" style="width:100%;">
                                                   <option value="0" selected="selected">No</option>
                                                   <option value="1">Yes</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="reg_notification">Registration Notification</label>
                                             <div class="controls"> <select name="reg_notification" class="tip form-control"
                                                   required="required" id="reg_notification" style="width:100%;">
                                                   <option value="0" selected="selected">No</option>
                                                   <option value="1">Yes</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="restrict_calendar">Calender *</label>
                                             <div class="controls">
                                                <div class="select2-container form-control tip" id="s2id_restrict_calendar"
                                                   style="width:100%;" data-original-title="" title="">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                         class="select2-chosen" id="select2-chosen-13">Shared</span><abbr
                                                         class="select2-search-choice-close"></abbr> <span
                                                         class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen13"
                                                      class="select2-offscreen">Calender</label><input
                                                      class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-13"
                                                      id="s2id_autogen13">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search"> <label for="s2id_autogen13_search"
                                                            class="select2-offscreen">Calender</label> <input type="text"
                                                            autocomplete="off" autocorrect="off" autocapitalize="off"
                                                            spellcheck="false" class="select2-input" role="combobox"
                                                            aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-13" id="s2id_autogen13_search"
                                                            placeholder=""> </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-13">
                                                      </ul>
                                                   </div>
                                                </div>
                                                <select name="restrict_calendar" class="form-control tip" required="required"
                                                   id="restrict_calendar" style="width: 100%; display: none;" tabindex="-1"
                                                   title="" data-original-title="Calender" data-bv-field="restrict_calendar">
                                                   <option value="1">Private</option>
                                                   <option value="0" selected="selected">Shared</option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty"
                                                data-bv-for="restrict_calendar" data-bv-result="NOT_VALIDATED"
                                                style="display: none;">Please enter/select a value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label class="control-label" for="warehouse">Default Warehouse *</label>
                                             <div class="controls">
                                                <div class="select2-container form-control tip" id="s2id_warehouse"
                                                   style="width:100%;" data-original-title="" title="">
                                                   <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                         class="select2-chosen" id="select2-chosen-14">Eurasia Supplies
                                                         (2)</span><abbr class="select2-search-choice-close"></abbr> <span
                                                         class="select2-arrow" role="presentation"><b
                                                            role="presentation"></b></span></a><label for="s2id_autogen14"
                                                      class="select2-offscreen">Default Warehouse</label><input
                                                      class="select2-focusser select2-offscreen" type="text"
                                                      aria-haspopup="true" role="button" aria-labelledby="select2-chosen-14"
                                                      id="s2id_autogen14">
                                                   <div class="select2-drop select2-display-none select2-with-searchbox">
                                                      <div class="select2-search"> <label for="s2id_autogen14_search"
                                                            class="select2-offscreen">Default Warehouse</label> <input
                                                            type="text" autocomplete="off" autocorrect="off"
                                                            autocapitalize="off" spellcheck="false" class="select2-input"
                                                            role="combobox" aria-expanded="true" aria-autocomplete="list"
                                                            aria-owns="select2-results-14" id="s2id_autogen14_search"
                                                            placeholder=""> </div>
                                                      <ul class="select2-results" role="listbox" id="select2-results-14">
                                                      </ul>
                                                   </div>
                                                </div>
                                                <select name="warehouse" class="form-control tip" id="warehouse"
                                                   required="required" style="width: 100%; display: none;" tabindex="-1"
                                                   title="" data-original-title="Default Warehouse" data-bv-field="warehouse">
                                                   <option value="6">Azan Wholesale (1)</option>
                                                   <option value="7" selected="selected">Eurasia Supplies (2)</option>
                                                   <option value="8">Shop Eurasia Supplies (3)</option>
                                                   <option value="9">Eurasia SKS Shop (4)</option>
                                                </select>
                                             </div>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="warehouse"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="biller">Default Biller *</label>
                                             <div class="select2-container form-control input-tip select" id="s2id_biller"
                                                style="width:100%;" data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-15">Rasel Mahmud-
                                                      ES</span><abbr class="select2-search-choice-close"></abbr> <span
                                                      class="select2-arrow" role="presentation"><b
                                                         role="presentation"></b></span></a><label for="s2id_autogen15"
                                                   class="select2-offscreen">Default Biller</label><input
                                                   class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                   role="button" aria-labelledby="select2-chosen-15" id="s2id_autogen15">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen15_search"
                                                         class="select2-offscreen">Default Biller</label> <input type="text"
                                                         autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-15" id="s2id_autogen15_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-15"> </ul>
                                                </div>
                                             </div>
                                             <select name="biller" id="biller" data-placeholder="Select Biller"
                                                required="required" class="form-control input-tip select"
                                                style="width: 100%; display: none;" tabindex="-1" title=""
                                                data-original-title="Default Biller" data-bv-field="biller">
                                                <option value=""></option>
                                                <option value="24">Rasel Mahmud- Azan</option>
                                                <option value="142" selected="selected">Rasel Mahmud- ES</option>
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
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="biller"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="pdf_lib">PDF Library *</label>
                                             <div class="select2-container form-control tip" id="s2id_pdf_lib"
                                                data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-16">Dompdf</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen16" class="select2-offscreen">PDF Library</label><input
                                                   class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                   role="button" aria-labelledby="select2-chosen-16" id="s2id_autogen16">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen16_search"
                                                         class="select2-offscreen">PDF Library</label> <input type="text"
                                                         autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-16" id="s2id_autogen16_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-16"> </ul>
                                                </div>
                                             </div>
                                             <select name="pdf_lib" class="form-control tip" id="pdf_lib" required="required"
                                                tabindex="-1" title="" style="display: none;"
                                                data-original-title="PDF Library" data-bv-field="pdf_lib">
                                                <option value="mpdf">mPDF</option>
                                                <option value="dompdf" selected="selected">Dompdf</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="pdf_lib"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="apis">APIs Feature *</label>
                                             <div class="select2-container form-control tip" id="s2id_apis"
                                                data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-17">Disable</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen17" class="select2-offscreen">APIs Feature</label><input
                                                   class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                   role="button" aria-labelledby="select2-chosen-17" id="s2id_autogen17">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen17_search"
                                                         class="select2-offscreen">APIs Feature</label> <input type="text"
                                                         autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-17" id="s2id_autogen17_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-17"> </ul>
                                                </div>
                                             </div>
                                             <select name="apis" class="form-control tip" id="apis" required="required"
                                                tabindex="-1" title="" style="display: none;"
                                                data-original-title="APIs Feature" data-bv-field="apis">
                                                <option value="0" selected="selected">Disable</option>
                                                <option value="1">Enable</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty" data-bv-for="apis"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="code_slig">Use code for slug *</label>
                                             <div class="select2-container form-control tip" id="s2id_code_slig"
                                                data-original-title="" title="">
                                                <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                      class="select2-chosen" id="select2-chosen-18">Disable</span><abbr
                                                      class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                      role="presentation"><b role="presentation"></b></span></a><label
                                                   for="s2id_autogen18" class="select2-offscreen">Use code for
                                                   slug</label><input class="select2-focusser select2-offscreen" type="text"
                                                   aria-haspopup="true" role="button" aria-labelledby="select2-chosen-18"
                                                   id="s2id_autogen18">
                                                <div class="select2-drop select2-display-none select2-with-searchbox">
                                                   <div class="select2-search"> <label for="s2id_autogen18_search"
                                                         class="select2-offscreen">Use code for slug</label> <input
                                                         type="text" autocomplete="off" autocorrect="off" autocapitalize="off"
                                                         spellcheck="false" class="select2-input" role="combobox"
                                                         aria-expanded="true" aria-autocomplete="list"
                                                         aria-owns="select2-results-18" id="s2id_autogen18_search"
                                                         placeholder=""> </div>
                                                   <ul class="select2-results" role="listbox" id="select2-results-18"> </ul>
                                                </div>
                                             </div>
                                             <select name="use_code_for_slug" class="form-control tip" id="code_slig"
                                                required="required" tabindex="-1" title="" style="display: none;"
                                                data-original-title="Use code for slug" data-bv-field="use_code_for_slug">
                                                <option value="0" selected="selected">Disable</option>
                                                <option value="1">Enable</option>
                                             </select>
                                             <small class="help-block" data-bv-validator="notEmpty"
                                                data-bv-for="use_code_for_slug" data-bv-result="NOT_VALIDATED"
                                                style="display: none;">Please enter/select a value</small>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="code_slig">Meta Title *</label>
                                             <input type="text" class="form-control" name="meta_title"
                                                value="{{ $setting->meta_title }}" required>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="code_slig">Meta Keyword *</label>
                                             <input type="text" class="form-control" name="meta_keyword"
                                                value="{{ $setting->meta_keyword }}" required>
                                          </div>
                                       </div>
                                       <div class="col-md-4">
                                          <div class="form-group">
                                             <label for="code_slig">Meta Description *</label>
                                             <input type="text" class="form-control" name="meta_description"
                                                value="{{ $setting->meta_description }}" required>
                                          </div>
                                       </div>
                                    </fieldset>
                                    <!--fieldset class="scheduler-border">
                                  <legend class="scheduler-border">Products</legend>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="tax_rate">Product Tax *</label>
                                        <div class="select2-container form-control tip" id="s2id_tax_rate" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-19">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen19" class="select2-offscreen">Product Tax</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-19" id="s2id_autogen19">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen19_search" class="select2-offscreen">Product Tax</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-19" id="s2id_autogen19_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-19">   </ul>
                                           </div>
                                        </div>
                                        <select name="tax_rate" class="form-control tip" id="tax_rate" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Tax" data-bv-field="tax_rate">
                                           <option value="0">Disable</option>
                                           <option value="1" selected="selected">Enable</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="tax_rate" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="racks">Racks *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_racks" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-20">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen20" class="select2-offscreen">Racks</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-20" id="s2id_autogen20">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen20_search" class="select2-offscreen">Racks</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-20" id="s2id_autogen20_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-20">   </ul>
                                              </div>
                                           </div>
                                           <select name="racks" id="racks" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Racks" data-bv-field="racks">
                                              <option value="0">Disable</option>
                                              <option value="1" selected="selected">Enable</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="racks" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="attributes">Product Variants *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_attributes" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-21">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen21" class="select2-offscreen">Product Variants</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-21" id="s2id_autogen21">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen21_search" class="select2-offscreen">Product Variants</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-21" id="s2id_autogen21_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-21">   </ul>
                                              </div>
                                           </div>
                                           <select name="attributes" id="attributes" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Variants" data-bv-field="attributes">
                                              <option value="0">Disable</option>
                                              <option value="1" selected="selected">Enable</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="attributes" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="product_expiry">Product Expiry *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_product_expiry" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-22">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen22" class="select2-offscreen">Product Expiry</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-22" id="s2id_autogen22">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen22_search" class="select2-offscreen">Product Expiry</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-22" id="s2id_autogen22_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-22">   </ul>
                                              </div>
                                           </div>
                                           <select name="product_expiry" id="product_expiry" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Expiry" data-bv-field="product_expiry">
                                              <option value="0" selected="selected">Disable</option>
                                              <option value="1">Enable</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="product_expiry" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="remove_expired">Remove expired products from stock *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_remove_expired" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-23">No, I will remove manually</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen23" class="select2-offscreen">Remove expired products from stock</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-23" id="s2id_autogen23">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen23_search" class="select2-offscreen">Remove expired products from stock</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-23" id="s2id_autogen23_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-23">   </ul>
                                              </div>
                                           </div>
                                           <select name="remove_expired" id="remove_expired" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Remove expired products from stock" data-bv-field="remove_expired">
                                              <option value="0" selected="selected">No, I will remove manually</option>
                                              <option value="1">Yes, remove from stock automatically</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="remove_expired" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="image_size">Image Size (Width :
                                        Height) *</label>
                                        <div class="row">
                                           <div class="col-xs-6">
                                              <input type="text" name="iwidth" value="2000" class="form-control tip" id="iwidth" placeholder="image width" required="required" data-original-title="" title="" data-bv-field="iwidth">
                                              <small class="help-block" data-bv-validator="notEmpty" data-bv-for="iwidth" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                           </div>
                                           <div class="col-xs-6">
                                              <input type="text" name="iheight" value="2000" class="form-control tip" id="iheight" placeholder="image height" required="required" data-original-title="" title="" data-bv-field="iheight">
                                              <small class="help-block" data-bv-validator="notEmpty" data-bv-for="iheight" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                           </div>
                                        </div>
                                        <div class="clearfix"></div>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="thumbnail_size">Thumbnail Size                                    (Width : Height) *</label>
                                        <div class="row">
                                           <div class="col-xs-6">
                                              <input type="text" name="twidth" value="2000" class="form-control tip" id="twidth" placeholder="thumbnail width" required="required" data-original-title="" title="" data-bv-field="twidth">
                                              <small class="help-block" data-bv-validator="notEmpty" data-bv-for="twidth" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                           </div>
                                           <div class="col-xs-6">
                                              <input type="text" name="theight" value="2000" class="form-control tip" id="theight" placeholder="thumbnail height" required="required" data-original-title="" title="" data-bv-field="theight">
                                              <small class="help-block" data-bv-validator="notEmpty" data-bv-for="theight" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                           </div>
                                        </div>
                                        <div class="clearfix"></div>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="watermark">Watermark *</label>
                                        <div class="select2-container tip form-control" id="s2id_watermark" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-24">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen24" class="select2-offscreen">Watermark</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-24" id="s2id_autogen24">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen24_search" class="select2-offscreen">Watermark</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-24" id="s2id_autogen24_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-24">   </ul>
                                           </div>
                                        </div>
                                        <select name="watermark" class="tip form-control" required="required" id="watermark" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Watermark" data-bv-field="watermark">
                                           <option value="0" selected="selected">No</option>
                                           <option value="1">Yes</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="watermark" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="display_all_products">Display warehouse products *</label>
                                        <div class="select2-container tip form-control" id="s2id_display_all_products" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-25">Hide with 0 quantity</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen25" class="select2-offscreen">Display warehouse products</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-25" id="s2id_autogen25">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen25_search" class="select2-offscreen">Display warehouse products</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-25" id="s2id_autogen25_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-25">   </ul>
                                           </div>
                                        </div>
                                        <select name="display_all_products" class="tip form-control" required="required" id="display_all_products" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Display warehouse products" data-bv-field="display_all_products">
                                           <option value="0" selected="selected">Hide with 0 quantity</option>
                                           <option value="1">Show all even with 0 quantity</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="display_all_products" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="barcode_separator">Barcode separator *</label>
                                        <div class="select2-container tip form-control" id="s2id_barcode_separator" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-26">Dash ( - )</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen26" class="select2-offscreen">Barcode separator</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-26" id="s2id_autogen26">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen26_search" class="select2-offscreen">Barcode separator</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-26" id="s2id_autogen26_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-26">   </ul>
                                           </div>
                                        </div>
                                        <select name="barcode_separator" class="tip form-control" required="required" id="barcode_separator" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Barcode separator" data-bv-field="barcode_separator">
                                           <option value="-" selected="selected">Dash ( - )</option>
                                           <option value=".">Dot ( . )</option>
                                           <option value="~">Tilde ( ~ )</option>
                                           <option value="_">Underscore ( _ )</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="barcode_separator" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="barcode_renderer">Barcode Renderer *</label>
                                        <div class="select2-container tip form-control" id="s2id_barcode_renderer" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-27">Image</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen27" class="select2-offscreen">Barcode Renderer</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-27" id="s2id_autogen27">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen27_search" class="select2-offscreen">Barcode Renderer</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-27" id="s2id_autogen27_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-27">   </ul>
                                           </div>
                                        </div>
                                        <select name="barcode_renderer" class="tip form-control" required="required" id="barcode_renderer" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Barcode Renderer" data-bv-field="barcode_renderer">
                                           <option value="1" selected="selected">Image</option>
                                           <option value="0">SVG</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="barcode_renderer" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="update_cost">Update cost with purchase *</label>
                                        <div class="select2-container form-control" id="s2id_update_cost">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-28">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen28" class="select2-offscreen">Update cost with purchase</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-28" id="s2id_autogen28">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen28_search" class="select2-offscreen">Update cost with purchase</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-28" id="s2id_autogen28_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-28">   </ul>
                                           </div>
                                        </div>
                                        <select name="update_cost" class="form-control" id="update_cost" required="required" tabindex="-1" title="Update cost with purchase" data-bv-field="update_cost" style="display: none;">
                                           <option value="0" selected="selected">No</option>
                                           <option value="1">Yes</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="update_cost" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                               </fieldset>
                               <fieldset class="scheduler-border">
                                  <legend class="scheduler-border">Sales</legend>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="overselling">Over Selling *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_overselling" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-29">No</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen29" class="select2-offscreen">Over Selling</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-29" id="s2id_autogen29">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen29_search" class="select2-offscreen">Over Selling</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-29" id="s2id_autogen29_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-29">   </ul>
                                              </div>
                                           </div>
                                           <select name="restrict_sale" class="form-control tip" id="overselling" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Over Selling" data-bv-field="restrict_sale">
                                              <option value="1">Yes</option>
                                              <option value="0" selected="selected">No</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="restrict_sale" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="reference_format">Reference Format *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_reference_format" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-30">Sequence Number</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen30" class="select2-offscreen">Reference Format</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-30" id="s2id_autogen30">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen30_search" class="select2-offscreen">Reference Format</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-30" id="s2id_autogen30_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-30">   </ul>
                                              </div>
                                           </div>
                                           <select name="reference_format" class="form-control tip" required="required" id="reference_format" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Reference Format" data-bv-field="reference_format">
                                              <option value="1">YEAR/Sequence Number (SL/2014/001)</option>
                                              <option value="2">YEAR/MONTH/Sequence Number (SL/2014/08/001)</option>
                                              <option value="3" selected="selected">Sequence Number</option>
                                              <option value="4">Random Number</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="reference_format" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="tax_rate2">Order Tax *</label>
                                        <div class="select2-container form-control tip" id="s2id_tax_rate2" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-31">No Tax</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen31" class="select2-offscreen">Order Tax</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-31" id="s2id_autogen31">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen31_search" class="select2-offscreen">Order Tax</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-31" id="s2id_autogen31_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-31">   </ul>
                                           </div>
                                        </div>
                                        <select name="tax_rate2" id="tax_rate2" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Order Tax" data-bv-field="tax_rate2">
                                           <option value="0">Disable</option>
                                           <option value="1" selected="selected">No Tax</option>
                                           <option value="2">VAT @10%</option>
                                           <option value="3">GST @6%</option>
                                           <option value="4">VAT @20%</option>
                                           <option value="5">VAT@2</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="tax_rate2" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="product_discount">Product Level Discount *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_product_discount" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-32">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen32" class="select2-offscreen">Product Level Discount</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-32" id="s2id_autogen32">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen32_search" class="select2-offscreen">Product Level Discount</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-32" id="s2id_autogen32_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-32">   </ul>
                                              </div>
                                           </div>
                                           <select name="product_discount" id="product_discount" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Level Discount" data-bv-field="product_discount">
                                              <option value="0">Disable</option>
                                              <option value="1" selected="selected">Enable</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="product_discount" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="product_serial">Product Serial *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_product_serial" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-33">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen33" class="select2-offscreen">Product Serial</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-33" id="s2id_autogen33">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen33_search" class="select2-offscreen">Product Serial</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-33" id="s2id_autogen33_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-33">   </ul>
                                              </div>
                                           </div>
                                           <select name="product_serial" id="product_serial" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Product Serial" data-bv-field="product_serial">
                                              <option value="0">Disable</option>
                                              <option value="1" selected="selected">Enable</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="product_serial" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="detect_barcode">Auto Detect Barcode *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_detect_barcode" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-34">Enable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen34" class="select2-offscreen">Auto Detect Barcode</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-34" id="s2id_autogen34">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen34_search" class="select2-offscreen">Auto Detect Barcode</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-34" id="s2id_autogen34_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-34">   </ul>
                                              </div>
                                           </div>
                                           <select name="detect_barcode" id="detect_barcode" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Auto Detect Barcode" data-bv-field="detect_barcode">
                                              <option value="0">Disable</option>
                                              <option value="1" selected="selected">Enable</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="detect_barcode" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="bc_fix">Products count to fix barcode input *</label>
                                        <input type="text" name="bc_fix" value="4" class="form-control tip" required="required" id="bc_fix" data-original-title="" title="" data-bv-field="bc_fix">
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="bc_fix" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="item_addition">Cart Item Addition Method *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_item_addition" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-35">Add New Item to cart</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen35" class="select2-offscreen">Cart Item Addition Method</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-35" id="s2id_autogen35">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen35_search" class="select2-offscreen">Cart Item Addition Method</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-35" id="s2id_autogen35_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-35">   </ul>
                                              </div>
                                           </div>
                                           <select name="item_addition" id="item_addition" class="form-control tip" required="required" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Cart Item Addition Method" data-bv-field="item_addition">
                                              <option value="0" selected="selected">Add New Item to cart</option>
                                              <option value="1">Increase item quantity, if it already exists in cart</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="item_addition" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="set_focus">Default Order Page Focus *</label>
                                        <div class="select2-container form-control input-tip select" id="s2id_set_focus" style="width:100%;" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-36">Add item input</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen36" class="select2-offscreen">Default Order Page Focus</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-36" id="s2id_autogen36">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen36_search" class="select2-offscreen">Default Order Page Focus</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-36" id="s2id_autogen36_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-36">   </ul>
                                           </div>
                                        </div>
                                        <select name="set_focus" id="set_focus" data-placeholder="Select Default Order Page Focus" required="required" class="form-control input-tip select" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Default Order Page Focus" data-bv-field="set_focus">
                                           <option value="0" selected="selected">Add item input</option>
                                           <option value="1">Quantity input for last order item</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="set_focus" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="invoice_view">Invoice View *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_invoice_view" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-37">Standard</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen37" class="select2-offscreen">Invoice View</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-37" id="s2id_autogen37">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen37_search" class="select2-offscreen">Invoice View</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-37" id="s2id_autogen37_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-37">   </ul>
                                              </div>
                                           </div>
                                           <select name="invoice_view" class="form-control tip" required="required" id="invoice_view" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Invoice View" data-bv-field="invoice_view">
                                              <option value="1">Tax Invoice</option>
                                              <option value="0" selected="selected">Standard</option>
                                              <option value="2">Indian GST</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="invoice_view" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4" id="states" style="display: none;">
                                     <div class="form-group">
                                        <label class="control-label" for="state">Business State *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_state" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-38">Andaman &amp; Nicobar</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen38" class="select2-offscreen">Business State</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-38" id="s2id_autogen38">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen38_search" class="select2-offscreen">Business State</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-38" id="s2id_autogen38_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-38">   </ul>
                                              </div>
                                           </div>
                                           <select name="state" class="form-control tip" required="required" id="state" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Business State" data-bv-field="state">
                                              <option value="AN" selected="selected">Andaman &amp; Nicobar</option>
                                              <option value="AP">Andhra Pradesh</option>
                                              <option value="AR">Arunachal Pradesh</option>
                                              <option value="AS">Assam</option>
                                              <option value="BR">Bihar</option>
                                              <option value="CH">Chandigarh</option>
                                              <option value="CT">Chhattisgarh</option>
                                              <option value="DN">Dadra and Nagar Haveli</option>
                                              <option value="DD">Daman &amp; Diu</option>
                                              <option value="DL">Delhi</option>
                                              <option value="GA">Goa</option>
                                              <option value="GJ">Gujarat</option>
                                              <option value="HR">Haryana</option>
                                              <option value="HP">Himachal Pradesh</option>
                                              <option value="JK">Jammu &amp; Kashmir</option>
                                              <option value="JH">Jharkhand</option>
                                              <option value="KA">Karnataka</option>
                                              <option value="KL">Kerala</option>
                                              <option value="LD">Lakshadweep</option>
                                              <option value="MP">Madhya Pradesh</option>
                                              <option value="MH">Maharashtra</option>
                                              <option value="MN">Manipur</option>
                                              <option value="ML">Meghalaya</option>
                                              <option value="MZ">Mizoram</option>
                                              <option value="NL">Nagaland</option>
                                              <option value="OR">Odisha</option>
                                              <option value="PY">Puducherry</option>
                                              <option value="PB">Punjab</option>
                                              <option value="RJ">Rajasthan</option>
                                              <option value="SK">Sikkim</option>
                                              <option value="TN">Tamil Nadu</option>
                                              <option value="TS">Telangana</option>
                                              <option value="TR">Tripura</option>
                                              <option value="UK">Uttarakhand</option>
                                              <option value="UP">Uttar Pradesh</option>
                                              <option value="WB">West Bengal</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="state" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                               </fieldset>
                               <fieldset class="scheduler-border">
                                  <legend class="scheduler-border">Prefix</legend>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="sales_prefix">Sales Reference Prefix</label>
                                        <input type="text" name="sales_prefix" value="SALE" class="form-control tip" id="sales_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="return_prefix">Return Sale Prefix</label>
                                        <input type="text" name="return_prefix" value="SR" class="form-control tip" id="return_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="payment_prefix">Payment Reference Prefix</label>
                                        <input type="text" name="payment_prefix" value="IPAY" class="form-control tip" id="payment_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="ppayment_prefix">Purchase Payment Prefix</label>
                                        <input type="text" name="ppayment_prefix" value="POP" class="form-control tip" id="ppayment_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="delivery_prefix">Delivery Reference Prefix</label>
                                        <input type="text" name="delivery_prefix" value="DO" class="form-control tip" id="delivery_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="quote_prefix">Quotation Reference Prefix</label>
                                        <input type="text" name="quote_prefix" value="QUOTE" class="form-control tip" id="quote_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="purchase_prefix">Purchase Reference Prefix</label>
                                        <input type="text" name="purchase_prefix" value="PO" class="form-control tip" id="purchase_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="returnp_prefix">Return Purchase Prefix</label>
                                        <input type="text" name="returnp_prefix" value="PR" class="form-control tip" id="returnp_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="transfer_prefix">Transfer Reference Prefix</label>
                                        <input type="text" name="transfer_prefix" value="TR" class="form-control tip" id="transfer_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="expense_prefix">Expense Prefix</label>                                <input type="text" name="expense_prefix" value="" class="form-control tip" id="expense_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="qa_prefix">Quantity Adjustment Prefix</label>                                <input type="text" name="qa_prefix" value="" class="form-control tip" id="qa_prefix" data-original-title="" title="">
                                     </div>
                                  </div>
                               </fieldset>
                               <fieldset class="scheduler-border">
                                  <legend class="scheduler-border">Money and Number Format</legend>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="decimals">Decimals *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_decimals" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-39">2</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen39" class="select2-offscreen">Decimals</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-39" id="s2id_autogen39">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen39_search" class="select2-offscreen">Decimals</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-39" id="s2id_autogen39_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-39">   </ul>
                                              </div>
                                           </div>
                                           <select name="decimals" class="form-control tip" id="decimals" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Decimals" data-bv-field="decimals">
                                              <option value="0">Disable</option>
                                              <option value="1">1</option>
                                              <option value="2" selected="selected">2</option>
                                              <option value="3">3</option>
                                              <option value="4">4</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="decimals" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="qty_decimals">Quantity Decimals *</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_qty_decimals" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-40">2</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen40" class="select2-offscreen">Quantity Decimals</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-40" id="s2id_autogen40">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen40_search" class="select2-offscreen">Quantity Decimals</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-40" id="s2id_autogen40_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-40">   </ul>
                                              </div>
                                           </div>
                                           <select name="qty_decimals" class="form-control tip" id="qty_decimals" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Quantity Decimals" data-bv-field="qty_decimals">
                                              <option value="0">Disable</option>
                                              <option value="1">1</option>
                                              <option value="2" selected="selected">2</option>
                                              <option value="3">3</option>
                                              <option value="4">4</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="qty_decimals" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="sac">South Asian Countries Currency Format *</label>
                                        <div class="select2-container form-control tip" id="s2id_sac" data-original-title="" title="">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-41">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen41" class="select2-offscreen">South Asian Countries Currency Format</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-41" id="s2id_autogen41">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen41_search" class="select2-offscreen">South Asian Countries Currency Format</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-41" id="s2id_autogen41_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-41">   </ul>
                                           </div>
                                        </div>
                                        <select name="sac" class="form-control tip" id="sac" required="required" tabindex="-1" title="" style="display: none;" data-original-title="South Asian Countries Currency Format" data-bv-field="sac">
                                           <option value="0" selected="selected">Disable</option>
                                           <option value="1">Enable</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="sac" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="clearfix"></div>
                                  <div class="nsac" style="">
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="decimals_sep">Decimals Separator *</label>
                                           <div class="controls">
                                              <div class="select2-container form-control tip" id="s2id_decimals_sep" style="width:100%;" data-original-title="" title="">
                                                 <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-42">Dot ( . )</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen42" class="select2-offscreen">Decimals Separator</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-42" id="s2id_autogen42">
                                                 <div class="select2-drop select2-display-none select2-with-searchbox">
                                                    <div class="select2-search">       <label for="s2id_autogen42_search" class="select2-offscreen">Decimals Separator</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-42" id="s2id_autogen42_search" placeholder="">   </div>
                                                    <ul class="select2-results" role="listbox" id="select2-results-42">   </ul>
                                                 </div>
                                              </div>
                                              <select name="decimals_sep" class="form-control tip" id="decimals_sep" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Decimals Separator" data-bv-field="decimals_sep">
                                                 <option value="." selected="selected">Dot ( . )</option>
                                                 <option value=",">Comma</option>
                                              </select>
                                           </div>
                                           <small class="help-block" data-bv-validator="notEmpty" data-bv-for="decimals_sep" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                        </div>
                                     </div>
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="thousands_sep">Thousands Separator *</label>
                                           <div class="controls">
                                              <div class="select2-container form-control tip" id="s2id_thousands_sep" style="width:100%;" data-original-title="" title="">
                                                 <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-43">Comma</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen43" class="select2-offscreen">Thousands Separator</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-43" id="s2id_autogen43">
                                                 <div class="select2-drop select2-display-none select2-with-searchbox">
                                                    <div class="select2-search">       <label for="s2id_autogen43_search" class="select2-offscreen">Thousands Separator</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-43" id="s2id_autogen43_search" placeholder="">   </div>
                                                    <ul class="select2-results" role="listbox" id="select2-results-43">   </ul>
                                                 </div>
                                              </div>
                                              <select name="thousands_sep" class="form-control tip" id="thousands_sep" style="width: 100%; display: none;" required="required" tabindex="-1" title="" data-original-title="Thousands Separator" data-bv-field="thousands_sep">
                                                 <option value=".">Dot ( . )</option>
                                                 <option value="," selected="selected">Comma</option>
                                                 <option value="0">Space</option>
                                              </select>
                                           </div>
                                           <small class="help-block" data-bv-validator="notEmpty" data-bv-for="thousands_sep" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="display_symbol">Display Currency Symbol *</label>
                                        <div class="select2-container form-control" id="s2id_display_symbol" style="width:100%;">
                                           <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-44">Disable</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen44" class="select2-offscreen">Display Currency Symbol</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-44" id="s2id_autogen44">
                                           <div class="select2-drop select2-display-none select2-with-searchbox">
                                              <div class="select2-search">       <label for="s2id_autogen44_search" class="select2-offscreen">Display Currency Symbol</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-44" id="s2id_autogen44_search" placeholder="">   </div>
                                              <ul class="select2-results" role="listbox" id="select2-results-44">   </ul>
                                           </div>
                                        </div>
                                        <select name="display_symbol" class="form-control" id="display_symbol" style="width: 100%; display: none;" required="required" tabindex="-1" title="Display Currency Symbol" data-bv-field="display_symbol">
                                           <option value="0" selected="selected">Disable</option>
                                           <option value="1">Before</option>
                                           <option value="2">After</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="display_symbol" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label for="symbol">Currency Symbol</label>                                <input type="text" name="symbol" value="" class="form-control" id="symbol" style="width:100%;">
                                     </div>
                                  </div>
                               </fieldset>
                               <fieldset class="scheduler-border">
                                  <legend class="scheduler-border">Weighing Scale Barcode</legend>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="ws_barcode_type">Barcode contains</label>
                                        <div class="controls">
                                           <div class="select2-container form-control tip" id="s2id_ws_barcode_type" style="width:100%;" data-original-title="" title="">
                                              <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-45">Weight/Quantity</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen45" class="select2-offscreen">Barcode contains</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-45" id="s2id_autogen45">
                                              <div class="select2-drop select2-display-none select2-with-searchbox">
                                                 <div class="select2-search">       <label for="s2id_autogen45_search" class="select2-offscreen">Barcode contains</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-45" id="s2id_autogen45_search" placeholder="">   </div>
                                                 <ul class="select2-results" role="listbox" id="select2-results-45">   </ul>
                                              </div>
                                           </div>
                                           <select name="ws_barcode_type" class="form-control tip" id="ws_barcode_type" style="width: 100%; display: none;" tabindex="-1" title="" data-original-title="Barcode contains">
                                              <option value="weight" selected="selected">Weight/Quantity</option>
                                              <option value="price">Price</option>
                                           </select>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="ws_barcode_chars">Barcode total characters</label>
                                        <div class="controls"> <input type="text" name="ws_barcode_chars" value="0" class="form-control tip" id="ws_barcode_chars" style="width:100%;" data-original-title="" title="">
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="flag_chars">Flag Characters</label>
                                        <div class="controls"> <input type="text" name="flag_chars" value="0" class="form-control tip" id="flag_chars" style="width:100%;" data-original-title="" title="">
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-md-6">
                                     <div class="form-group">
                                        <label class="control-label" for="item_code_start">Item Code Starting Position</label>
                                        <div class="controls"> <input type="text" name="item_code_start" value="0" class="form-control tip" id="item_code_start" style="width:100%;" data-original-title="" title="">
                                        </div>
                                     </div>
                                  </div>
                                  <div class="col-md-6">
                                     <div class="form-group">
                                        <label class="control-label" for="item_code_chars">Number of characters in Item Code</label>
                                        <div class="controls"> <input type="text" name="item_code_chars" value="0" class="form-control tip" id="item_code_chars" style="width:100%;" data-original-title="" title="">
                                        </div>
                                     </div>
                                  </div>
                                  <div id="ws_price" style="display: none;">
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="price_start">Price Starting Position</label>
                                           <div class="controls"> <input type="text" name="price_start" value="0" class="form-control tip" id="price_start" style="width:100%;" data-original-title="" title="">
                                           </div>
                                        </div>
                                     </div>
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="price_chars">Number of characters in Price</label>
                                           <div class="controls"> <input type="text" name="price_chars" value="0" class="form-control tip" id="price_chars" style="width:100%;" data-original-title="" title="">
                                           </div>
                                        </div>
                                     </div>
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="price_divide_by">Price divide by</label>
                                           <div class="controls"> <input type="text" name="price_divide_by" value="0" class="form-control tip" id="price_divide_by" style="width:100%;" data-original-title="" title="">
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                                  <div id="ws_weight">
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="weight_start">Weight Starting Position</label>
                                           <div class="controls"> <input type="text" name="weight_start" value="0" class="form-control tip" id="weight_start" style="width:100%;" data-original-title="" title="">
                                           </div>
                                        </div>
                                     </div>
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="weight_chars">Number of characters in Weight</label>
                                           <div class="controls"> <input type="text" name="weight_chars" value="0" class="form-control tip" id="weight_chars" style="width:100%;" data-original-title="" title="">
                                           </div>
                                        </div>
                                     </div>
                                     <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label" for="weight_divide_by">Weight divide by</label>
                                           <div class="controls"> <input type="text" name="weight_divide_by" value="0" class="form-control tip" id="weight_divide_by" style="width:100%;" data-original-title="" title="">
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                               </fieldset>
                               <fieldset class="scheduler-border">
                                  <legend class="scheduler-border">Email</legend>
                                  <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label" for="protocol">Email Protocol *</label>
                                        <div class="controls">
                                           <select name="protocol" class="form-control tip skip" id="protocol" style="width:100%;" required="required" data-original-title="" title="" data-bv-field="protocol">
                                              <option value="mail" selected="selected">PHP Mail Function</option>
                                              <option value="sendmail">Send Mail</option>
                                              <option value="smtp">SMTP</option>
                                           </select>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="protocol" data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a value</small>
                                     </div>
                                  </div>
                                  <div class="clearfix"></div>
                                  <div class="row" id="sendmail_config" style="display: none;">
                                     <div class="col-md-12">
                                        <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label" for="mailpath">Mail Path</label>
                                              <input type="text" name="mailpath" value="/usr/sbin/sendmail" class="form-control tip" id="mailpath" data-original-title="" title="">
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="clearfix"></div>
                                  <div class="row" id="smtp_config" style="display: none;">
                                     <div class="col-md-12">
                                        <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label" for="smtp_host">SMTP Host</label>
                                              <input type="text" name="smtp_host" value="pop.gmail.com" class="form-control tip" id="smtp_host" data-original-title="" title="">
                                           </div>
                                        </div>
                                        <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label" for="smtp_user">SMTP User</label>
                                              <input type="text" name="smtp_user" value="contact@sma.tecdiary.org" class="form-control tip" id="smtp_user" data-original-title="" title="">
                                           </div>
                                        </div>
                                        <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label" for="smtp_pass">SMTP Password</label>
                                              <input type="password" name="smtp_pass" value="jEFTM4T63AiQ9dsidxhPKt9CIg4HQjCN58n/RW9vmdC/UDXCzRLR469ziZ0jjpFlbOg43LyoSmpJLBkcAHh0Yw==" class="form-control tip" id="smtp_pass" data-original-title="" title="">
                                           </div>
                                        </div>
                                        <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label" for="smtp_port">SMTP Port</label>
                                              <input type="text" name="smtp_port" value="25" class="form-control tip" id="smtp_port" data-original-title="" title="">
                                           </div>
                                        </div>
                                        <div class="col-md-4">
                                           <div class="form-group">
                                              <label class="control-label" for="smtp_crypto">SMTP Crypto</label>
                                              <div class="controls">
                                                 <div class="select2-container form-control tip" id="s2id_smtp_crypto" data-original-title="" title="">
                                                    <a href="javascript:void(0)" class="select2-choice" tabindex="-1">   <span class="select2-chosen" id="select2-chosen-46">None</span><abbr class="select2-search-choice-close"></abbr>   <span class="select2-arrow" role="presentation"><b role="presentation"></b></span></a><label for="s2id_autogen46" class="select2-offscreen">SMTP Crypto</label><input class="select2-focusser select2-offscreen" type="text" aria-haspopup="true" role="button" aria-labelledby="select2-chosen-46" id="s2id_autogen46">
                                                    <div class="select2-drop select2-display-none select2-with-searchbox">
                                                       <div class="select2-search">       <label for="s2id_autogen46_search" class="select2-offscreen">SMTP Crypto</label>       <input type="text" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" class="select2-input" role="combobox" aria-expanded="true" aria-autocomplete="list" aria-owns="select2-results-46" id="s2id_autogen46_search" placeholder="">   </div>
                                                       <ul class="select2-results" role="listbox" id="select2-results-46">   </ul>
                                                    </div>
                                                 </div>
                                                 <select name="smtp_crypto" class="form-control tip" id="smtp_crypto" tabindex="-1" title="" style="display: none;" data-original-title="SMTP Crypto">
                                                    <option value="" selected="selected">None</option>
                                                    <option value="tls">TLS</option>
                                                    <option value="ssl">SSL</option>
                                                 </select>
                                              </div>
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                               </fieldset-->
                                    <fieldset class="scheduler-border">
                                       <legend class="scheduler-border">Award Points(Saverspharma)</legend>
                                       <div class="col-md-12">
                                          <div class="form-group">
                                             <label class="control-label">Customer Award Points</label>
                                             <div class="row">
                                                <div class="col-sm-4 col-xs-6">
                                                   Each <i class="fa fa-arrow-down"></i> spent is equal to<br>
                                                   <input type="text" name="for_each_point"
                                                      value="{{$setting->each_point_for}}" class="form-control">
                                                </div>
                                                <div class="col-sm-1 col-xs-1 text-center"><i class="fa fa-arrow-right"></i>
                                                </div>
                                                <div class="col-sm-4 col-xs-5">
                                                   Award Points<br>
                                                   <input type="text" name="ca_point" value="1" readonly class="form-control">
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </fieldset>

                                    @if ($setting->web_id == 1)
                                       <fieldset class="scheduler-border">
                                          <legend class="scheduler-border">Product Search (Saverspharma)</legend>
                                          <div class="col-md-6">
                                             <div class="form-group">
                                                <label class="control-label" for="search_placeholder_{{ $setting->web_id }}">Search
                                                   Placeholder Text</label>
                                                <input type="text" name="search_placeholder"
                                                   id="search_placeholder_{{ $setting->web_id }}" maxlength="255"
                                                   value="{{ old('search_placeholder', $setting->search_placeholder) }}"
                                                   placeholder="e.g. Search medicines, brands or generics"
                                                   class="form-control">
                                                <small class="help-block">Shown inside the search box on the
                                                   storefront. Leave empty to use the storefront's default.</small>
                                             </div>
                                          </div>
                                       </fieldset>
                                    @endif

                                    {{-- @php --}}
                                    {{-- dd($system_settings); --}}
                                    {{-- @endphp --}}
                                    <fieldset class="scheduler-border">
                                       <legend class="scheduler-border">Shipping Options</legend>
                                       <div class="col-md-12">
                                          <div class="form-group">
                                             <div class="row">
                                                <div class="col-md-3">
                                                   <div class="form-group">
                                                      <label class="control-label" for="shipping_inside">Shipping Inside Dhaka
                                                         Amount </label>
                                                      <div class="controls">
                                                         <input type="text" name="shipping_inside"
                                                            value="{{$setting->shipping_inside}}" class="form-control"
                                                            id="shipping_inside">
                                                      </div>
                                                   </div>
                                                </div>

                                                <div class="col-md-3">
                                                   <div class="form-group">
                                                      <label class="control-label" for="shipping_outside">Shipping Outside
                                                         Dhaka Amount </label>
                                                      <div class="controls">
                                                         <input type="text" name="shipping_outside"
                                                            value="{{$setting->shipping_outside}}" class="form-control"
                                                            id="shipping_outside">
                                                      </div>
                                                   </div>
                                                </div>

                                                <div class="col-md-3">
                                                   <div class="form-group">
                                                      <label class="control-label" for="free_shipping">Free Shipping
                                                         Amount<i><small>(Inside Dhaka)</small></i> </label>
                                                      <div class="controls">
                                                         <input type="text" name="free_shipping_inside"
                                                            value="{{$setting->free_shipping_inside}}"
                                                            class="form-control tip" id="free_shipping">
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="col-md-3">
                                                   <div class="form-group">
                                                      <label class="control-label" for="free_shipping">Free Shipping
                                                         Amount<i><small>(Outside Dhaka)</small></i></label>
                                                      <div class="controls">
                                                         <input type="text" name="free_shipping_outside"
                                                            value="{{$setting->free_shipping_outside}}"
                                                            class="form-control tip" id="free_shipping">
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </fieldset>

                                 </div>
                              </div>
                              <div class="cleafix"></div>
                              <div class="form-group">
                                 <div class="controls">
                                    <button class="btn btn-primary">Update Settings</button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     @endforeach
                  </div>
               </div>
            </div>
            <div class="alert alert-info" role="alert">
               <p>
                  <a class="btn btn-primary btn-xs pull-right" target="_blank"
                     href="http://localhost/azanwholesale/admin/cron/run">Run cron job now</a>
               </p>
               <p><strong>Cron Job</strong> (run at 1:00 AM daily):</p>
               <pre>0 1 * * * wget -qO- http://localhost/azanwholesale/admin/cron/run &gt;/dev/null 2&gt;&amp;1</pre>
               OR
               <pre>0 1 * * * C:\php\php E:\laragon\www\azanwholesale\ admin/cron run &gt;/dev/null 2&gt;&amp;1</pre>
               For CLI: <code>schedule path/to/php path/to/index.php controller method</code>
               <p></p>
            </div>
         </div>
      </div>
      <script>
         $(document).ready(function () {
            $('#invoice_view').change(function (e) {
               if ($(this).val() == 2) {
                  $('#states').show();
               } else {
                  $('#states').hide();
               }
            });
            if ($('#invoice_view').val() == 2) {
               $('#states').show();
            } else {
               $('#states').hide();
            }
            $('#ws_barcode_type').change(function (e) {
               if ($(this).val() == 'price') {
                  $('#ws_price').show();
                  $('#ws_weight').hide();
               } else {
                  $('#ws_weight').show();
                  $('#ws_price').hide();
               }
            });
            if ($('#ws_barcode_type').val() == 'price') {
               $('#ws_price').show();
               $('#ws_weight').hide();
            } else {
               $('#ws_weight').show();
               $('#ws_price').hide();
            }
         });
      </script>
      <div class="clearfix"></div>
   </div>

@endsection