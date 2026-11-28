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
                            {{ ucfirst($result->name) }}</h2>
                        {{ $result->address }}
                        @if ($result->district)
                            <br>{{ $result->district->district_name }}
                        @endif
                        <p>Tel: {{ $result->phone }}
                            Email:{{ $result->email }}</p>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="col-xs-4">
                    <div class="col-xs-2"><i class="fa fa-3x fa-building-o padding010 text-muted"></i></div>
                    @if ($result->warehouse)
                        <div class="col-xs-10">
                            <h2 class="">{{ ucfirst($result->warehouse->name) }}</h2>
                            Email: {{ $result->warehouse->email }}
                            Tel: {{ $result->warehouse->phone }}
                            Address:{!! $result->warehouse->address !!}
                            <br>
                        </div>
                    @endif

                    <div class="clearfix"></div>
                </div>

                <div class="col-xs-4 border-right">
                    <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i></div>
                    <div class="col-xs-10">
                        <h2 class=""> {{ ucfirst($result->product_delivery->user->name) }}</h2>
                        Tel:{{ $result->product_delivery->user->phone }} <br>
                        Email: {{ $result->product_delivery->user->email }}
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
                            <th style="padding-right:20px;">Sale Price</th>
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
                            <td style="text-align:right; padding-right:10px;">{{ $result->total_amount }}</td>
                        </tr>


                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
                            <td style="text-align:right; padding-right:10px;">
                                <strong> - &nbsp;</strong>{{ $result->order_discount }}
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
                                {{ $result->shipping_charge }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                            </td>
                            <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                {{ $result->grand_total }}

                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; font-weight:bold;">Paid (BDT)
                            </td>
                            <td style="text-align:right; font-weight:bold;">
                                {{ $result->paid }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; font-weight:bold;">Balance (BDT)
                            </td>
                            <td style="text-align:right; font-weight:bold;">
                                {{ $result->grand_total - $result->paid }}</td>
                        </tr>

                    </tfoot>
                </table>
            </div>

            <div class="row">
                <div class="col-xs-6">
                    @can('status')
                        <form action="{{ route('admin.delivery.status', $result->product_delivery->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <div class="col-md-5">
                                    <select name="delivery_status" id="delivery_status"
                                        onChange="getReasonStatus('delivery_status', 'reason_status')" class="form-control"
                                        required>
                                        <option value=""> Select Status </option>
                                        <option value="1"> Pending </option>
                                        <option value="2"> Delivered </option>
                                        <option value="3"> Partial </option>
                                        <option value="0"> Cancel </option>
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
                    @endcan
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

            ht += `<option value="Not available at location">Not available at location</option>`;
            ht +=
                `<option value="Not arriving on time at the office address">Not arriving on time at the office address</option>`;
            ht += `<option value="Call not received by the customer">Call not received by the customer</option>`;
            ht += `<option value="Due to product selection suddenly">Due to product selection suddenly</option>`;
            ht += `<option value="Customer goes outside Dhaka">Customer goes outside Dhaka</option>`;
            ht += `<option value="Reason for address change">Reason for address change</option>`;
            ht += `	<option value="Redx Entry">Redx Entry</option>`;
            // console.log(value);
            $('#' + reason_status + '').show();

            $('#' + reason_status + '').html(ht);
        } else if (delivery_status == '2') {


            $('#' + reason_status + '').hide();


        }

    }
</script>
