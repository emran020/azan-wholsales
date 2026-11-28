<div class="modal-content">
    <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">×</span>
    </button>
        <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
            onclick="window.print();">
            <i class="fa fa-print"></i> Print </button>
        <div class="text-center" style="margin-bottom:20px;">
            @if ($result->warehouse)
                <img src="{{ media_url($result->warehouse->photo) }}"
                    alt="{{ $result->warehouse->name }}">
            @endif
        </div>
        <div class="well well-sm">
            <div class="row bold">
                <div class="col-xs-5">
                    <p class="bold">
                        Adjustment ID: @php
                          $extrastr = $result->id;

                          if (strlen($result->id) < 6) {
                              $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                          }

                        @endphp

                        AD-{{ date('Ymd', strtotime($result->date)) . '-' . $extrastr . $result->id }}<br>
                        Date: {{ date('d-m-Y, h:i A', strtotime($result->date)) }}<br>
                        Reference: {{ $result->reference_no }}<br>
                    </p>
                </div>
                <div class="col-xs-7 text-right order_barcodes">
                    @php
                        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        $extrastr = $result->id;
                        if (strlen($result->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                        }
                    @endphp
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-xs-5">
                            {!! $generator->getBarcode(
                                'ORD-' . date('Ymd', strtotime($result->created_at)) . '-' . $extrastr . $result->id,
                                $generator::TYPE_CODE_128,
                                1,
                                50,
                            ) !!}
                        </div>
                        <div class="col-xs-5">
                            {!! QrCode::size(100)->generate(route('admin.quantity_adjustments.show', $result->id)) !!}
                        </div>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped print-table order-table">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Description</th>
                        <th>Available Quantity</th>
                        <th>Type</th>
                        <th>Changble Quantity</th>
                    </tr>

                </thead>

                <tbody>
                    @forelse ($result->adjustment_items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="vertical-align:middle;">
                                {{ $item->product ? $item->product->sku : ''  }}-{{ $item->product ? $item->product->name : '' }}
                            </td>
                            <td>
                                @php
                                    $product_quantity = \App\Models\ProductPrice::where('product_id', $item->product_id)
                                        ->where('warehouse_id', $item->warehouse_id)
                                        ->pluck('quantity')
                                        ->first();
                                @endphp
                                {{ $product_quantity }}
                            </td>
                            <td style="width: 80px; text-align:center; vertical-align:middle;">{{ $item->type }}</td>
                            <td style="width: 80px; text-align:center; vertical-align:middle;">{{ $item->quantity }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td>No Product Fund!!!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="row">
            <div class="col-xs-7">
            </div>

            <div class="col-xs-5 pull-right">
                <div class="well well-sm">
                    <p>
                        Created by: {{ $result->user->name }} <br>
                        Date:{{ $result->created_at }} </p>
                </div>
            </div>
        </div>
    </div>
</div>
