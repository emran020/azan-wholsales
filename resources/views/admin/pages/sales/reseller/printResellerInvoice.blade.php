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
	<table class="borderLt borderRb" width="950" align="center" border="0" cellspacing="0" cellpadding="5">
		<tr>
			<td align="center">
				<table class="bodyTable" cellpadding="0" cellspacing="0" width="100%">
					<tr style="background:#CBCBCB;">
						<td align="left">
							<h1 style="margin-top: 10px;margin-left: 20px;">
								<a href="" class="ComName">
                                    <img src="{{ asset('admin') . '/warehouses/azan-logo.png' }}"
										alt="Azan Wholesale" style="max-width: 130px;max-height: 100px;">
								</a>
							</h1>
						</td>
						<td align="right" style="padding-right:10px">
							@php
								$systemSetting = App\Models\SystemSetting::where('id', 3)->first();
							@endphp
							@if ($systemSetting)
								<h3 class="addressHead"><b style="font-size:18px;font-weight:800;">

										{{ $systemSetting->site_name ? $systemSetting->site_name : 'Azan WholeSales' }}

									</b><br />
								</h3>

								<h3 class="addressHead" style="line-height:16px;">
									<br />{{ $systemSetting ? $systemSetting->address : '' }}<br />{{ $systemSetting ? $systemSetting->phone : '' }}
									<br />{{ $systemSetting ? $systemSetting->email : '' }}
								</h3>
							@else
								<h3 class="addressHead"><b style="font-size:18px;font-weight:800;">

										Azan WholeSales Ltd

									</b><br />
								</h3>

								<h3 class="addressHead" style="line-height:16px;">
									<br />48, North Dhanmondi, Dhaka 1205 <br />01823119955
									<br />Support@azanwholesale.com
								</h3>
							@endif
						</td>
					</tr>
					<tr>
						<td colspan="2"><br /><br /></td>
					</tr>
					<tr>
						<td align="left" valign="top" width="50%">
							<table width="95%" border="0" cellpadding="0" cellspacing="0">
								<tr>
									<td class="borderLt borderR padding15x10 tableHead">Reseller Address</td>
								</tr>
								<tr>
									<td class="borderLt borderRb padding15x10"><br />
										@if ($data->store_address_id)
											{{ ucfirst($data->resellerStoreAddress->resellerStore->store_name ?? '') }}
											<br />
											@if ($data->resellerStoreAddress->address)
												{{ $data->resellerStoreAddress->address ?? '' }}<br />
											@endif
											@if ($data->resellerStoreAddress->area->name ?? '')
												{{ ucfirst($data->resellerStoreAddress->area->name ?? '') }}<br />
											@endif
											@if ($data->resellerStoreAddress->district->district_name ?? '')
												{{ ucfirst($data->resellerStoreAddress->district->district_name ?? '') }}
											@endif
											@if ($data->resellerStoreAddress->resellerStore->store_phone)
												<br />
												{{ $data->resellerStoreAddress->resellerStore->store_phone ?? ''}}
											@endif
										@else
											@php
												$_store = optional(optional($data->reseller)->resellerStores);
												$_addr = optional($_store)->primaryAddress;
											@endphp
											{{ $_store->store_name ?? '' }} <br />
											@if (optional($_addr)->address ?? false)
												{{ optional($_addr)->address ?? '' }}<br />
											@endif
											@if (optional(optional($_addr)->area)->name ?? false)
												{{ ucfirst(optional(optional($_addr)->area)->name ?? '') }}<br />
											@endif
											@if (optional(optional($_addr)->district)->district_name ?? false)
												{{ ucfirst(optional(optional($_addr)->district)->district_name ?? '') }}
											@endif
											@if ($_store->store_phone ?? false)
												<br />
												{{ $_store->store_phone ?? ''}}
											@endif
										@endif
									</td>
								</tr>
							</table>
						</td>

						<td align="right" valign="top" width="50%">

						</td>
					</tr>
					<tr>
						<td colspan="2" align="left" valign="top" width="50%">
							<table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-top:20px;">
								<tr>
									<td colspan="2" class="borderLt borderRb padding15x10"><b>Order ID:
											@php
												$extrastr = $data->id;
												if (strlen($data->id) < 6) {
													$extrastr = substr('000000', 0, floor(6 - strlen($data->id)));
												} else {
													$extrastr = substr('0000000', 0, floor(7 - strlen($data->id)));
												}
											@endphp
											{{ 'ORD-' . date('Ymd', strtotime($data->order_date)) . '-' . $extrastr . $data->id }}
										</b></td>
								</tr>
								<tr>
									<td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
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

									<td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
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
																	background-position-y: center;
																	backgorund-size: contain;
																	background-color: transparent;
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
							@php
								$showCusSalePrice = ((int) ($data->delivery_method ?? 0)) !== 0;
								$totalCols = $showCusSalePrice ? 6 : 5;
								$leftColspan = $showCusSalePrice ? 3 : 2;
							@endphp
							<table width="100%" border="0" class="table table table-bordered" cellpadding="0"
								cellspacing="0" id="list_table">
								<thead>
									<tr>
										<td width="8%" style="font-weight:bold;text-align:center;"
											class="borderLt borderRb padding15x10 tableText">SKU</td>
										<td width="35%" style="font-weight:bold;text-align:center;"
											class="borderLt borderRb padding15x10 tableText">Item</td>
										{{-- <td width="10%" style="font-weight:bold;text-align:center;"
											class="borderLt padding15x10 tableText">Packaging</td> --}}
										{{--<td width="13%" style="font-weight:bold;text-align:center;"
											class="borderLt borderRb padding15x10 tableText">Unit Price</td>--}}
										<td width="13%" style="font-weight:bold;text-align:center;"
											class="borderLt borderRb padding15x10 tableText">Who/Tre. Price</td>
										@if ($showCusSalePrice)
											<td width="13%" style="font-weight:bold;text-align:center;"
												class="borderLt borderRb padding15x10 tableText">Cus.Sale Price</td>
										@endif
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
										$cus_sub_total = 0;
									@endphp
									@forelse ($data->order_items as $item)
										@if ($item->quantity > 0)
											@php
												$cus_sub_total += round($item->customer_total_amount);
												$sub_total += round($item->total_amount);
											@endphp
											<tr>
												<td style='text-align:center;' width="10%"
													class="borderLt borderRb padding15x10">
													{{ $item->product_sku }}
												</td>
												<td style='text-align:center;' class="borderLt borderRb padding15x10">
													<span style="float:left;">{{ $item->product_name }}</span>
												</td>
												{{-- <td style='text-align:center;' class="borderLt padding15x10">{{
													$item->product_sku }}</td> --}}
												{{--<td style='text-align:center;' class="borderLt borderRb padding15x10"
													valign="middle">
													{{ $item->unit_price }}৳</td>--}}
												<td style='text-align:center;' class="borderLt borderRb padding15x10"
													valign="middle">
													{{ $item->price }}৳
												</td>
												@if ($showCusSalePrice)
													<td style='text-align:center;' class="borderLt borderRb padding15x10"
														valign="middle">
														{{ $item->customer_price }}৳
													</td>
												@endif
												<td style='text-align:center;' class="borderLt borderRb padding15x10"
													valign="middle">
													{{ $item->quantity }}
												</td>
												<td style='text-align:center;' class="borderLt borderRb borderR padding15x10">
													{{ $item->total_amount }}৳
												</td>
											</tr>
										@endif
									@empty
										<tr>
											<td colspan="{{ $totalCols }}" class=red18bold>There are currently no
												Product
												Order found
											</td>
										</tr>
									@endforelse

									@if ($sales_return->isNotEmpty())
										<tr>

											<th colspan="{{ $totalCols }}" style="padding: 5px 0"><strong> Returned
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
													{{ $item->product_sku }}
												</td>
												<td style='text-align:center;' class="borderLt borderRb padding15x10">
													<span style="float:left;">{{ $item->product_name }}</span>
												</td>
												{{-- <td style='text-align:center;' class="borderLt padding15x10">{{
													$item->product_sku }}</td>
												<td style='text-align:center;' class="borderLt borderRb padding15x10"
													valign="middle">
													{{ $item->unit_price }}৳</td>--}}
												<td style='text-align:center;' class="borderLt borderRb padding15x10"
													valign="middle">
													{{ $item->price }}৳
												</td>
												@if ($showCusSalePrice)
													<td style='text-align:center;' class="borderLt borderRb padding15x10"
														valign="middle">
														{{ $item->customer_price }}৳
													</td>
												@endif

												<td style='text-align:center;' class="borderLt borderRb padding15x10"
													valign="middle">
													{{ $item->quantity }}
												</td>

												<td style='text-align:center;' class="borderLt borderRb borderR padding15x10"
													valign="middle">
													-{{ number_format($item->total_amount, 2) }}
												</td>
											</tr>

											@php $return_total += $item->total_amount;  @endphp
										@endforeach
									@endforeach

									@if ($sales_return->isNotEmpty())
										<tr>
											<td colspan="{{ $totalCols - 1 }}" class="borderLt borderRb "
												style="text-align:right; padding-right:10px;">Total Return
												(BDT)
											</td>
											<td class="borderL borderR" style="text-align:center; padding-right:10px;">
												{{ number_format($return_total, 2) }}
											</td>
										</tr>
									@endif

									@if ($showCusSalePrice)
										<tr>
											<td colspan="{{ $leftColspan }}" class="borderLt  padding15x10" style="border-left:none;">
												&nbsp;</td>
											<td colspan="2" class="borderLt padding15x10 tableText">
												Customer Sales Total
											</td>
											<td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
												{{ $cus_sub_total }} ৳
											</td>
										</tr>
									@endif
									<tr>
										<td colspan="{{ $leftColspan }}" class="borderLt  padding15x10" style="border-left:none;">
											&nbsp;</td>
										<td colspan="2" class="borderLt padding15x10 tableText">
											T.P Sub Total
										</td>
										<td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
											{{ $sub_total }} ৳
										</td>
									</tr>
									<tr>
										<td colspan="{{ $leftColspan }}" class="borderLt  padding15x10" style="border-left:none;">
											&nbsp;</td>
										<td colspan="2" class="borderLt padding15x10 tableText">Coupon
											Discount</td>

										<td class="borderLt borderR padding15x10 tableText" style="text-align:center;">
											{{ $data->coupon_discount ? $data->coupon_discount : 0 }}৳
										</td>
									</tr>
									<tr>
										<td colspan="{{ $leftColspan }}">
											This order is PROUDLY processed by
										</td>
										<td colspan="2" class="borderLt padding15x10 tableText">
											Shipping &
											Handling
										</td>
										<td class="borderLt borderR padding15x10" style="text-align:center;">
											{{ $data->shipping_charge ? $data->shipping_charge : 0 }} ৳
										</td>
									</tr>
									<tr>
										<td colspan="{{ $leftColspan }}"> </td>
										<td colspan="2" class="borderLt padding15x10 tableText">Tax
										</td>
										<td class="borderLt borderR padding15x10" style="text-align:center;">
											{{ $data->taxes_value ? $data->taxes_value : 0 }} ৳
										</td>
									</tr>
									@if($data->reseller_package_price > 0)
										<tr>
											<td colspan="{{ $leftColspan }}"> </td>
											@php
												$packetName = optional($packetsize->firstWhere('id', $data->reseller_package_type))->name;
											@endphp

											<td colspan="2" class="borderLt padding15x10 tableText">
												Package: {{ $packetName ?? 'N/A' }}
											</td>
											<td class="borderLt borderR padding15x10" style="text-align:center;">
												{{ $data->reseller_package_price ? $data->reseller_package_price : 0 }} ৳
											</td>
										</tr>
									@endif
									<tr>
										<td colspan="{{ $leftColspan }}"> </td>
										<td colspan="2" class="borderLt padding15x10 tableText"><b
												style="text-size:16px;">ORDER TOTAL</b></td>
										<td class="borderLt borderR padding15x10" style="text-align:center;">
											<b style="text-size:16px;">{{ $data->grand_total + $data->reseller_package_price }}
												৳</b>
										</td>
									</tr>
									<tr>
										<td colspan="{{ $leftColspan }}"> </td>
										<td colspan="2" class="borderLt padding15x10 tableText">Paid Amount</td>
										<td class="borderLt borderR padding15x10" style="text-align:center;">
											@if($data->payment_status == 1)
												{{ round($data->paid ?? 0) + (round($data->reseller_package_price) ?? 0)}} ৳
											@else
												{{ round($data->paid ?? 0) }} ৳
											@endif
										</td>
									</tr>
									<tr>
										<td colspan="{{ $leftColspan }}">
											<b>-----------------------------------</b>
										</td>
										<td colspan="2" class="borderLt borderB padding15x10 tableText">Due Amount</td>
										<td class="borderLt borderRb padding15x10" style="text-align:center;">
											@if($data->payment_status == 1)
												{{ ($data->due ?? 0) }} ৳
											@else
												{{ round($data->due ?? 0) + (round($data->reseller_package_price) ?? 0)}} ৳
											@endif
										</td>
									</tr>
									<tr>
										<td colspan="{{ $totalCols }}"></td>
									</tr>

									<tr style="text-align:center;">
										<td align="left" valign="middle" colspan="{{ $leftColspan }}">
											<label for="">Note:</label>
											<div class="note_div">
												<b style="font-size:12px;position:relative;">{!! $data->sale_note !!}
												</b>
											</div>
										</td>
										<td align="right" valign="middle" colspan="3">
											<div class="discount_div">
												@php
													$reseller_profit = ($cus_sub_total - $sub_total) - (round($data->reseller_package_price) ?? 0);
												@endphp
												<b style="font-size:12px;position:relative;top:40px; color: red">Your
													Profit
													{{ $reseller_profit }} ৳ with this order!; </b>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
						</td>
					</tr>
					@if ($data->warehouse)
						<tr>
							<td colspan="5">
								<b>Do you want to return your item?</b><br />
								Please read our return policy.<a
									href="https://azanwholesale.com/terms-and-conditions/#answer4">
									<b>https://azanwholesale.com/terms-and-conditions/#answer4</b>
								</a>
								<br />
							</td>
						</tr>
						<tr>
							<td colspan="4">
								<h4>Thank you for buying from <a href="https://azanwholesale.com.com">Azan Wholesale</a>.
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
