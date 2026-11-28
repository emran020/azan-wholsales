<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<div id="wrap">
    <div class="text-center" style="margin-bottom:20px;">
        <img src="{{ media_url($result->warehouse->photo) }}" alt="{{ $result->warehouse->name }}">
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">

            <tbody>
                <tr>
                    <td width="30%">Date</td>
                    <td width="70%">{{ $result->order_date }}</td>
                </tr>
                {{-- <tr>
                <td>Delivery Reference No</td>
                <td>{{ $result->reference_no }}</td>
            </tr> --}}
                <tr>
                    <td>Sale Reference No</td>
                    <td>{{ $result->reference_no }}</td>
                </tr>
                <tr>
                    <td>Customer</td>
                    <td>{{ $result->name }}</td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td>{{ $result->address }} Tell:{{ $result->phone }} Email:{{ $result->email }} </td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>{{ $result->status }}</td>
                </tr>
                {{-- <tr>
                    <td></td>
                    <td></td>
                </tr> --}}
            </tbody>

        </table>
    </div>
    <h3></h3>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">

            <thead>
                <tr>
                    <th style="text-align:center; vertical-align:middle;">No</th>
                    <th style="vertical-align:middle;">Description</th>
                    <th style="text-align:center; vertical-align:middle;">Quantity</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($result->order_items as $item)
                    <tr>
                        <td style="text-align:center; width:40px; vertical-align:middle;"> {{ $loop->iteration }}</td>
                        <td style="vertical-align:middle;">{{ $item->product_name }}</td>
                        <td style="width: 150px; text-align:center; vertical-align:middle;">{{ $item->quantity }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="clearfix"></div>
    <div class="row">
        <div class="col-xs-3">
            <p>Prepared by: {{ $result->user ? ucfirst($result->user->name) : '' }}</p>
            <p style="height:80px;"> </p>
            <hr>
            <p>Stamp & Signature</p>
        </div>
        <div class="col-xs-3">
            <p>Delivered by:
                @if ($result->product_delivery)
                {{ $result->product_delivery->user ? ucfirst($result->product_delivery->user->name) : '' }}
                @endif
            </p>
            <p style="height:80px;">&nbsp;</p>
            <hr>
            <p>Stamp & Signature</p>
        </div>
        <div class="col-xs-3 pull-right">
            <p>Received by: </p>
            <p style="height:80px;">&nbsp;</p>
            <hr>
            <p>Stamp & Signature</p>
        </div>
    </div>
</div>
