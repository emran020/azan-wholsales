@php
    $currentFeatures = array_map('intval', (array) old('feature_for', $selectedFeatures ?? []));
@endphp

<div class="brand-form-section">
    <div class="brand-section-header">
        <span class="brand-section-icon"><i class="fa fa-sliders"></i></span>
        <div>
            <h5 class="brand-section-title">Visibility &amp; Ordering</h5>
            <p class="brand-section-subtitle">Choose featured storefronts and display priority</p>
        </div>
    </div>

    <div class="brand-field-group">
        <label class="brand-label">Feature For</label>
        <div class="brand-feature-pills">
            @foreach ([1 => ['label' => 'Savers Pharma', 'icon' => 'fa-medkit'], 2 => ['label' => 'Eurasia', 'icon' => 'fa-globe'], 3 => ['label' => 'Azan', 'icon' => 'fa-shopping-bag']] as $value => $meta)
                @php
                    $isChecked = in_array($value, $currentFeatures, true);
                @endphp
                <label class="brand-feature-pill {{ $isChecked ? 'is-checked' : '' }}" for="{{ $featureForm }}_feature_for_{{ $value }}">
                    <input type="checkbox"
                        class="skip js-brand-feature-checkbox"
                        name="feature_for[]"
                        id="{{ $featureForm }}_feature_for_{{ $value }}"
                        value="{{ $value }}"
                        @checked($isChecked)>
                    <i class="fa {{ $meta['icon'] }} brand-pill-icon"></i>
                    <span>{{ $meta['label'] }}</span>
                </label>
            @endforeach
        </div>
        <small class="brand-help-text">Select multiple sites, or leave all unchecked for no feature placement.</small>
        @error('feature_for') <div class="brand-error-text">{{ $message }}</div> @enderror
        @error('feature_for.*') <div class="brand-error-text">{{ $message }}</div> @enderror
    </div>

    <div class="row" style="margin-top: 12px;">
        <div class="col-sm-6">
            <div class="brand-field-group" style="margin-bottom: 0;">
                <label class="brand-label" for="{{ $featureForm }}_showing_order_sa">Savers Order</label>
                <input type="number" min="0" name="showing_order_sa" id="{{ $featureForm }}_showing_order_sa"
                    class="form-control brand-input"
                    placeholder="e.g. 1"
                    value="{{ old('showing_order_sa', $showingOrderSa ?? null) }}">
                @error('showing_order_sa') <div class="brand-error-text">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-sm-6">
            <div class="brand-field-group" style="margin-bottom: 0;">
                <label class="brand-label" for="{{ $featureForm }}_showing_order_eur">Eurasia Order</label>
                <input type="number" min="0" name="showing_order_eur" id="{{ $featureForm }}_showing_order_eur"
                    class="form-control brand-input"
                    placeholder="e.g. 1"
                    value="{{ old('showing_order_eur', $showingOrderEur ?? null) }}">
                @error('showing_order_eur') <div class="brand-error-text">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
