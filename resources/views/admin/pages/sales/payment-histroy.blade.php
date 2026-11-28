<div class="modal-body">
    <div class="table-responsive">
        <table id="CompTable" class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th style="width:30%;">Date</th>
                    <th style="width:30%;">Reference No</th>
                    <th style="width:15%;">Amount</th>
                    <th style="width:15%;">Paid by</th>
                    <th style="width:10%;">Payment By</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($result as $item)
                    <tr class="">
                        <td>{{ $item->date }}</td>
                        <td>{{ $item->reference_no }}</td>
                        <td>{{ $item->amount }}</td>
                        <td>
                            @if ($item->paid_by == 'CC')
                                {{ 'Credit Card' }}
                            @else
                                {{ $item->paid_by }} <br>
                                @switch($item->paid_by)
                                    @case('Cheque')
                                        <span>({{ ($item->cheque_no) }})</span>
                                    @break

                                    @case('bkash')
                                        <small>{{ $item->mobile_banking }}</small>
                                    @break

                                    @case('nagad')
                                        <small>{{ $item->mobile_banking }}</small>
                                    @break

                                    @case('rocket')
                                        <small>{{ $item->mobile_banking }}</small>
                                    @break

                                    @default
                                @endswitch
                                {{ $item->mobile_banking }}
                            @endif
                        </td>
                        <td>{{ $item->payment_by->name ?? 'N/A' }}</td>
                        {{-- <td>
                        <div class="text-center">
                            <a href="" ><i class="fa fa-file-text-o"></i></a>
                            <a href=""
                                class="email_payment"><i class="fa fa-envelope"></i></a>
                            <a href=""
                                data-toggle="modal" data-target="#myModal2"><i class="fa fa-edit"></i></a>
                            <a href="#" class="po" title="<b>Delete Payment</b>"
                                data-content="<p>Are you sure?</p><a class='btn btn-danger' id=''>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                rel="popover"><i class="fa fa-trash-o"></i></a>
                        </div>
                    </td> --}}
                    </tr>
                    @empty
                        <tr class="text-center">
                            <td>No Transaction Found!!!!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
