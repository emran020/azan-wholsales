<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<style>
    body {
        padding: 25px 15px !important;
    }
</style>
<div>
    <div class="row">
        <div class="col-lg-12">

            <!-- Compact Header -->
            <table style="width: 100%; margin-bottom: 8px; border-collapse: collapse;">
                <tr>
                    <td style="width: 55%; vertical-align: top;">
                        @if ($quotation_details->warehouse && $quotation_details->warehouse->photo)
                            <img src="{{ media_url($quotation_details->warehouse->photo) }}"
                                 alt="{{ $quotation_details->warehouse->name }}"
                                 style="max-height: 40px; margin-bottom: 4px;">
                        @endif
                        <div style="font-size: 13px; font-weight: bold; color: #222;">
                            {{ ucfirst($quotation_details->warehouse->name ?? '') }}
                        </div>
                        <div style="font-size: 10px; color: #555; line-height: 1.3;">
                            {{ $quotation_details->warehouse->address ?? '' }}
                            @if(!empty($quotation_details->warehouse->phone))<br>Tel: {{ $quotation_details->warehouse->phone }} @endif
                            @if(!empty($quotation_details->warehouse->email)) | Email: {{ $quotation_details->warehouse->email }} @endif
                        </div>
                    </td>
                    <td style="width: 45%; vertical-align: top; text-align: right;">
                        <div style="font-size: 18px; font-weight: bold; color: #333; letter-spacing: 0.5px; margin-bottom: 2px;">
                            QUOTATION
                        </div>
                        <div style="font-size: 11px; line-height: 1.35; color: #333;">
                            <strong>Reference:</strong> {{ $quotation_details->reference_no ?? ('QUO-' . $quotation_details->id) }}<br>
                            <strong>Date:</strong> {{ $quotation_details->quotation_date ?? date('d M Y', strtotime($quotation_details->created_at)) }}
                        </div>
                        <div class="order_barcodes" style="margin-top: 4px;">
                            @php
                                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                                $barCodeStr = $quotation_details->reference_no ?: ('QUO-' . date('Ymd', strtotime($quotation_details->created_at)) . '-' . $quotation_details->id);
                            @endphp
                            <div style="display: inline-block; text-align: right;">
                                {!! $generator->getBarcode($barCodeStr, $generator::TYPE_CODE_128, 1, 28) !!}
                                <div style="font-size: 8px; color: #777; margin-top: 1px;">{{ $barCodeStr }}</div>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Compact To / From Box -->
            <table style="width: 100%; margin-bottom: 10px; border-collapse: collapse; background: #fbfbfb; border: 1px solid #e0e0e0;">
                <tr>
                    <td style="width: 50%; padding: 6px 10px; vertical-align: top; border-right: 1px solid #e0e0e0;">
                        <div style="font-size: 10px; font-weight: bold; color: #777; text-transform: uppercase; margin-bottom: 2px;">
                            Quotation To:
                        </div>
                        @if ($quotation_details->customer_id)
                            <div style="font-size: 12px; font-weight: bold; color: #111; margin-bottom: 2px;">
                                {{ ucfirst($quotation_details->name) }}
                            </div>
                            <div style="font-size: 10px; color: #444; line-height: 1.35;">
                                @if($quotation_details->address){{ $quotation_details->address }}<br>@endif
                                @if($quotation_details->phone)Phone: {{ $quotation_details->phone }}<br>@endif
                                @if($quotation_details->email)Email: {{ $quotation_details->email }}@endif
                            </div>
                        @else
                            <div style="font-size: 12px; font-weight: bold; color: #111; margin-bottom: 2px;">
                                {{ ucfirst($quotation_details->supplier->name ?? '') }}
                            </div>
                            <div style="font-size: 10px; color: #444; line-height: 1.35;">
                                @if($quotation_details->supplier && $quotation_details->supplier->address){{ $quotation_details->supplier->address }}, {{ $quotation_details->supplier->city }}<br>@endif
                                @if($quotation_details->supplier && $quotation_details->supplier->phone)Phone: {{ $quotation_details->supplier->phone }}<br>@endif
                                @if($quotation_details->supplier && $quotation_details->supplier->email)Email: {{ $quotation_details->supplier->email }}@endif
                            </div>
                        @endif
                    </td>
                    <td style="width: 50%; padding: 6px 10px; vertical-align: top;">
                        <div style="font-size: 10px; font-weight: bold; color: #777; text-transform: uppercase; margin-bottom: 2px;">
                            From (Biller):
                        </div>
                        <div style="font-size: 12px; font-weight: bold; color: #111; margin-bottom: 2px;">
                            {{ ucfirst($quotation_details->biller->name ?? 'Admin') }}
                        </div>
                        <div style="font-size: 10px; color: #444; line-height: 1.35;">
                            @if($quotation_details->biller && $quotation_details->biller->email)Email: {{ $quotation_details->biller->email }}<br>@endif
                            Branch / Warehouse: {{ $quotation_details->warehouse->name ?? 'Main Warehouse' }}
                        </div>
                    </td>
                </tr>
            </table>

            <div class="col-lg-12">
				<div class="table-responsive">
                <table class="table table-bordered table-hover table-striped print-table order-table" style="margin-top: 15px;">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th style="padding-right:20px;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($quotation_details->quotation_items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->product_sku }} - {{ $item->product->name }}
                            </td>
                            <td class="text-right">
                                {{ $item->quantity }}
                            </td>
                            <td class="text-right">
                                {{ $item->unit_price }}
                            </td>
                            <td class="text-right">
                                {{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>
                    @empty
                    @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px;">Total
                                (BDT)
                            </td>
                            <td style="text-align:right; padding-right:10px;">
                                {{ $quotation_details->total_amount }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px; font-weight:bold;">
                                Total Amount (BDT)
                            </td>
                            <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                {{ $quotation_details->total_amount }}</td>
                        </tr>
                    </tfoot>
                </table>
				</div>
				</div>
            <div class="clearfix"></div>


            @if(!empty($quotation_details->note))
            <div class="col-xs-12" style="margin-top: 5px;">
                <div class="well well-sm" style="margin-bottom: 10px; padding: 6px 10px;">
                    <p class="bold" style="margin: 0 0 3px 0; font-size: 11px;">Note:</p>
                    <div style="font-size: 10px;">{!! $quotation_details->note !!}</div>
                </div>
            </div>
            @endif

            <table style="width: 100%; margin-top: 25px; border-collapse: collapse;">
                <tr>
                    <td style="width: 40%; text-align: left; vertical-align: bottom;">
                        <p style="margin: 0 0 30px 0; font-size: 11px;">Seller: {{ ucfirst($quotation_details->biller->name ?? '') }}</p>
                        <div style="border-top: 1px solid #777; width: 160px; text-align: center; font-size: 10px; padding-top: 3px;">
                            Stamp & Sign
                        </div>
                    </td>
                    <td style="width: 20%;"></td>
                    <td style="width: 40%; text-align: right; vertical-align: bottom;">
                        <p style="margin: 0 0 30px 0; font-size: 11px; text-align: right;">
                            @if ($quotation_details->customer_id)
                                Customer: {{ ucfirst($quotation_details->name) }}
                            @else
                                Supplier: {{ ucfirst($quotation_details->supplier->name ?? '') }}
                            @endif
                        </p>
                        <div style="border-top: 1px solid #777; width: 160px; margin-left: auto; text-align: center; font-size: 10px; padding-top: 3px;">
                            Stamp & Sign
                        </div>
                    </td>
                </tr>
            </table>

        </div>
    </div>
</div>
