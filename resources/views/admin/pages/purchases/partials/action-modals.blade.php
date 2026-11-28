    {{-- Start Insert Modal --}}

    <div class="modal fade" id="addPaymentForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Add Payment --}}
                <form action="{{ route('admin.purchase.payment') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Please fill in the information below. The field labels marked with * are required input fields.
                        </p>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group has-feedback">
                                    <label for="date">Date *</label>
                                    <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                        class="form-control" id="date">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="reference_no">Reference No</label>
                                    <input type="text" name="reference_no" value="" class="form-control"
                                        id="reference_no">
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div id="payments">

                            <div class="well well-sm well_1">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="payment">
                                                <div class="form-group has-feedback">
                                                    <label for="amount">Amount *</label>
                                                    <input name="amount" type="number" id="amount" value=""
                                                        class="form-control" onClick="amount_null()"
                                                        onkeyup="maxValue()">
                                                    <input type="hidden" id="old_due_amount" name="old_due_amount"
                                                        value="">
                                                    <input type="hidden" id="paid_amount" name="paid_amount"
                                                        value="">
                                                    <input type="hidden" id="total_amount" name="total_amount"
                                                        value="">
                                                    <input type="hidden" id="supplierId" name="supplier_id"
                                                        value="">
                                                    <input type="hidden" id="pId" name="purchase_id"
                                                        value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group has-feedback">
                                                <label for="paid_by">Paying by *</label>
                                                <select name="paid_by" id="paid_by" class="form-control"
                                                    onchange="payingBy()">
                                                    <option value="cash">Cash</option>
                                                    <option value="Bkash">Bkash</option>
                                                    <option value="Nagad">Nagad</option>
                                                    <option value="Rocket">Rocket</option>
                                                    <option value="gift_card">Gift Card</option>
                                                    <option value="CC">Credit Card</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <span id="credit_card"></span>

                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="attachment">Attachment</label>
                            <span class="file-input file-input-new">
                                <div class="input-group ">
                                    <div class="input-group-btn">
                                        <input id="attachment" type="file" data-browse-label="Browse ..."
                                            name="userfile" data-show-upload="false" data-show-preview="false"
                                            class="form-control file">
                                    </div>
                                </div>
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="note">Note</label>
                            <div class="">
                                <textarea name="note" cols="40" rows="10" class="form-control" id="note" dir="ltr"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Add Payment" class="btn btn-primary" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()"> 
                    </div>
                </form>
                {{-- End Add Payment --}}
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Purcchase Details --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <span id="details_content"></span>

            </div>
        </div>
    </div>
    {{-- End Purcchase Details --}}

    {{-- Start Payment Details --}}
    <div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Payment Details</h4>
                </div>
                <div class="modal-body">

                    <span id="payment_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    {{-- End Payment Details --}}


    <!-- Start Edit Supplier payment Modal -->
    <div class="modal fade" id="modalEditSupplierPayment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Supplier Payments</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="editPayments">

                </div>

            </div>
        </div>
    </div>

