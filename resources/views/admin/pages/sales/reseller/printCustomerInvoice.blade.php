<style type="text/css">
    .discount_div {

        background: url("{{ asset('admin') }}/images/pdf/discount-background.png");

        width: 421px;

        height: 95px;

        text-align: center;

    }

    .note_div {

        box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;

    }
</style>
<?php

?>

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ 'Print Sales Invoice' }}</title>
    <link rel="shortcut icon" href="{{ asset('admin') }}/images/pdf/favicon.ico" />
    <style type="text/css">
        .addressHead {
            text-align: right !important;
        }
    </style>
</head>

	<body onload="window.print();">

        <link href="{{ asset('admin') }}/styles/pdf/invoice.css" rel="stylesheet" type="text/css" />
		@php 
            $_store = null;
            if ($data->reseller_store_id) {
                $_store = $data->resellerStore;
            } elseif ($data->reseller_id) {
                $_store = optional($data->reseller)->resellerStores;
            }
        @endphp
		<table class="borderLt borderRb" width="950" align="center" border="0" cellspacing="0"
			cellpadding="5">
			<tr>
				<td align="center">
					<table class="bodyTable" cellpadding="0" cellspacing="0" width="100%">
						<tr style="background:#CBCBCB;">
							<td align="left">
								<h1 style="margin-top: 10px;margin-left: 20px;">
									<a href="" class="ComName">
									@if ($_store)
								<img
								src="{{ $_store->logo ? $_store->logo : asset('images/no-image.png') }}"
								alt="{{ $_store->store_name ?? 'No Logo' }}"
								style="max-width: 100px; max-height: 65px;">

									@endif
									</a>
								</h1>
							</td>
							<td align="right" style="padding-right:10px">
								<h3 class="addressHead"><b style="font-size:18px;font-weight:800;">
											{{ $_store->store_name ?? '' }}
									</b><br />
								</h3>

								<h3 class="addressHead" style="line-height:16px;">
									<br />{{ $_store->store_phone ?? '' }}
									<br />{{ $_store->email ?? '' }}
									{{-- <br />{{ $primaryAddress?->address ?? '' }} <br/>{{ $primaryAddress?->district?->district_name ?? '' }} --}}
								</h3>

							</td>
						</tr>
						<tr>
							<td colspan="2"><br /><br /></td>
						</tr>
						<tr>

							<td align="left" valign="top" width="50%">
								<table width="95%" border="0" cellpadding="0" cellspacing="0">
									<tr>
										<td class="borderLt borderR padding15x10 tableHead">Billing Address</td>
									</tr>
									<tr>
										<td class="borderLt borderRb padding15x10"><br />
											{{ ucfirst($data->billing_name?$data->billing_name : $data->name) }} <br />
											Address:{{ $data->billing_address? $data->billing_address : $data->address}}<br />
											{{ $data->area ? ucfirst($data->billing_area->name) : '' }}<br />
											{{ $data->district ? ucfirst($data->billing_district->district_name) : '' }}
											<br />
											Phone:{{ $data->phone }}
										</td>
									</tr>
								</table>
							</td>

							<td align="right" valign="top" width="50%">
								<table width="95%" border="0" cellpadding="0" cellspacing="0">
									<tr>
										<td class="borderLt borderR padding15x10 tableHead">Shipping Address:
										</td>
									</tr>
									<tr>
										<td class="borderLt borderRb padding15x10"><br />
											{{ ucfirst($data->name) }} <br />
											Address: @if ($data->address)
												{{ $data->address }},
											@endif
											@if ($data->area)
												{{ $data->area->name }},
											@endif
											<br />
											@if ($data->district)
												{{ $data->district->district_name }}
											@endif
											<br />
											Phone:{{ $data->phone }}
										</td>
									</tr>
								</table>
							</td>

						</tr>
						<tr>
							<td colspan="2" align="left" valign="top" width="50%">
								<table width="100%" border="0" cellpadding="0" cellspacing="0"
									style="margin-top:20px;">
									<tr>
										<td colspan="2" class="borderLt borderRb padding15x10"><b>Order ID:
												@php
													$extrastr = $data->id;
													if (strlen($data->id) < 6) {
														$extrastr = substr('000000', 0, floor(6 - strlen($data->id)));
													}else{
														$extrastr = substr('0000000', 0, floor(7 - strlen($data->id)));
													}
												@endphp
												{{ 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $extrastr . $data->id }}
											</b></td>
									</tr>
									<tr>
										<td class="borderLt borderRb padding15x10" align="left" valign="top"
											width="50%">
											<table>
												<tr>
													<td>Order Date:</td>
													<td>{{ $data->order_date }}</td>
												</tr>
												<tr>
													<td>Expected Delivery:</td>
													<?php
													$date = $data->order_date;
													?>
													<td>
														{{ date('Y-m-d', strtotime($date . ' + 3 days')) }}
													</td>
												</tr>
												<tr>
													{{-- <td>Shipping Carrier:</td> --}}
													<td>
													</td>
												</tr>
											</table>

										</td>

										<td class="borderLt borderRb padding15x10" align="left" valign="top"
											width="50%">
											<table>
												<tr>
													{{-- <td>Shipping Service:</td> --}}
													<td></td>
												</tr>
												<tr>
													<td>Payment By:</td>
													<td>{{ $data->payment_term }} </td>
												</tr>
												<tr>
													<td>Payment Info:</td>
													<td>
														@if ($data->payment_status == 0)
															<b>
																{{ 'Due' }}
															</b>
														@elseif($data->payment_status == 1 || $data->due == 0)
															<b>
																{{ 'Paid' }}
																<style>
																	#list_table {
																		background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat;
																	}
																	@media print {
																		#list_table {
																			background: url("https://suadmin.saverspharma.com/images/paid_trans.png") no-repeat !important;
																			-webkit-print-color-adjust: exact;
																			/* For webkit browsers */
																			print-color-adjust: exact;
																			/* For other browsers */
																		}
																	}
																</style>
															</b>
														@else
															<b>
																{{ 'Partial' }}
															</b>
														@endif
													</td>
												</tr>
											</table>
										</td>
									</tr>
									<tr>
										<td colspan="2">&nbsp;</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td colspan="2">
								<table width="100%" border="0" class="table table table-bordered"
									cellpadding="0" cellspacing="0" id="list_table">
									<thead>
										<tr>
											<td width="8%" style="font-weight:bold;text-align:center;"
												class="borderLt borderRb padding15x10 tableText">SKU</td>
											<td width="35%" style="font-weight:bold;text-align:center;"
												class="borderLt borderRb padding15x10 tableText">Item</td>
											{{-- <td width="10%" style="font-weight:bold;text-align:center;"
											class="borderLt padding15x10 tableText">Packaging</td> --}}
											<!--td width="13%" style="font-weight:bold;text-align:center;"
												class="borderLt borderRb padding15x10 tableText">Unit Price</td-->
											<td width="13%" style="font-weight:bold;text-align:center;"
												class="borderLt borderRb padding15x10 tableText">Sale Price</td>
											<td width="8%" style="font-weight:bold;text-align:center;"
												class="borderLt borderRb padding15x10 tableText">Quantity</td>
											<td width="13%" style="font-weight:bold;text-align:center;"
												class="borderLt borderRb borderR padding15x10 tableText">Total
												Price
											</td>
										</tr>
									</thead>
									<tbody>
										@php
											$sub_total = 0;
											$customer_grand_total_amount = 0;
                                            $profit = 0;
										@endphp
										@forelse ($data->order_items as $item)
                                            @php
                                                $regularPrice = round($item->unit_price) * round($item->quantity);
                                                $salePrice = round($item->customer_price) * round($item->quantity);
                                                $profit += $regularPrice - $salePrice;
										    @endphp
											@if ($item->quantity > 0)
												<tr>
													<td style='text-align:center;' width="10%"
														class="borderLt borderRb padding15x10">
														{{ $item->product_sku }}</td>
													<td style='text-align:center;'
														class="borderLt borderRb padding15x10">
														<span
															style="float:left;">{{ $item->product_name }}</span>
													</td>

													<td style='text-align:center;'
														class="borderLt borderRb padding15x10"
														valign="middle">
														{{ $item->customer_price != 0 ? $item->customer_price : ($item->reseller_price != 0 ? $item->reseller_price : $item->price) }}৳</td>
													<td style='text-align:center;'
														class="borderLt borderRb padding15x10"
														valign="middle">
														{{ $item->quantity }}</td>
													<td style='text-align:center;'
														class="borderLt borderRb borderR padding15x10">
														{{ $item->customer_total_amount!= 0 ? $item->customer_total_amount : ($item->reseller_total_price !=0 ? $item->reseller_total_price : $item->total_amount)}}৳</td>
														@php
															$customer_grand_total_amount += $item->customer_total_amount !=0 ? $item->customer_total_amount : ($item->reseller_total_price !=0 ? $item->reseller_total_price : $item->total_amount);
														@endphp
												</tr>
											@endif
										@empty
											<tr>
												<td colspan="6" class=red18bold>There are currently no
													Product
													Order found
												</td>
											</tr>
										@endforelse

										@if ($sales_return->isNotEmpty())
											<tr>

												<th colspan="" style="padding: 5px 0"><strong> Returned
														Items</strong></th>
											</tr>
										@endif

										@php $return_total = 0; @endphp

										@foreach ($sales_return as $return_item)
											@foreach ($return_item->product_return_item as $item)
												{{-- {{ $return_item->purchase_return_item }} --}}

												<tr style="background: #f0ad4e30">
													<td style='text-align:center;' width="10%"
														class="borderLt borderRb padding15x10">
														{{ $item->product_sku }}</td>
													<td style='text-align:center;'
														class="borderLt borderRb padding15x10">
														<span
															style="float:left;">{{ $item->product_name }}</span>
													</td>

													<td style='text-align:center;'
														class="borderLt borderRb padding15x10"
														valign="middle">
														{{ $item->customer_price != 0 ? $item->customer_price : ($item->reseller_price != 0 ? $item->reseller_price : $item->price) }}৳</td>
													<td style='text-align:center;'
														class="borderLt borderRb padding15x10"
														valign="middle">
														{{ $item->quantity }}</td>

													<td style='text-align:center;'
														class="borderLt borderRb borderR padding15x10"
														valign="middle">
														-{{ number_format($item->customer_total_amount, 2) }}
													</td>
												</tr>

												@php $return_total += $item->customer_total_amount;  @endphp
											@endforeach
										@endforeach

										@if ($sales_return->isNotEmpty())
											<tr>
												<td colspan="4" class="borderLt borderRb "
													style="text-align:right; padding-right:10px;">Total Return
													(BDT)
												</td>
												<td class="borderL borderR"
													style="text-align:center; padding-right:10px;">
													{{ number_format($return_total, 2) }}</td>
											</tr>
										@endif

										<tr>
											<td colspan="3" class="borderLt  padding15x10"
												style="border-left:none;">
												&nbsp;</td>
											<td colspan="1" class="borderLt padding15x10 tableText">Sub
												Total
											</td>
											@php
												$sub_total += $customer_grand_total_amount;
											@endphp
											<td class="borderLt borderR padding15x10 tableText"
												style="text-align:center;">
												{{ $sub_total }} ৳</td>
										</tr>
										<tr>
											<td colspan="3" class="borderLt  padding15x10"
												style="border-left:none;">
												&nbsp;</td>
											<td colspan="1" class="borderLt padding15x10 tableText">Order
												Discount</td>

											<td class="borderLt borderR padding15x10 tableText"
												style="text-align:center;">
												{{ $data->reseller_discount ? $data->reseller_discount : 0 }}৳</td>
										</tr>
										<tr>
											<td colspan="3">
												This order is PROUDLY processed by
											</td>
											<td colspan="1" class="borderLt padding15x10 tableText">
												Shipping &
												Handling
											</td>
											<td class="borderLt borderR padding15x10"
												style="text-align:center;">
												{{ $data->customer_shipping_charge ? $data->customer_shipping_charge : $data->shipping_charge  }} ৳
											</td>
										</tr>
										<tr>
											<td colspan="3"> </td>
											<td colspan="1" class="borderLt padding15x10 tableText">Tax
											</td>
											<td class="borderLt borderR padding15x10"
												style="text-align:center;">
												{{ $data->taxes_value ? $data->taxes_value : 0 }} ৳
											</td>
										</tr>

										<tr>
											<td colspan="3">
												<b>-----------------------------------</b>
											</td>
											<td colspan="1"
												class="borderLt padding15x10 tableText"><b
													style="text-size:16px;">ORDER TOTAL</b></td>
											<td class="borderLt borderR padding15x10"
												style="text-align:center;">
												<b style="text-size:16px;">{{ ($customer_grand_total_amount ?? 0) + ($data->customer_shipping_charge ?? $data->shipping_charge) - ($data->reseller_discount?? 0)}} ৳</b>
											</td>
										</tr>
										<tr>
											<td colspan="3"> </td>
											<td colspan="1" class="borderLt padding15x10 tableText">Paid Amount</td>
											<td class="borderLt borderR padding15x10"
												style="text-align:center;">
												{{ round($data->customer_paid ?? 0) }} ৳
											</td>
										</tr>
										<tr>
											<td colspan="3"> </td>
											<td colspan="1" class="borderLt borderB padding15x10 tableText">Due Amount</td>
											<td class="borderLt borderRb padding15x10"
												style="text-align:center;">
												{{ round($data->customer_due ?? 0) }} ৳
											</td>
										</tr>
										<tr>
											<td colspan="6"></td>
										</tr>

										<tr style="text-align:center;">
											<td align="left" valign="middle" colspan="2">
												<label for="">Note:</label>
												<div class="note_div">
													<b style="font-size:12px;position:relative;">{!! $data->sale_note !!}
													</b>
												</div>
											</td>
											<td align="right" valign="middle" colspan="4">
												<div class="discount_div">
                                                    @php
                                                        $profit = $profit - ($data->reseller_discount ?? 0);
                                                    @endphp
													<b
														style="font-size:12px;position:relative;top:40px; color: red">You
														saved
														{{ $profit }} ৳ with this order!; </b>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>
						@if ($_store->store_name ?? false)

							<tr>
								<td>
									<h4>Thank you for buying from
										{{ $_store->store_name ?? '' }}.
									</h4> <br />
								</td>
								<td> </td>
							</tr>

						@endif


					</table>
				</td>
			</tr>
		</table>

	</body>

</html>
