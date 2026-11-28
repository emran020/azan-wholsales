@foreach ($brands as $item)
    @php
        // The logo accessor already returns an absolute S3 url once a brand
        // is migrated; only a legacy column value needs the app origin.
        $brandLogo = $item->logo;
        $brandLogoUrl = str_starts_with((string) $brandLogo, 'http')
            ? $brandLogo
            : (@App::make('url')->to('/') . $brandLogo);
    @endphp
    <button id="brand" type="button" value="" class="btn-prni brand" tabindex="-1"
        onclick="productByChange({{ $item->id }},2)">
        @if ($brandLogo)
            <img src="{{ $brandLogoUrl }}" class="img-rounded img-thumbnail">
        @else
            <img src="{{ asset('admin/images') }}/no_image.png" class="img-rounded img-thumbnail">
        @endif
        <span>{{ $item->brand_name }}</span>
    </button>
@endforeach
