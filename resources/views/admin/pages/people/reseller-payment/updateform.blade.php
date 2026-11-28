<form action="{{ route('admin.customers-payment.update', $data['customer_payment']->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="customer">Customer Name</label>
                    <select name="customer" id="customer" class="form-control">
                        @foreach ($data['customer'] as $item)
                            <option value="{{ $item->id }}" {{ (  $item->id == $data['customer_payment']->customer_id) ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                    <input type="text" name="amount" id="amount"   value="{{ $data['customer_payment']->amount }}" class="form-control validate" required>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                    <input type="date" name="date" id="date"  value="{{ $data['customer_payment']->date }}" class="form-control validate">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="payment_type">Payment Type</label>
                    <select name="paid_by" id="edit_paid_by" class="form-control" onchange="editPayingBy()">
                        <option value="Cash" {{ 'Cash' == $data['customer_payment']->paid_by ? 'selected' : '' }}>
                            Cash</option>
                        <option value="Online" {{ 'Online' == $data['customer_payment']->paid_by ? 'selected' : '' }}>
                            Online Payment</option>
                        <option value="Cheque"
                            {{ 'Cheque' == $data['customer_payment']->paid_by ? 'selected' : '' }}>Cheque</option>
                        <option value="Bkash"
                            {{ 'Bkash' == $data['customer_payment']->paid_by ? 'selected' : '' }}>Bkash</option>
                        <option value="Nagad"
                            {{ 'Nagad' == $data['customer_payment']->paid_by ? 'selected' : '' }}>Nagad</option>
                        <option value="Rocket"
                            {{ 'Rocket' == $data['customer_payment']->paid_by ? 'selected' : '' }}>Rocket
                        </option>
                        <option value="gift_card"
                            {{ 'gift_card' == $data['customer_payment']->paid_by ? 'selected' : '' }}>gift_card
                        </option>
                        <option value="CC" {{ 'CC' == $data['customer_payment']->paid_by ? 'selected' : '' }}>
                            Credit Card</option>
                        <option value="Cheque"
                            {{ 'Cheque' == $data['customer_payment']->paid_by ? 'selected' : '' }}>Cheque
                        </option>
                        <option value="other"
                            {{ 'other' == $data['customer_payment']->paid_by ? 'selected' : '' }}>other
                        </option>
                    </select>
                </div>
                <span id="edit_credit_card"></span>
                <span id="edit_payment_method">
                    @switch($data['customer_payment']->paid_by)
                        @case('CC')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input name="pcc_no" type="number" id="edit_pcc_no_1" class="form-control"
                                            placeholder="Credit Card No" value="{{ $data['customer_payment']->pcc_no }}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">

                                        <input name="pcc_holder" type="text" id="edit_pcc_holder_1" class="form-control"
                                            placeholder="Holder Name" value="{{ $data['customer_payment']->pcc_holder }}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">

                                        <input name="phone" type="number" id="edit_phone" class="form-control"
                                            placeholder="Phone Number" value="{{ $data['customer_payment']->phone }}"
                                            required>
                                    </div>
                                </div>
                            </div>
                        @break

                        @case('Check')
                            <div class="form-group"><label for="cheque_no_1">Cheque No</label>
                                <input name="cheque_no" type="number" id="edit_cheque_no" class="form-control cheque_no"
                                    value="{{ $data['customer_payment']->cheque_no }}" required
                                    placeholder="Enter Cheque Number">
                            </div>
                        @break

                        @case('Bkash')
                            <div class="form-group"><label for="edit_mobile_banking">Transaction No</label>
                                <input name="edit_mobile_banking" type="number" id="edit_mobile_banking" class="form-control"
                                    value="{{ $data['customer_payment']->mobile_banking }}" 
                                    placeholder="Enter Transaction Number">
                            </div>
                        @break
                        @case('Nagad')
                        <div class="form-group"><label for="edit_mobile_banking">Transaction No</label>
                            <input name="edit_mobile_banking" type="number" id="edit_mobile_banking" class="form-control"
                                value="{{ $data['customer_payment']->mobile_banking }}" 
                                placeholder="Enter Transaction Number">
                        </div>
                    @break
                    @case('Rocket')
                    <div class="form-group"><label for="edit_mobile_banking">Transaction No</label>
                        <input name="edit_mobile_banking" type="number" id="edit_mobile_banking" class="form-control"
                            value="{{ $data['customer_payment']->mobile_banking }}" 
                            placeholder="Enter Transaction Number">
                    </div>
                @break
                @case('Cash')
                
            @break

                        @default
                    @endswitch
                </span>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                    <input type="text" name="comment" id="comment" value="{{ $data['customer_payment']->note }}" class="form-control validate">
                </div>

                <div class="modal-footer">
                    <input type="submit" name="add_supplier" value="Update Supplier Payment" class="btn btn-primary">
                </div>
            </div>
        </div>
</form>
