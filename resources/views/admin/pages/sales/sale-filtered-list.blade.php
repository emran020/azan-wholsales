@forelse ($orders as $item)
    <tr class="invoice_link renull" id="6456" data-return-id="null">
        <td>{{ $loop->iteration  }}</td>
        <td>
            @php
                $date = \Carbon\Carbon::parse($item->order_date);
            @endphp
            {{ $date->format('Y-m-d') }}
        </td>
        <td>
            @php
                $extrastr = $item->id;
                if (strlen($item->id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
            } @endphp
            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
        </td>
        <td>{{ $item->reference_no }}</td>
        <td class="">{{ Auth::user()->name }}</td>
        <td class="">{{ $item->name }}</td>
        <td class="">{{ $item->phone }}</td>
        <td class="">{{  $item->address }}</td>
        <td class="">{{ $item->warehouse->name }}</td>
        <td class="">
            <div class="text-center">
                <span class="row_status label label-success">
                    @if ($item->order_status == 1)
                        {{ 'Pending' }}
                    @else
                        {{ 'Complete' }}
                    @endif
                </span>
            </div>
        </td>
        <td>{{ $item->order_items[0]->quantity }}</td>
        <td class="">
            <div class="text-right">{{ $item->grand_total }}</div>
        </td>
        <td class="">
            <div class="text-right">{{ $item->paid }}</div>
        </td>
        <td class="">
            <div class="text-right">0.00</div>
        </td>
        <td class="">
            <div class="text-center"><span class="payment_status label label-success">
                    @if ($item->payment_status == 1)
                        {{ 'Pending' }}
                    @elseif($item->payment_status == 2)
                        {{ 'Due' }}
                    @elseif($item->payment_status == 3)
                        {{ 'Partial' }}
                    @else
                        {{ 'Paid' }}
                    @endif
                </span></div>
        </td>
        <td class=""></td>
        <td class="">
            <div class="text-center">
                <div class="btn-group text-left">
                    <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle"
                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                    <ul class="dropdown-menu pull-right" role="menu">
                        <li><a href="{{ route('admin.sales.view', $item->id) }}"><i class="fa fa-file-text-o"></i>
                                Sale Details</a></li>
                        <li><a href=""><i class="fa fa-plus-circle"></i> Duplicate Sale</a></li>
                        <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> View
                                Payments</a></li>
                        <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-money"></i> Add
                                Payment</a></li>
                        <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-archive"></i> Packing
                                List</a></li>
                        <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-truck"></i> Add
                                Delivery</a></li>
                        <li><a href="{{ route('admin.sales.edit', $item->id) }}" class="sledit"><i
                                    class="fa fa-edit"></i> Edit Sale</a></li>
                        <li><a href="{{ route('admin.sales.generatePDF', $item->id) }}"><i
                                    class="fa fa-file-pdf-o"></i> Download as PDF</a></li>
                        <li><a href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-envelope"></i> Email
                                Sale</a></li>
                        <li><a href=""><i class="fa fa-angle-double-left"></i> Return Sale</a></li>
                        <li><a href="#" class="po" title="<b>Delete Sale</b>"
                                data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='/delete/6456'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                rel="popover"><i class="fa fa-trash-o"></i> Delete Sale</a></li>
                    </ul>
                </div>
            </div>
        </td>
    </tr>
@empty

@endforelse
