<script>
        //Edit Supplier Payment
        function editSupplierPayment(purchase_id) {
            $.ajax({
                url: `/admin/purchase/${purchase_id}/edit-payments`,
                type: "GET",
                data: {
                    ajax: true
                },
                success: function(response) {
                    $('#editPayments').html(response.html);
                    $('#modalEditSupplierPayment').modal('show');
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.error || 'Error loading payments');
                }
            });
        }


        function purchaseDetails(purchasetId) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.purchase.modal', 'purchasetId') }}',
                    type: 'GET',
                    data: {
                        id: purchasetId
                    },

                })

                .done(function(data) {

                    $("#details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function paymentDetails(paymentId) {
            console.log(paymentId);
            $.ajax({
                    url: '{{ URL::route('admin.payment.histroy', 'paymentId') }}',
                    type: 'GET',
                    data: {
                        id: paymentId
                    },

                })

                .done(function(data) {

                    $("#payment_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function amount_null() {
            document.getElementById("amount").value = "";
        }


        function addPayment(paymentId) {
            // console.log(paymentId);
            var paid_by = document.getElementById('paid_by').value;
            $.ajax({
                    url: '{{ URL::route('admin.purchase.get', 'paymentId') }}',
                    type: 'GET',
                    data: {
                        id: paymentId
                    },

                })

                .done(function(data) {
                    $("#amount").val(data.due);
                    $("#old_due_amount").val(data.due);
                    $("#paid_amount").val(data.paid);
                    $("#total_amount").val(data.total_amount);
                    $("#supplierId").val(data.supplier_id);
                    $("#pId").val(data.id);
                    // console.log(data.id);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function payingBy() {
            var paid_by = document.getElementById('paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = `<div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" required>
                                </div>
                            </div>
                        </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else {
                ht = '';
                $("#credit_card").html(ht);
            }
        }

        function maxValue() {
            var amount = parseInt($('#amount').val());
            var old_due_amount = parseInt($('#old_due_amount').val());
            if (old_due_amount < amount) {
                alert('Paid amount less than or equal' + ' ' + old_due_amount);
                $('#amount').val(old_due_amount);
            }


        }
</script>
