<div class="text-center" style="float: left;">
  @if ($purchase_return_details->purchase_id)
    @php
        $extrastr = $purchase_return_details->purchase_id;
        if (strlen($purchase_return_details->purchase_id) < 6) {
            $extrastr = substr('000000', 0, floor(6 - strlen($purchase_return_details->purchase_id)));
        } @endphp
    <strong>PRS-{{ date('Ymd', strtotime($purchase_return_details->purchase_id)) . '-' . $extrastr . $purchase_return_details->purchase_id }}</strong>
    @endif
</div>
<div class="text-center" style="margin-bottom:20px;">
    <img src="{{ media_url($purchase_return_details->warehouse->photo) }}"
        alt="{{ $purchase_return_details->warehouse->name }}">
</div>
<div class="well well-sm">
    <div class="row bold">
        <div class="col-xs-4">Date: {{ $purchase_return_details->purchase_return_date }} <br>Reference:</div>
        <div class="col-xs-6 pull-right text-right">
            @php
                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
            @endphp
            <div class="row" style="display: flex; align-items: center;">
                <div class="col-xs-5">{!! $generator->getBarcode(
                    'ORD-' . date('Ymd', strtotime($purchase_return_details->created_at)) . '-' . $purchase_return_details->id,
                    $generator::TYPE_CODE_128,
                    1,
                    50,
                ) !!}</div>
                <div class="col-xs-5">{!! QrCode::size(100)->generate(route('admin.purchase-return.show', $purchase_return_details->id)) !!}</div>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="clearfix"></div>
</div>
<div class="row">
    <h4 style="margin-bottom:10px; font-weight:bold; text-align: center;">Return Products Details</h4>
    <div class="col-xs-6">
        <h3 style="margin-top:10px;">
            {{ ucfirst($purchase_return_details->warehouse->name) }}
        </h3>
        <p>Email: {{ $purchase_return_details->warehouse->email }}</p>
        <p>Tel: {{ $purchase_return_details->warehouse->phone }}</p>
        <p>Address: {{ $purchase_return_details->warehouse->address }}&nbsp;</p>
        <p><br></p>
    </div>
    <div class="col-xs-6">
        <p style="margin-bottom:0px; font-weight:bold">Supplier:</p>
        <h3 style="margin-top:10px;">
            {{ ucfirst($purchase_return_details->supplier->name ?? "N/A") }}
        </h3>
        <p>Email: {{ $purchase_return_details->supplier->email ?? "N/A" }}</p>
        <p>Tel: {{ $purchase_return_details->supplier->phone ?? "N/A" }}</p>
        <p>Address: {{ $purchase_return_details->supplier->address ?? "N/A" }}&nbsp;</p>
        <p><br></p>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped order-table">
        <thead>
            <tr>
                <th class="text-right">No.</th>
                <th class="text-right">Description</th>
                <th class="text-right">Cost Price</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Quantity</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalItemQuantity = 0;
            @endphp
            @forelse ($purchase_return_details->purchase_return_item as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        {{ $item->product->name }}<br>
                        <small> SKU: {{ $item->product->sku }} </small>
                    </td>
                    <td class="text-center">{{ $item->product->cost_price }}</td>
                    <td class="text-center">{{ $item->purchase_cost }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">
                        {{ $item->purchase_cost * $item->quantity }}
                    </td>
                </tr>
                @php
                    $totalItemQuantity += $item->quantity;
                @endphp
            @empty
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" style="text-align:right; font-weight:bold;">Total: </td>
                <td></td>
                <td></td>
                <td style="text-align:right; font-weight:bold;">{{ $totalItemQuantity }}</td>
                <td style="text-align:right; font-weight:bold;">{{ $purchase_return_details->total_amount }}</td>
            </tr>
        </tfoot>
    </table>
</div>
<div class="row">
    <div class="col-xs-12">
    </div>
    <div class="col-xs-4 pull-left">
        <p>Created by: {{ $purchase_return_details->user->name ?? 'N/A' }} </p>
        <p>Updated by: {{ $purchase_return_details->user->name ?? 'N/A' }} </p>
        <p>&nbsp;</p>
        <hr>
        <p>Stamp &amp; Signature</p>
    </div>
    <div class="col-xs-4 col-xs-offset-1 pull-right">
        <p>Received by: </p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <hr>
        <p>Stamp &amp; Signature</p>
    </div>
</div>
<div class="buttons">
    <div class="btn-group btn-group-justified">
        <div class="btn-group">
            <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title=""
                data-original-title="Email">
                <i class="fa fa-envelope-o"></i>
                <span class="hidden-sm hidden-xs">Email</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="" class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>

        {{-- <div class="btn-group">
            <a href="" class="tip btn btn-warning sledit"
                title="" data-original-title="Edit">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div> --}}

        @can('purchase-return-delete')
            <div class="btn-group">
                <a href="#" class="tip btn btn-danger"
                    title=""onclick="var result =confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $purchase_return_details->id }}').submit();}"
                    data-original-title="<b>Delete</b>">
                    <i class="fa fa-trash-o"></i>
                    <span class="hidden-sm hidden-xs">Delete</span>
                </a>
                <form method="POST" id="delete-form-{{ $purchase_return_details->id }}"
                    action="{{ route('admin.purchase-return.destroy', [$purchase_return_details->id]) }}">
                    {{ csrf_field() }}
                    <input type="hidden" name="_method" value="DELETE">
                </form>
            </div>
        @endcan
    </div>
</div>
</div>

<style>
    @media print {
        .modal-header h4 {
            display: none;
        }

        .table-footer {
            font-weight: bold;
            background-color: #f8f9fa !important;
            display: table-row !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td,
        table th {
            border: 1px solid #000;
            padding: 5px;
        }
    }
</style>
