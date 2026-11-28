<div class="btn-group text-left">
    <button type="button"
        class="btn btn-default btn-xs btn-primary dropdown-toggle"
        data-toggle="dropdown">Actions
        <span class="caret">
        </span>
    </button>
    <ul class="dropdown-menu pull-right" role="menu">
        <li>
            <a href="{{ ($purchaseDetailsUrl ?? route('admin.purchase.show', $purchase->id)) }}">
                <i class="fa fa-file-text-o">
                </i> Purchase Details
            </a>
        </li>
        <li>
            <a href="#"
                onClick="paymentDetails({{ $purchase->id }})"
                data-toggle="modal" data-target="#payment">
                <i class="fa fa-money">
                </i> View Payments
            </a>
        </li>
        @if ($purchase->payment_status == 1 || $purchase->status == 0)
        @else
            <li>
                <a href="#" data-toggle="modal"
                    data-target="#addPaymentForm"
                    onClick="addPayment({{ $purchase->id }})">
                    <i class="fa fa-money">
                    </i> Add Payment
                </a>

            </li>
        @endif
        @if ($purchase->status == 0 || $purchase->status == 2)
            {{-- Returned or returned-from purchases are read-only. --}}
        @elseif ($purchase->payment_status == 1 && ! ($purchaseEditAlways ?? false))
            {{-- Fully paid medicine purchases are editable via the medicine panel. --}}
        @else
            @can($purchaseEditPermission ?? 'purchase-edit')
            <li>
                <a href="{{ ($purchaseEditUrl ?? route('admin.purchase.edit', $purchase->id)) }}">
                    <i class="fa fa-edit"></i> Edit Purchase
                </a>
            </li>
            @endcan
        @endif

        @php
            $supplier = $purchase->supplier;
        @endphp
        <li>
            <a href="#"
                onclick="editSupplierPayment({{ $purchase->id }})"
                data-toggle="modal"
                data-target="#modalEditSupplierPayment" class="tip"
                data-original-title="Supplier payment">
                <i class="fa fa-edit"></i>Edit Supplier Payment
            </a>
        </li>

        <li>
            <a
                href="{{ ($purchasePdfUrl ?? route('admin.purchase.generatePDF', $purchase->id)) }}">
                <i class="fa fa-file-pdf-o">
                </i> Download as PDF
            </a>
        </li>
        <li>
            <a href="#" data-toggle="modal" data-target="#myModal">
                <i class="fa fa-envelope">
                </i> Email Purchase
            </a>
        </li>
             @can('purchase-return-enable')
             @if ($purchase->payment_status == 1)
                <li>
                    <a href="#"
                        onclick="event.preventDefault(); this.nextElementSibling.submit();">
                        <i class="fa fa-undo"></i>
                        {{ $purchase->edit_status == 0 ? 'Return Enable' : 'Return Disable' }}
                    </a>

                    <form
                        action="{{ route('admin.purchase.return.enable', $purchase->id) }}"
                        method="POST" style="display:none;">
                        @method('PUT')
                        @csrf
                    </form>
                </li>
            @endif
        @endcan
        <li>
            <a
                href="{{ ($purchasePrintUrl ?? route('admin.purchase.printInvoice', $purchase->id)) }}">
                <i class="fa fa-print">
                </i> Print Purchase Invoice
            </a>
        </li>

        @if ($purchase->payment_status == 1 || $purchase->status == 0)
        @else
            <li>
                <a
                    href="{{ route('admin.purchase-return.add.byId', $purchase->id) }}">
                    <i class="fa fa-angle-double-left"> </i> Return
                    Purchase
                </a>
            </li>
        @endif

        @if (
            $purchase->payment_status == 1 ||
                $purchase->payment_status == 2 ||
                $purchase->status == 0 ||
                $purchase->status == 2)
        @else
        @can('purchase-delete')
            <li>
                <a href="#" class="po"
                    title="<b>Delete Purchase</b>" rel="popover"
                    onclick="event.preventDefault(); var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $purchase->id }}').submit(); }">
                    <i class="fa fa-trash-o"></i> Delete Purchase
                </a>
                <form method="POST" id="delete-form-{{ $purchase->id }}"
                    action="{{ route('admin.purchase.destroy', [$purchase->id]) }}">
                    {{ csrf_field() }}
                    <input type="hidden" name="_method" value="DELETE">
                </form>
            </li>
            @endcan
        @endif
    </ul>
</div>
