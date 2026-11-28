<div class="panel panel-warning">
    <div class="panel-heading">
        <h3 class="panel-title">Supplier Payment History</h3>
    </div>
    @foreach ($supplier_payments as $item)
        <tr id="rowId_{{ $item['id'] }}">
            <td>
                <input type="hidden" name="purchase_id[]" id="purchase_id_{{ $item['purchase_id'] }}"
                    value="{{ $item['purchase_id'] }}">


                {{ $item['purchase_id'] }}
				
				<input type="hidden" name="payment_id[]" id="payment_id_{{ $item['id'] }}" value="{{ $item['id'] }}">
            </td>
                
            <td>
                <input type="number" step="0.01" name="amount[{{ $item['id'] }}]" id="amount_{{ $item['id'] }}"
                    value="{{ $item['amount'] }}" class="form-control payment-amount"
                    data-payment-id="{{ $item['id'] }}" style="width: 100px;" readonly>
            </td>

            <td>{{ $item['paid_by'] }}</td>
            <td>{{ $item['date'] ? date('d/m/Y', strtotime($item['date'])) : 'N/A' }}</td>
            <td class="text-center">
                <i class="fa fa-trash-o" onclick="deletePaymentRow({{ $item['id'] }})"
                    style="cursor:pointer; color:red;"></i>
            </td>
        </tr>
    @endforeach

</div>

<style>
    .updating {
        background-color: #99da99;
        border-color: #ffeeba;
    }

    .deleting {
        opacity: 0.5;
        background-color: #f8d7da;
    }
</style>

<script>
    // Update payment amount
    // $(document).on('blur', '.payment-amount', function() {
    //     const paymentId = $(this).data('payment-id');
    //     const newAmount = $(this).val();

    //     if (!newAmount || isNaN(newAmount)) {
    //         alert('Please enter a valid amount');
    //         return;
    //     }

    //     $.ajax({
    //         url: '{{ route('admin.supplier_payments.update') }}',
    //         method: 'POST',
    //         data: {
    //             id: paymentId,
    //             amount: newAmount,
    //             _token: '{{ csrf_token() }}'
    //         },
    //         beforeSend: function() {
    //             // Show loading indicator if needed
    //             $(`#rowId_${paymentId} .payment-amount`).addClass('updating');
    //         },
    //         success: function(response) {
    //             // if (response.success) {
    //             //     toastr.success(response.message || 'Amount updated successfully');
    //             // } else {
    //             //     toastr.error(response.message || 'Error updating amount');
    //             //     // Revert to original value if needed
    //             // }
    //         },
    //         error: function(xhr) {
    //             toastr.error('Error updating payment amount');
    //             console.error(xhr.responseText);
    //         },
    //         complete: function() {
    //             $(`#rowId_${paymentId} .payment-amount`).removeClass('updating');
    //         }
    //     });
    // });

    // Delete payment row
    function deletePaymentRow(paymentId) {
        if (confirm('Are you sure you want to delete this payment record?')) {
            $.ajax({
                url: '{{ route('admin.supplier_payments.delete') }}',
                method: 'POST',
                data: {
                    id: paymentId,
                    _token: '{{ csrf_token() }}'
                },
                beforeSend: function() {
                    $(`#rowId_${paymentId}`).addClass('deleting');
                },
                success: function(response) {
                    if (response.success) {
                        $(`#rowId_${paymentId}`).remove();
                        toastr.success('Payment deleted successfully');
                    } else {
                        toastr.error(response.message || 'Error deleting payment');
                        $(`#rowId_${paymentId}`).removeClass('deleting');
                    }
                },
                error: function(xhr) {
                    toastr.error('Error deleting payment');
                    $(`#rowId_${paymentId}`).removeClass('deleting');
                }
            });
        }
    }
</script>
