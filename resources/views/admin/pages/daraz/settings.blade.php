@extends('admin.layouts.master')
@section('title') Daraz Settings &amp; Price % @endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.daraz.settings') }}">Daraz Integration</a></li>
            <li class="active">Settings &amp; Price %</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header" style="height:auto; min-height:56px; display:flex; align-items:center; justify-content:space-between; padding:12px 20px; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="background:linear-gradient(135deg,#f85606 0%,#ff8c42 100%); border-radius:8px; padding:8px 12px; display:inline-flex;">
                <i class="fa fa-shopping-cart" style="color:#fff; font-size:18px;"></i>
            </div>
            <div>
                <h2 style="float:none; margin:0; padding:0; font-size:18px; font-weight:700; color:#2d3748;">Daraz Seller Center Integration</h2>
                <small style="color:#718096;">Configure Daraz API credentials, Azan Order API credentials, and Price Percentage (%).</small>
            </div>
        </div>
    </div>

    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')
        @include('admin.pages.daraz._nav')

        @can('daraz-manage')
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:12px 15px; margin-bottom:18px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
            <div style="font-size:13px; font-weight:600; color:#4a5568;">
                <i class="fa fa-bolt"></i> Quick Actions
            </div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('admin.daraz.oauth.authorize') }}" class="btn btn-success btn-sm" style="display:inline-flex; align-items:center; gap:6px; height:32px; line-height:20px;">
                    <i class="fa fa-key"></i> Connect / Create Access Token
                </a>
                <form method="POST" action="{{ route('admin.daraz.refresh-token') }}" style="margin:0; display:inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm" style="height:32px;">
                        <i class="fa fa-refresh"></i> Refresh Access Token
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.daraz.test-connection') }}" style="margin:0; display:inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-info btn-sm" style="height:32px;">
                        <i class="fa fa-plug"></i> Test Daraz Connection
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.daraz.recalculate-prices') }}" style="margin:0; display:inline-block;"
                      onsubmit="return confirm('Queue price recalculation for all synced Daraz products using {{ $account->price_percentage }}%?');">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-sm" style="height:32px;">
                        <i class="fa fa-tags"></i> Recalculate All Synced Prices
                    </button>
                </form>
            </div>
        </div>
        @endcan

        {{-- Summary KPIs --}}
        <div class="row" style="margin-bottom:20px;">
            <div class="col-sm-3 col-xs-6">
                <div class="well well-sm" style="margin-bottom:10px; text-align:center;">
                    <div style="font-size:12px; color:#718096;">Eligible Products (Type=1, Status2=1)</div>
                    <div style="font-size:22px; font-weight:700; color:#2d3748;">{{ number_format($stats['eligible_products']) }}</div>
                </div>
            </div>
            <div class="col-sm-3 col-xs-6">
                <div class="well well-sm" style="margin-bottom:10px; text-align:center;">
                    <div style="font-size:12px; color:#718096;">Synced to Daraz</div>
                    <div style="font-size:22px; font-weight:700; color:#2f855a;">{{ number_format($stats['synced_products']) }}
                        @if($stats['failed_products'] > 0)
                            <small style="color:#c53030; font-size:12px;">({{ $stats['failed_products'] }} failed)</small>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-sm-3 col-xs-6">
                <div class="well well-sm" style="margin-bottom:10px; text-align:center;">
                    <div style="font-size:12px; color:#718096;">Synced Daraz Orders</div>
                    <div style="font-size:22px; font-weight:700; color:#2b6cb0;">{{ number_format($stats['synced_orders']) }}
                        @if($stats['failed_orders'] > 0)
                            <small style="color:#c53030; font-size:12px;">({{ $stats['failed_orders'] }} failed)</small>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-sm-3 col-xs-6">
                <div class="well well-sm" style="margin-bottom:10px; text-align:center;">
                    <div style="font-size:12px; color:#718096;">Active Price Adjustment</div>
                    <div style="font-size:22px; font-weight:700; color:#d9534f;">{{ number_format((float)$account->price_percentage, 2) }}%</div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.daraz.settings.update') }}">
            @csrf

            <div class="row">
                {{-- Left Column: Daraz API Credentials --}}
                <div class="col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading"><strong><i class="fa fa-key"></i> Daraz Seller API Credentials</strong></div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-sm-8 form-group">
                                    <label>Account Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $account->name) }}" required>
                                </div>
                                <div class="col-sm-4 form-group">
                                    <label>Country</label>
                                    <input type="text" name="country_code" class="form-control" value="{{ old('country_code', $account->country_code) }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Gateway URL</label>
                                <input type="url" name="gateway_url" class="form-control" value="{{ old('gateway_url', $account->gateway_url) }}" placeholder="https://api.daraz.com.bd/rest" required>
                                <small class="text-muted">Bangladesh: <code>https://api.daraz.com.bd/rest</code></small>
                            </div>

                            <div class="form-group">
                                <label>App Key</label>
                                <input type="text" name="app_key" class="form-control" value="{{ old('app_key', $account->app_key) }}" placeholder="Enter Daraz Open Platform App Key">
                            </div>

                            <div class="form-group">
                                <label>App Secret
                                    @if($account->app_secret)
                                        <span class="label label-success">Saved (encrypted)</span>
                                    @else
                                        <span class="label label-default">Not set</span>
                                    @endif
                                </label>
                                <input type="password" name="app_secret" class="form-control" autocomplete="new-password" placeholder="Leave blank to keep existing secret">
                            </div>

                            <div class="form-group">
                                <label>Access Token
                                    @if($account->access_token)
                                        <span class="label label-success">Saved</span>
                                        @if($account->token_expires_at)
                                            <small class="text-muted">(expires {{ $account->token_expires_at->format('Y-m-d H:i') }})</small>
                                        @endif
                                    @else
                                        <span class="label label-warning">Not set</span>
                                    @endif
                                </label>
                                <input type="password" name="access_token" class="form-control" autocomplete="new-password" placeholder="Leave blank to keep existing token">
                            </div>

                            <div class="form-group">
                                <label>Refresh Token
                                    @if($account->refresh_token)
                                        <span class="label label-success">Saved</span>
                                    @endif
                                </label>
                                <input type="password" name="refresh_token" class="form-control" autocomplete="new-password" placeholder="Leave blank to keep existing refresh token">
                            </div>

                            <div class="form-group">
                                <label>OAuth Auth Code <small class="text-muted">(optional — paste code from Daraz redirect URL to generate Access &amp; Refresh Token on Save)</small></label>
                                <input type="text" name="auth_code" class="form-control" value="" placeholder="Paste one-time Daraz OAuth code here">
                                <small class="text-muted">
                                    Registered Callback URL: <code>{{ env('DARAZ_CALLBACK_URL', 'https://eurasiasupplies.com/api/callback') }}</code>
                                    &mdash; on production tokens save automatically; on localhost copy <code>code=...</code> from the redirect URL and paste above.
                                </small>
                            </div>
                        </div>
                    </div>

                    {{-- Azan Order API Credentials --}}
                    <div class="panel panel-default">
                        <div class="panel-heading"><strong><i class="fa fa-exchange"></i> Azan Wholesale Order API (Daraz Orders &rarr; Our Panel)</strong></div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label>Azan API Base URL</label>
                                <input type="url" name="azan_api_base_url" class="form-control" value="{{ old('azan_api_base_url', $account->azan_api_base_url) }}" placeholder="https://your-domain.com">
                                <small class="text-muted">Orders from Daraz will be posted to <code>{base_url}/api/orders/store</code>.</small>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 form-group">
                                    <label>Azan App ID (<code>X-APP-ID</code>)</label>
                                    <input type="text" name="azan_app_id" class="form-control" value="{{ old('azan_app_id', $account->azan_app_id) }}">
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Reseller Store ID</label>
                                    <input type="number" name="reseller_store_id" class="form-control" value="{{ old('reseller_store_id', $account->reseller_store_id) }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Azan Secret Key (<code>X-SECRET-KEY</code>)
                                    @if($account->azan_secret_key)
                                        <span class="label label-success">Saved (encrypted)</span>
                                    @else
                                        <span class="label label-default">Not set</span>
                                    @endif
                                </label>
                                <input type="password" name="azan_secret_key" class="form-control" autocomplete="new-password" placeholder="Leave blank to keep existing secret key">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Price Percentage & Live Preview + Defaults + Toggles --}}
                <div class="col-md-6">
                    <div class="panel panel-warning">
                        <div class="panel-heading"><strong><i class="fa fa-tags"></i> Daraz Price Percentage &amp; Live Formula Preview</strong></div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label>Price Adjustment Percentage (%) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="-90" max="500" id="darazPricePct" name="price_percentage"
                                           class="form-control" value="{{ old('price_percentage', $account->price_percentage) }}" required>
                                    <span class="input-group-addon">%</span>
                                </div>
                                <small class="text-muted">
                                    Positive value adds markup (e.g. <code>10</code> = +10%), negative value gives discount (e.g. <code>-5</code> = -5%).<br>
                                    <strong>MRP</strong> = <code>price_2 &times; (1 + %/100)</code> &nbsp;|&nbsp;
                                    <strong>Offer / Sell Price</strong> = <code>wholesale_price &times; (1 + %/100)</code> (when <code>wholesale_price &gt; 0</code> &amp; <code>&lt; price_2</code>).
                                </small>
                            </div>

                            {{-- Live Preview Calculator --}}
                            <div style="background:#fffaf0; border:1px solid #fbd38d; border-radius:6px; padding:12px; margin-top:10px;">
                                <div style="font-weight:700; margin-bottom:8px; color:#9c4221;"><i class="fa fa-money"></i> Live Price Calculator</div>
                                <div class="row">
                                    <div class="col-xs-6 form-group" style="margin-bottom:8px;">
                                        <label style="font-size:12px;">Sample <code>price_2</code> (MRP)</label>
                                        <input type="number" id="samplePrice2" class="form-control input-sm" value="1000" min="0" step="1">
                                    </div>
                                    <div class="col-xs-6 form-group" style="margin-bottom:8px;">
                                        <label style="font-size:12px;">Sample <code>wholesale_price</code> (Offer)</label>
                                        <input type="number" id="sampleOffer2" class="form-control input-sm" value="850" min="0" step="1">
                                    </div>
                                </div>
                                <div class="row" style="margin-top:6px;">
                                    <div class="col-xs-6">
                                        <span style="font-size:12px; color:#718096;">Daraz MRP (<code>price</code>):</span><br>
                                        <strong id="previewMrp" style="font-size:16px; color:#2d3748;">1,100.00</strong>
                                    </div>
                                    <div class="col-xs-6">
                                        <span style="font-size:12px; color:#718096;">Daraz Sell (<code>special_price</code>):</span><br>
                                        <strong id="previewSell" style="font-size:16px; color:#2f855a;">935.00</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Package & Category Defaults --}}
                    <div class="panel panel-default">
                        <div class="panel-heading"><strong><i class="fa fa-cube"></i> Default Category &amp; Package Dimensions</strong></div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label>Default Daraz Category ID <small class="text-muted">(fallback if local category is unmapped)</small></label>
                                <input type="number" name="default_daraz_category_id" class="form-control" value="{{ old('default_daraz_category_id', $account->default_category_id) }}" placeholder="e.g. 10000123">
                            </div>
                            <div class="row">
                                <div class="col-xs-6 col-sm-3 form-group">
                                    <label>Weight (kg)</label>
                                    <input type="number" step="0.01" name="default_package_weight" class="form-control" value="{{ old('default_package_weight', $account->default_package_weight) }}" required>
                                </div>
                                <div class="col-xs-6 col-sm-3 form-group">
                                    <label>Length (cm)</label>
                                    <input type="number" step="0.1" name="default_package_length" class="form-control" value="{{ old('default_package_length', $account->default_package_length) }}" required>
                                </div>
                                <div class="col-xs-6 col-sm-3 form-group">
                                    <label>Width (cm)</label>
                                    <input type="number" step="0.1" name="default_package_width" class="form-control" value="{{ old('default_package_width', $account->default_package_width) }}" required>
                                </div>
                                <div class="col-xs-6 col-sm-3 form-group">
                                    <label>Height (cm)</label>
                                    <input type="number" step="0.1" name="default_package_height" class="form-control" value="{{ old('default_package_height', $account->default_package_height) }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sync Toggles --}}
                    <div class="panel panel-default">
                        <div class="panel-heading"><strong><i class="fa fa-sliders"></i> Automation &amp; Sync Toggles</strong></div>
                        <div class="panel-body">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $account->is_active) ? 'checked' : '' }}>
                                    <strong>Enable Daraz Integration</strong> (master switch)
                                </label>
                            </div>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="auto_sync_stock" value="1" {{ old('auto_sync_stock', $account->auto_sync_stock) ? 'checked' : '' }}>
                                    Auto-sync stock changes (Warehouse 1 &rarr; Daraz)
                                </label>
                            </div>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="auto_sync_price" value="1" {{ old('auto_sync_price', $account->auto_sync_price) ? 'checked' : '' }}>
                                    Auto-sync price &amp; product updates (<code>price_2</code>, <code>offer_price_2</code>, title, status &rarr; Daraz)
                                </label>
                            </div>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="auto_sync_orders" value="1" {{ old('auto_sync_orders', $account->auto_sync_orders) ? 'checked' : '' }}>
                                    Auto-pull Daraz orders every 5 minutes &amp; forward to Azan Order API
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @can('daraz-manage')
            <div style="text-align:right; margin-top:10px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fa fa-save"></i> Save Daraz Settings
                </button>
            </div>
            @endcan
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    function updatePreview() {
        var pct = parseFloat(document.getElementById('darazPricePct').value) || 0;
        var p2 = parseFloat(document.getElementById('samplePrice2').value) || 0;
        var o2 = parseFloat(document.getElementById('sampleOffer2').value) || 0;
        var mult = 1 + (pct / 100);
        var mrp = Math.max(0, Math.round(p2 * mult * 100) / 100);
        var sell = (o2 > 0 && o2 < p2) ? Math.min(mrp, Math.max(0, Math.round(o2 * mult * 100) / 100)) : null;

        document.getElementById('previewMrp').textContent = mrp.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        document.getElementById('previewSell').textContent = sell !== null
            ? sell.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})
            : 'N/A (no offer)';
    }
    ['darazPricePct', 'samplePrice2', 'sampleOffer2'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('input', updatePreview);
    });
    updatePreview();
})();
</script>
@endpush
