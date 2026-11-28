<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Label</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>

        @page {
            size: {{ $label_width ?? 80 }}mm {{ $label_height ?? 50 }}mm;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: {{ $label_width ?? 80 }}mm;
            height: {{ $label_height ?? 50 }}mm;
            font-family: 'Roboto', sans-serif;
            background: #fff;
        }

        .label {
            width: 100%;
            height: 100%;
            padding: 1mm;
            overflow: hidden;
        }

        /* Header */
        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .company small {
            font-size: 8px;
            font-weight: 700;
        }

        .company h1 {
            font-size: {{ $data['product']['show_sku'] == null ? '25px' : '18px' }};
            font-weight: 700;
            line-height: 1;
        }

        .company p {
            font-size: 14px;
            margin-top: 0;
        }

        .logo-box {
            padding-right: 3px;
            text-align: right;
        }

        .logo-box img {
            width: 51px;
        }

        .logo-box h2 {
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            margin: 0;
            text-align: center;
        }

        .divider {
            border-top: 1px solid #000;
            margin: 1mm 0;
        }

        /* Product */
        .product-name {
            font-size: {{ $data['product']['show_sku'] == null ? '20px' : '16px' }};
            font-weight: 700;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 5px;
        }

        /* Price + Date */
        .price-row {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .price {
            font-size:
        {{ $data['product']['bangla'] == 1
            ? '20px'
            : ($data['product']['show_sku'] == null ? '25px' : '23px') }};
            font-weight: 700;
            margin-bottom: 3px;
        }

        .date-box {
            top: -6px;
            position: absolute;
            text-align: right;
            right: 4px;
        }

        .date-box p {
            font-size: {{ $data['product']['show_sku'] == null ? '21px' : '18px' }};
            line-height: 1;
            margin: 0;
        }

        .barcode-box svg {
            width: 100% !important;
            height: {{ $barcode_height ?? 8 }}mm !important;
        }

        .barcode-box {
            width: 290px;
            max-width: 290px;
            overflow: hidden;
        }

        .barcode-box svg {
            display: block;
        }

        .barcode-number {
            font-weight: 600;
            font-size: 14px;
            text-align: center;
            letter-spacing: 2px;
        }

        @media print {

            html,
            body {
                width: {{ $label_width ?? 80 }}mm;
                height: {{ $label_height ?? 50 }}mm;
                overflow: hidden;
            }

            body {
                margin: 0;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<div class="label">

    <!-- Header -->
    <div class="top-section" style="margin-top: 2mm">
        <div class="company">
            <p>{{ $data['product']['top_title'] ?? 'Importer & Distributor' }}</p>
            <h1>{{ $data['product']['warehouse'] ?? 'Azan Wholesale'}}</h1>
            <p>{{ $data['product']['address'] ?? '48 North Road Dhanmondi, Dhaka'}}</p>
        </div>

        <div class="logo-box" style="{{ $data['product']['bsti'] == 0 ? 'display: none;' : '' }}">
            <img src="{{ asset('admin/images/bsti.png') }}" alt="">
            <h2 style="{{ empty($data['product']['bds_no']) ? 'display: none;' : '' }}" class="text-align:center">BDS:{{ $data['product']['bds_no'] }}</h2>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Product -->
    <div class="product-wrapper">
        <div class="product-name">
            {{ $data['product']['name'] }}
        </div>
        <div class="price-row">
            <div class="price">
                @php
                    if(isset($data['product']['bangla'])) {
                        $priceLabel = "সর্বোচ্চ খুচরা মূল্য :";
                        $price = str_replace(
                            ['0','1','2','3','4','5','6','7','8','9'],
                            ['০','১','২','৩','৪','৫','৬','৭','৮','৯'],
                             number_format($data['product']['mrp'])
                        );
                    } else {
                        $priceLabel = "MRP TK:";
                        $price = number_format($data['product']['mrp']);
                    }
                @endphp
                {{$priceLabel}}
                {{  $price }}
            </div>
            <div class="date-box">
               <p style="{{ $data['product']['mfg_date'] == 0 ? 'display: none;' : '' }}">MFG:
                   {{ !empty($data['product']['mfg_date'])
                       ? \Carbon\Carbon::parse($data['product']['mfg_date'])->format('m/y')
                       : '' }}</p>
                <p style="{{ $data['product']['exp_date'] == 0 ? 'display: none;' : '' }}">EXP:
                    {{ !empty($data['product']['exp_date'])
                        ? \Carbon\Carbon::parse($data['product']['exp_date'])->format('m/y')
                        : '' }}</p>
            </div>
        </div>
    </div>


    <!-- Barcode -->
    @if(isset($data['product']['sku']) && !empty($data['product']['show_sku']))
        <div class="barcode-box">
            {!! $data['berCode'] !!}
        </div>
        <div class="barcode-number text-center" >
            {{ $data['product']['sku'] }}
        </div>
    @endif

    </div>
</body>
<script>
    window.onload = function () {
        window.print();
    };
</script>
</html>
