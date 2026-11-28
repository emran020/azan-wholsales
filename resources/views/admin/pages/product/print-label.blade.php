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
            font-size: 18px;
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
            font-size: 16px;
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
            font-size: 23px;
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
            font-size: 18px;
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
            <p>Importer & Distributor</p>
            <h1>Azan Wholesale</h1>
            <p>48 North Road, Dhanmondi, Dhaka</p>
        </div>

        <div class="logo-box">
            <img src="{{ asset('admin/images/bsti.png') }}" alt="">
            <h2 class="text-align:center">BDS:1858</h2>
        </div>

    </div>

    <div class="divider"></div>

    <!-- Product -->
    <div class="product-wrapper">
        <div class="product-name">
            {{ $data['product']->name }}
        </div>
        <div class="price-row">
            <div class="price">
                MRP TK:
                {{  number_format($data['product']->productPrice->price_2) }}
            </div>
            <div class="date-box">
               <p style="{{ $data['product']->product_created_date == 0 ? 'display: none;' : '' }}">MFG:
                   {{ !empty($data['product']->product_created_date)
                       ? \Carbon\Carbon::parse($data['product']->product_created_date)->format('m/y')
                       : '' }}</p>
                <p style="{{ $data['product']->product_exp_date == 0 ? 'display: none;' : '' }}">EXP:
                    {{ !empty($data['product']->product_exp_date)
                        ? \Carbon\Carbon::parse($data['product']->product_exp_date)->format('m/y')
                        : '' }}</p>
            </div>
        </div>
    </div>

    <!-- Barcode -->
    <div class="barcode-box">
        {!! $data['berCode'] !!}
    </div>
    <div class="barcode-number" >
        {{ $data['product']->sku }}
    </div>
</div>
<script>
    window.onload = function () {
        window.print();
    };
</script>
</body>
</html>
