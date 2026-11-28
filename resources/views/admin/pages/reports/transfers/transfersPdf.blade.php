<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">
<div class="mr">
    <h2 class="text-center"><i class="fa-fw fa fa-star-o"></i>Transfers Reports </h2>



    <div id="" class="" role="">
        <table id="examplee" cellpadding="0" cellspacing="0" border="0"
            class="table table-bordered table-condensed table-hover table-striped dataTable"
            aria-describedby="TOData_info">
            <thead>
                <tr class="active" role="row">
                    <th>SL</th>
                    <th>Date</th>
                    <th>Transfer ID</th>
                    <th>Reference No</th>
                    <th>Warehouse (From)</th>
                    <th>Warehouse (To)</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    {{-- <th>Actions</th> --}}
                </tr>

            </thead>
            @php
                $total_quantity = 0;
            @endphp
            <tbody role="alert" aria-live="polite" aria-relevant="all">
                @foreach ($data as $transfer)
                    <tr class="">
                        <td>
                            {{-- @php
                                            $i = $transfers->perPage() * ($transfers->currentPage() - 1);
                                        @endphp --}}
                            {{-- {{ $i }} --}}
                            {{-- {{ $loop->iteration + $i }} --}}
                            {{ $loop->iteration }}
                        </td>
                        <td class="text-center">{{ $transfer['date'] }}
                        </td>
                        <td class="text-center">
                            @php
                                $total_quantity += $transfer['quantity'];
                                $extrastr = $transfer['id'];
                                if (strlen($transfer['id']) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($transfer['id'])));
                                }
                            @endphp
                            TRF-{{ date('Ymd', strtotime($transfer['date'])) . '-' . $extrastr . $transfer['id'] }}
                        </td>
                        <td class="text-center">
                            {{ $transfer['reference_no'] }}</td>
                        <td class="text-center">
                            {{ ucfirst($transfer['warehouse']['name']) }}</td>
                        <td class="text-center">
                            {{ ucfirst($transfer['to_warehouse']?$transfer['to_warehouse']['name']:'') }}</td>
                        <td class="text-center">
                            <div class="text-right">
                                {{ $transfer['quantity'] }}</div>
                        </td>
                        <td>
                            <div class="text-center">
                                @if ($transfer['transfer_status'] == 1)
                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                @elseif($transfer['transfer_status'] == 2)
                                    <span class="row_status label label-success">{{ 'Complete' }}</span>
                                @elseif($transfer['transfer_status'] == 0)
                                    <span class="row_status label label-danger">{{ 'Cancel' }}</span>
                                @endif
                            </div>
                        </td>
                        
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-right">Total=</td>
                    <td class="text-right">{{ $total_quantity }}</td>
                    <td class="text-right"><br></td>
                </tr>
            </tfoot>
        </table>
        <br>
        {{-- @hasanyrole('SuperAdmin')
            <div class="mt-3">
                <table class="table table-bordered table-hover table-striped reports-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="text-center">Quantity</th>
                        </tr>
                    </thead>
               
                    <tbody>
                        <tr>
                            <th>TOTAL</th>
                            <th class="text-center">{{ $report_total_quantity }}</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endhasanyrole --}}


    </div>

</div>
