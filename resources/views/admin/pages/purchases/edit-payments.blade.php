<div class="container-fluid">
    {{-- <div class="row mb-3 ">
        <div class="col-md-6" style="flex: 1px">
            <div class="input-group gap-3">
                <input type="text" class="form-control mt-3" id="purchaseOrderSearch"
                    placeholder="Search by Purchase Order ID" style="margin-top: 20px;">
                <div class="input-group-append ">
                    <button class="btn btn-primary" id="searchBtn" type="button" style="margin: 10px;">
                        <i class="fa fa-search"></i> Search
                    </button>
                </div>
            </div>
        </div>
    </div> --}}

    <div id="paymentResultsSection" class="mb-4">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('admin.purchase.update_payments') }}" method="POST">
                    @csrf
                    <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                    <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="paymentTableBody">
                                @forelse ($payments as $item)
                                    <tr data-id="{{ $item->id }}">
                                        <td>
                                            <input type="date" name="payments[{{ $item->id }}][date]"
                                                class="form-control form-control-sm" value="{{ $item->date }}">
                                        </td>

                                        <td>
                                            <input type="number" step="0.01"
                                                name="payments[{{ $item->id }}][amount]"
                                                class="form-control form-control-sm payment-amount"
                                                value="{{ $item->amount }}">
                                        </td>

                                        <td>
                                            {{-- <button type="button" class="btn btn-sm btn-danger delete-payment"
                                                data-id="{{ $item->id }}">
                                                <i class="fa fa-trash"></i>
                                            </button> --}}

                                            <input type="checkbox" name="payments[{{ $item->id }}][delete]"
                                                value="1" class="form-check-input delete-checkbox "
                                                style="margin-right: 8px; ">
                                            <label class="form-check-label"
                                                for="delete-payment-{{ $item->id }}"></label>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No payments found for this purchase order
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="1" class="text-right"><strong>Total:</strong></td>
                                    <td class="text-left">
                                        <strong id="totalAmount">
                                            {{ $payments->sum('amount') }}
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>

                        </table>
                    </div>

                    @if ($payments->count() > 0)
                        <div class="text-right mt-3">
                            <button type="submit" class="btn btn-primary" style="margin-bottom: 10px;">
                                <i class="fa fa-save"></i> Update Payments
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    // $(document).ready(function() {
    //     // Search by purchase order ID

    //     $('#searchBtn').click(function() {
    //         const poId = $('#purchaseOrderSearch').val();
    //         const purchaseId = $('input[name="purchase_id"]').val();

    //         if (!poId) {
    //             toastr.error('Please enter a Purchase Order ID');
    //             return;
    //         }

    //         $.ajax({
    //             url: "{{ route('admin.purchase.edit_payments', $purchase->id) }}",
    //             type: "GET",
    //             data: {
    //                 purchase_id: poId,
    //                 ajax: true
    //             },
    //             success: function(response) {
    //                 $('#paymentResultsSection').html($(response.html).find(
    //                     '#paymentResultsSection').html());
    //                 $('#paymentResultsSection').show();
    //             },
    //             error: function(xhr) {
    //                 toastr.error('Error searching payments');
    //                 console.log(xhr.responseText);
    //             }
    //         });
    //     });

    //     // Delete payment
    //     $(document).ready(function() {
    //         // Handle form submission for updates
    //         $('#paymentForm').on('submit', function(e) {
    //             e.preventDefault();

    //             $.ajax({
    //                 url: $(this).attr('action'),
    //                 method: 'POST',
    //                 data: $(this).serialize(),
    //                 success: function(response) {
    //                     if (response.success) {
    //                         toastr.success(response.message);
    //                         // Optionally update any specific fields if needed
    //                     }
    //                 },
    //                 error: function(xhr) {
    //                     toastr.error(xhr.responseJSON?.message ||
    //                         'Error updating payments');
    //                 }
    //             });
    //         });

    //         // Handle payment deletion

    //     });
    // });

    $(document).ready(function() {
        $(document).on('submit', '#paymentUpdateForm', function(e) {
            e.preventDefault();

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#modalEditSupplierPayment').modal('hide');
                        // Optionally refresh the page or update UI
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        }
                    }
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Error updating payments');
                }
            });
        });
    });
</script>

<script>
    $(document).on('input', '.payment-amount', function() {
        let total = 0;
        $('.payment-amount').each(function() {
            let val = parseFloat($(this).val());
            if (!isNaN(val)) total += val;
        });
        $('#totalAmount').text(total.toFixed(2));
    });
</script>
