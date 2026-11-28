{{-- {{ $result }} --}}
<div class="box-content">
    <div class="row">
        <div class="col-lg-12">
            <div class="print-only col-xs-12">
                <img src="" alt="Rasel Mahmud- ES">
            </div>
            <div class="well well-sm">

                <div class="col-xs-4 border-right">

                    <div class="col-xs-2"><i class="fa fa-3x fa-user padding010 text-muted"></i></div>
                    <div class="col-xs-10">
                        <h2 class="">
                            {{ ucfirst($result->name) }}
                        </h2>
                        <p> Tel: {{ $result->phone }} <br>
                            Email: {{ $result->email }}
                            Address: {{ $result->address }},
                            @if ($result->area)
                                {{ $result->area->name }},
                            @endif
                            @if ($result->district)
                                {{ $result->district->district_name }},
                            @endif
                            {{-- {{ $result->customer ? $result->customer->customer_address->zip : ' ' }} --}}
                        </p>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="col-xs-4 border-right">

                    <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i></div>
                    <div class="col-xs-10">
                        @if ($result->warehouse)
                            <div class="col-xs-10">
                                <h2 class="">{{ ucfirst($result->warehouse->name) }}</h2>
                                Email: {{ $result->warehouse->email }}
                                Tel: {{ $result->warehouse->phone }}
                                Address: {!! $result->warehouse->address !!}
                                <br>
                            </div>
                        @endif
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="col-xs-4 border-left">
                    <div class="col-xs-2"><i class="fa fa-3x fas fa-truck padding010 text-muted"></i></div>
                    <div class="col-xs-10">
                        {{-- <span>Order Number: </span> --}}
                        <h2 class="">
                            @php
                                $extrastr = $result->id;
                                
                                if (strlen($result->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                                }
                                
                            @endphp
                            ORD-{{ date('Ymd', strtotime($result->order_date)) . '-' . $extrastr . $result->id }}</h2>


                        <p></p>Order Date: {{ $result->order_date }}


                    </div>
                    <div class="clearfix"></div>

                </div>


                <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
            <div class="clearfix"></div>

            <div class="clearfix"></div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped print-table order-table">

                    <thead>

                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th style="padding-right:20px;">Unit Price</th>
                            <th style="padding-right:20px;">Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @php
                            $grand_total = null;
                        @endphp
                        @foreach ($result->order_items as $item)
                            <tr>
                                <td style="text-align:center; width:40px; vertical-align:middle;">
                                    {{ $loop->iteration }}</td>
                                <td style="vertical-align:middle;">
                                    {{ $item->product_name }}
                                    <br>
                                    <small> SKU: {{ $item->product_sku }} </small>
                                </td>
                                <td style="width: 100px; text-align:center; vertical-align:middle;">
                                    {{ $item->quantity }}</td>
                                <td style="text-align:right; width:120px; padding-right:10px;">
                                    {{ $item->price }} </td>
                                <td style="text-align:right; width:120px; padding-right:10px;">
                                    @php
                                        $sub_total = $item->quantity * $item->price;
                                        $grand_total += $sub_total;
                                    @endphp
                                    {{ $sub_total }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px;">Total (BDT)
                            </td>
                            <td style="text-align:right; padding-right:10px;">{{ $grand_total }}</td>
                        </tr>


                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
                            <td style="text-align:right; padding-right:10px;">
                                @php
                                    $unit_discount = $result->order_discount;
                                @endphp
                                {{ $unit_discount }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                            <td style="text-align:right; padding-right:10px;">
                                @php
                                    $tax = $result->taxes_value;
                                @endphp
                                {{ $tax }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
                            <td style="text-align:right; padding-right:10px;">
                                @php
                                    $shipping = $result->shipping_charge;
                                @endphp
                                {{ $shipping }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                            </td>
                            <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                @php
                                    $total = $grand_total + $tax + $shipping - $unit_discount;
                                @endphp
                                {{ $total }}

                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; font-weight:bold;">Paid (BDT)
                            </td>
                            <td style="text-align:right; font-weight:bold;">
                                @php
                                    $paid = $result->paid;
                                @endphp
                                {{ $paid }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; font-weight:bold;">Balance (BDT)
                            </td>
                            <td style="text-align:right; font-weight:bold;">{{ $total - $paid }}</td>
                        </tr>

                    </tfoot>
                </table>
            </div>

            <div class="row">
                <div class="col-xs-6">
                    @if ($result->product_delivery->delivery_status == 1)
                        <form action="{{ route('admin.deliveryman.status', $result->product_delivery->id) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <div class="col-md-5">
                                    <select name="delivery_status" id="delivery_status"
                                        onChange="getReasonStatus('delivery_status', 'reason_status')"
                                        class="form-control" required>
                                        <option value="">Select Status </option>
                                        <option value="2">Delivered </option>
                                        <option value="3">Partial </option>
                                        <option value="0">Cancel </option>
                                    </select>

                                </div>
                                <div class="col-md-7">
                                    <select name="reason_status" id="reason_status" class="form-control"
                                        style="display: none">
                                        <option value="">Select Reason </option>
                                    </select>
                                </div>

                            </div>
                            <br>
                            <input type="submit" value="Submit" class="btn btn-info">
                        </form>
                    @endif
                </div>

                <div class="col-xs-6">
                    <div class="well well-sm">
                        <p>Created by: {{ $result->product_delivery->admin_user->name }} </p>
                        <p>Date: {{ $result->product_delivery->admin_user->created_at }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
<script>
    function getReasonStatus(delivery_status, reason_status) {

        var delivery_status = $('#' + delivery_status + '').val();
        // console.log(delivery_status);
        if (delivery_status == '0' || delivery_status == '3') {

            var ht = `<option value="">Selecet Reason</option>`;

            ht +=
                `<option value="Customer is not available at this time">Customer is not available at this time</option>`;
            ht += `<option value="Customer Unsatisfy">Customer Unsatisfy</option>`;
            ht += `<option value="C">C</option>`;
            ht += `<option value="D">D</option>`;
            // console.log(value);
            $('#' + reason_status + '').show();

            $('#' + reason_status + '').html(ht);
        } else if (delivery_status == '2') {


            $('#' + reason_status + '').hide();


        }

    }
</script>
