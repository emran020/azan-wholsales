@extends('admin.layouts.master')
@section('title')
    Add Parcel in Paperfly
@endsection

@push('styles')
    <style>
        .gopro-api-error-card {
            position: relative;
            background: linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%);
            border: 1px solid #fca5a5;
            border-left: 6px solid #ef4444;
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px -5px rgba(239, 68, 68, 0.12), 0 8px 10px -6px rgba(239, 68, 68, 0.08);
            font-family: inherit;
            animation: goproSlideDown 0.3s ease-out;
        }

        @keyframes goproSlideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gopro-api-error-card .gopro-err-close {
            position: absolute;
            top: 14px;
            right: 16px;
            font-size: 24px;
            font-weight: 700;
            color: #991b1b;
            opacity: 0.6;
            transition: all 0.2s ease;
            text-shadow: none;
            background: none;
            border: none;
            cursor: pointer;
            line-height: 1;
        }

        .gopro-api-error-card .gopro-err-close:hover {
            opacity: 1;
            color: #7f1d1d;
            transform: scale(1.1);
        }

        .gopro-err-header {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
        }

        .gopro-err-icon {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
        }

        .gopro-err-title-wrap {
            flex-grow: 1;
        }

        .gopro-err-headline {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .gopro-err-title {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #991b1b;
            letter-spacing: -0.2px;
        }

        .gopro-err-badge {
            background: #fecaca;
            color: #991b1b;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 9999px;
            border: 1px solid #f87171;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .gopro-err-subtitle {
            margin: 0;
            font-size: 13.5px;
            color: #7f1d1d;
            font-weight: 500;
        }

        .gopro-err-body {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(252, 165, 165, 0.7);
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 12px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);
        }

        .gopro-err-section-title {
            font-size: 12px;
            font-weight: 700;
            color: #991b1b;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .gopro-err-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .gopro-err-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 7px 0;
            font-size: 13.5px;
            color: #1f2937;
            border-bottom: 1px dashed rgba(248, 113, 113, 0.35);
        }

        .gopro-err-list li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .gopro-field-name {
            background: #fee2e2;
            color: #b91c1c;
            font-weight: 700;
            font-size: 12px;
            padding: 3px 10px;
            border-radius: 6px;
            border: 1px solid #fca5a5;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .gopro-field-desc {
            color: #991b1b;
            font-weight: 600;
        }

        .gopro-err-footer {
            margin-top: 10px;
        }

        .gopro-err-tip {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #92400e;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gopro-err-tip code {
            background: #fef3c7;
            color: #b45309;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }

        .gopro-err-technical {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .gopro-raw-toggle {
            font-size: 12px;
            color: #b91c1c !important;
            text-decoration: none !important;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 5px;
            background: rgba(254, 202, 202, 0.4);
            transition: all 0.15s ease;
        }

        .gopro-raw-toggle:hover {
            background: rgba(254, 202, 202, 0.8);
            color: #7f1d1d !important;
        }

        .gopro-err-timestamp {
            font-size: 11.5px;
            color: #991b1b;
            opacity: 0.75;
        }

        .gopro-raw-collapse {
            width: 100%;
            margin-top: 10px;
        }

        .gopro-raw-collapse pre {
            background: #1e293b;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 12px;
            line-height: 1.5;
            max-height: 220px;
            overflow: auto;
            border: 1px solid #334155;
            margin: 0;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Parcel in Paperfly</li>
                <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                        15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Parcel in Paperfly</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                    @if ($message = Session::get('error'))
                        @php
                            $apiDetails = Session::get('api_error_details');
                            $rawError = Session::get('raw_api_error', $message);

                            if (!$apiDetails && is_string($message) && preg_match('/\{.*\}/s', $message, $matches)) {
                                $parsed = json_decode($matches[0], true);
                                if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
                                    $apiDetails = $parsed;
                                }
                            }

                            $errorTitle = $apiDetails['error']['title'] ?? ($apiDetails['error']['message'] ?? 'Courier API Error');
                            $errorMsg = $apiDetails['error']['message'] ?? ($apiDetails['message'] ?? 'Validation Error');
                            $statusCode = $apiDetails['status'] ?? null;
                            $errorTime = $apiDetails['time'] ?? null;
                            $errorData = $apiDetails['data'] ?? [];
                        @endphp

                        @if ($apiDetails)
                            <div class="gopro-api-error-card alert alert-block">
                                <button type="button" class="close gopro-err-close" data-dismiss="alert" aria-label="Close">&times;</button>
                                
                                <div class="gopro-err-header">
                                    <div class="gopro-err-icon">
                                        <i class="fa fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="gopro-err-title-wrap">
                                        <div class="gopro-err-headline">
                                            <h4 class="gopro-err-title">GoPro Courier API Error</h4>
                                            @if ($statusCode)
                                                <span class="gopro-err-badge">Status {{ $statusCode }}</span>
                                            @endif
                                        </div>
                                        <p class="gopro-err-subtitle">
                                            <i class="fa fa-info-circle"></i> {{ $errorTitle }}{{ ($errorTitle && $errorMsg && $errorTitle !== $errorMsg) ? ': ' . $errorMsg : '' }}
                                        </p>
                                    </div>
                                </div>

                                @if (!empty($errorData) && is_array($errorData))
                                    <div class="gopro-err-body">
                                        <div class="gopro-err-section-title">
                                            <i class="fa fa-list-ul"></i> Required Fixes / Validation Errors:
                                        </div>
                                        <ul class="gopro-err-list">
                                            @foreach ($errorData as $field => $fieldErrors)
                                                <li>
                                                    <span class="gopro-field-name">
                                                        <i class="fa fa-tag"></i> {{ ucwords(str_replace('_', ' ', $field)) }}
                                                    </span>
                                                    <span class="gopro-field-desc">
                                                        @if (is_array($fieldErrors))
                                                            {{ implode('; ', $fieldErrors) }}
                                                        @else
                                                            {{ $fieldErrors }}
                                                        @endif
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="gopro-err-footer">
                                    @if (isset($errorData['mobile']))
                                        <div class="gopro-err-tip">
                                            <i class="fa fa-lightbulb-o"></i> <strong>Tip:</strong> Customer mobile number must have at least 11 digits (e.g. <code>01XXXXXXXXX</code>). You can verify or edit the number in the field below before resubmitting.
                                        </div>
                                    @endif

                                    <div class="gopro-err-technical">
                                        <a href="#goproRawErrorCollapse" data-toggle="collapse" class="gopro-raw-toggle" aria-expanded="false">
                                            <i class="fa fa-code"></i> View Raw API Response <i class="fa fa-angle-down"></i>
                                        </a>
                                        @if ($errorTime)
                                            <span class="gopro-err-timestamp"><i class="fa fa-clock-o"></i> {{ $errorTime }}</span>
                                        @endif
                                        <div id="goproRawErrorCollapse" class="collapse gopro-raw-collapse">
                                            <pre>{{ json_encode($apiDetails, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-danger alert-block" style="border-radius: 8px; border-left: 5px solid #d9534f;">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <h4><i class="fa fa-exclamation-circle"></i> Error</h4>
                                <p>{{ $message }}</p>
                            </div>
                        @endif
                    @endif

                    <form action="{{ route('admin.sales.paperfly.parcel_store') }}" enctype="multipart/form-data"
                        method="post">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $productOrder->id }}">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4>Order Details</h4>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Order Id: </p>
                                    </div>
                                    <div class="col-lg-9">
                                        @php
                                            $extrastr = $productOrder->id;
                                            if (strlen($productOrder->id) < 6) {
                                                $extrastr = substr('000000', 0, floor(6 - strlen($productOrder->id)));
                                        } @endphp
                                        <p class="text-muted">:
                                            ORD-{{ date('Ymd', strtotime($productOrder->order_date)) . '-' . $extrastr . $productOrder->id }}
                                        </p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Orders Account</b>
                                    </div>
                                    <div class="col-lg-9">
                                        @if ($productOrder->warehouse_id == 1 && $productOrder->web_id == 1)
                                            <p><span class="label label-success"
                                                    style="font-size: 12px; padding: 4px 8px;">Savers Pharma</span></p>
                                        @elseif ($productOrder->warehouse_id == 1 && $productOrder->web_id == 2)
                                            <p><span class="label label-primary"
                                                    style="font-size: 12px; padding: 4px 8px;">Eurasia Supplies</span></p>
                                        @elseif ($productOrder->warehouse_id == 1 && $productOrder->web_id == '')
                                            <p><span class="label label-primary" style="font-size: 12px; padding: 4px 8px;">Azan
                                                    Wholesale </span></p>
                                        @else
                                            <p><span class="label label-info" style="font-size: 12px; padding: 4px 8px;"></span>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Customer Name </p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder->name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Phone </p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder->phone }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Email</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->email }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Total products</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->total_qty }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Total Amount (BDT)</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->grand_total }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Paid Amount(BDT)</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->paid }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Due Amount(BDT)</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->due }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Division</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->division?->division_name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>District</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->district?->district_name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Area</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->area?->name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <b>Address</p>
                                    </div>
                                    <div class="col-lg-9">
                                        <p class="text-muted">: {{ $productOrder?->address }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_district">Delivery District </label>
                                            <select name="delivery_district" onchange="getAreasByDistrict(this.value)"
                                                id="delivery_district" required="true" class="form-control select">
                                                <option value="">Select Delivery District</option>
                                                @forelse ($districts as $item)
                                                    <option value="{{ $item['id'] }}">{{ $item['name'] }}
                                                    </option>
                                                @empty
                                                @endforelse

                                            </select>
                                            @error('delivery_district')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_area">Delivery Area </label>
                                            <select name="delivery_area_id" id="delivery_area" class="form-control select skip"
                                                onchange="deliveryAreaName()">
                                                <option value="">Select Delivery Area</option>


                                            </select>
                                            @error('delivery_area_id')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <input type="hidden" name="delivery_area" value="" id="delivery_area_name">
                                    <input type="hidden" name="thana_id" value="" id="thana_id">

                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="parcel_weight">Total amount</label>
                                            <input type="text" class="form-control" id="parcel_weight"
                                                value="{{ $productOrder?->grand_total }}" name="cash_value">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="cash_collection_amount">Cash collection amount</label>
                                            <input type="number" class="form-control" id="cash_collection_amount"
                                                value="{{ $productOrder?->due }}" name="cash_collection_amount">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="recipient_phone">Customer Mobile <span class="text-danger">* (Min 11 Digits)</span></label>
                                            <input type="text" class="form-control" id="recipient_phone"
                                                value="{{ old('recipient_phone', $productOrder?->phone) }}" name="recipient_phone"
                                                placeholder="e.g. 01XXXXXXXXX" maxlength="15" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="parcel_weight">Parcel weight (gm)</label>
                                            <input type="number" class="form-control" id="parcel_weight" value="500"
                                                name="parcel_weight">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="">Instruction (Optional)</label>
                                        <textarea name="instruction" id="" cols="30" rows="10"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="fprom-group"><input type="submit" name="add_sale" value="Submit" id=""
                                                class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"
                                                onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                                            <a href="" class="btn btn-danger" id="reset" tabindex="-1">Reset</a>
                                        </div>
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
@push('scripts')
    <script>
        window.currentDistrictAreas = [];
        var areaSearchTimer = null;

        function extractAreaItems(response) {
            if (Array.isArray(response)) {
                return response;
            }
            if (response && Array.isArray(response.data)) {
                return response.data;
            }
            if (response && response.data && Array.isArray(response.data.data)) {
                return response.data.data;
            }
            return [];
        }

        function initDeliveryAreaSelect2() {
            $('#delivery_area').select2({
                minimumResultsForSearch: 0,
                placeholder: "Select Delivery Area",
                allowClear: true,
                matcher: function (term, text, opt) {
                    if (!term || term.trim() === '') return true;
                    if (term.trim().length >= 3) {
                        return true;
                    }
                    return ('' + text).toUpperCase().indexOf(('' + term).toUpperCase()) >= 0;
                }
            });
        }

        function getAreasByDistrict(district) {
            if (!district) {
                window.currentDistrictAreas = [];
                $('#delivery_area').html('<option value="">Select Delivery Area</option>');
                $('#delivery_area_name').val('');
                $('#thana_id').val('');
                try { $('#delivery_area').select2('destroy'); } catch (e) {}
                initDeliveryAreaSelect2();
                return;
            }

            if (district == 'Dhaka Inside' || district == 'Dhaka Outside') {
                district = 'Dhaka';
            }

            $.ajax({
                url: '{{ route("admin.sales.paperfly.district-areas") }}?district_id=' + district,
                method: 'GET',
                success: function (response) {
                    var items = extractAreaItems(response);
                    window.currentDistrictAreas = items;
                    var options = '<option value="">Select Delivery Area</option>';
                    items.forEach(function (area) {
                        options += '<option value="' + area.id + '" data-thana-id="' + (area.thana_id || '') + '">' + area.name + '</option>';
                    });
                    $('#delivery_area').html(options);
                    $('#delivery_area_name').val('');
                    $('#thana_id').val('');
                    try { $('#delivery_area').select2('destroy'); } catch (e) {}
                    initDeliveryAreaSelect2();
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching district areas:', error);
                }
            });
        }

        function deliveryAreaName() {
            var selectedOption = $("#delivery_area option:selected");
            var selectedText = selectedOption.text();
            var thanaId = selectedOption.attr('data-thana-id') || selectedOption.data('thana-id') || '';

            if ($("#delivery_area").val() === '') {
                $('#delivery_area_name').val('');
                $('#thana_id').val('');
            } else {
                $('#delivery_area_name').val(selectedText);
                $('#thana_id').val(thanaId);
            }
        }

        $(document).ready(function () {
            initDeliveryAreaSelect2();

            $('#delivery_area').on('change select2-selected', function () {
                deliveryAreaName();
            });

            var initialDistrict = $('#delivery_district').val();
            if (initialDistrict) {
                getAreasByDistrict(initialDistrict);
            }
        });

        // Search in Delivery Area after 3 letters or on keyup (debounced)
        $(document).on('input keyup', '#select2-drop input.select2-input', function (e) {
            // Ignore arrow navigation and enter/escape keys on keyup
            if (e.type === 'keyup' && [13, 27, 38, 40, 9, 16, 17, 18].indexOf(e.keyCode) !== -1) {
                return;
            }

            var s2 = $('#delivery_area').data('select2');
            if (!s2 || !s2.opened()) {
                return;
            }

            var searchTerm = $(this).val().trim();
            var districtId = $('#delivery_district').val();

            if (!districtId) {
                $('#select2-drop .select2-results').html('<li class="select2-no-results">Please select Delivery District first</li>');
                return;
            }

            clearTimeout(areaSearchTimer);

            if (searchTerm.length < 3) {
                // If user deleted back below 3 chars, restore current district areas
                if (window.currentDistrictAreas && window.currentDistrictAreas.length > 0) {
                    var currentVal = $('#delivery_area').val();
                    var options = '<option value="">Select Delivery Area</option>';
                    window.currentDistrictAreas.forEach(function (area) {
                        var isSelected = (currentVal && currentVal == area.id) ? ' selected' : '';
                        options += '<option value="' + area.id + '" data-thana-id="' + (area.thana_id || '') + '"' + isSelected + '>' + area.name + '</option>';
                    });
                    $('#delivery_area').html(options);
                    s2.updateResults(true);
                    deliveryAreaName();
                }
                return;
            }

            // Trigger search after 3 characters or after write complete on keyup (debounced 300ms)
            areaSearchTimer = setTimeout(function () {
                if (s2.search) {
                    s2.search.addClass('select2-active');
                }

                $.ajax({
                    url: '{{ route("admin.sales.paperfly.search-areas") }}',
                    method: 'GET',
                    data: {
                        district_id: districtId,
                        search: searchTerm
                    },
                    dataType: 'json',
                    success: function (response) {
                        if (s2.search) {
                            s2.search.removeClass('select2-active');
                        }

                        var items = extractAreaItems(response);
                        var currentVal = $('#delivery_area').val();
                        var options = '<option value="">Select Delivery Area</option>';

                        if (items.length > 0) {
                            items.forEach(function (area) {
                                var isSelected = (currentVal && currentVal == area.id) ? ' selected' : '';
                                options += '<option value="' + area.id + '" data-thana-id="' + (area.thana_id || '') + '"' + isSelected + '>' + area.name + '</option>';
                            });
                        }

                        $('#delivery_area').html(options);

                        if (s2.opened()) {
                            s2.updateResults(true);
                        }
                        deliveryAreaName();
                    },
                    error: function (xhr, status, error) {
                        if (s2.search) {
                            s2.search.removeClass('select2-active');
                        }
                        console.error('Error searching areas:', error);
                    }
                });
            }, 300);
        });
    </script>
@endpush