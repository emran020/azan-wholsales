<form action="{{ route('admin.supplier-payment.update', $data['supplier_payment']->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="supplier">Supplier Name</label>
                    <input type="hidden" name="supplier" value="{{ $data['supplier_payment']->supplier_id }}">
                    <select id="edit_supplier" class="form-control" disabled>
                        @foreach ($data['supplier'] as $item)
                            <option value="{{ $item->id }}"
                                {{ $item->id == $data['supplier_payment']->supplier_id ? 'selected' : '' }}>
                                {{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                        <select name="warehouse_id" id="warehouse_id" class="form-control">
                            <option value="">Select Warehouse</option>
                            @foreach ($data['warehouse'] as $item)
                                <option value="{{ $item->id }}" {{ $item->id == $data['supplier_payment']->warehouse_id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>  
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                    <input type="text" name="amount" id="edit_amount" value="{{ $data['supplier_payment']->amount }}"
                        class="form-control validate" required>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                    <input type="date" name="date" id="edit_date" value="{{ $data['supplier_payment']->date }}"
                        class="form-control validate">
                </div>
                <div class="md-form mb-4">
                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="paid_by">Payment Type</label>
                        <select name="paid_by" id="edit_paid_by" class="form-control" onchange="editPayingBy()">
                            <option value="Cash" {{ 'Cash' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>
                                Cash</option>
                            <option value="Cheque"
                                {{ 'Cheque' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>Cheque</option>
                            <option value="Bkash"
                                {{ 'Bkash' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>Bkash</option>
                            <option value="Nagad"
                                {{ 'Nagad' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>Nagad</option>
                            <option value="Rocket"
                                {{ 'Rocket' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>Rocket
                            </option>
                            <option value="bank_transfer"
                                {{ 'bank_transfer' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>Bank Transfer
                            </option>
                            <option value="gift_card"
                                {{ 'gift_card' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>gift_card
                            </option>
                            <option value="CC" {{ 'CC' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>
                                Credit Card</option>
                            <option value="other"
                                {{ 'other' == $data['supplier_payment']->paid_by ? 'selected' : '' }}>other
                            </option>
                        </select>
                    </div>

                    <span id="edit_credit_card">
                    </span>
                    <span id="edit_payment_method">
                    @switch($data['supplier_payment']->paid_by)
                        @case('CC')
                            <div class="row" style="margin-top: 20px;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input name="pcc_no" type="number" id="edit_pcc_no_1" class="form-control"
                                            placeholder="Credit Card No" value="{{ $data['supplier_payment']->pcc_no }}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">

                                        <input name="pcc_holder" type="text" id="edit_pcc_holder_1" class="form-control"
                                            placeholder="Holder Name" value="{{ $data['supplier_payment']->pcc_holder }}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">

                                        <input name="phone" type="number" id="edit_phone" class="form-control"
                                            placeholder="Phone Number" value="{{ $data['supplier_payment']->phone }}"
                                            required>
                                    </div>
                                </div>
                            </div>
                        @break

                        @case('Check')
                            <div class="form-group"><label for="cheque_no_1">Cheque No</label>
                                <input name="cheque_no" type="number" id="edit_cheque_no" class="form-control cheque_no"
                                    value="{{ $data['supplier_payment']->cheque_no }}" required
                                    placeholder="Enter Cheque Number">
                            </div>
                        @break
                      
                        @case('Bkash')
                            <div class="form-group"><label for="edit_mobile_banking">Transaction No</label>
                                <input name="edit_mobile_banking" type="number" id="edit_mobile_banking" class="form-control"
                                    value="{{ $data['supplier_payment']->mobile_banking }}" 
                                    placeholder="Enter Transaction Number">
                            </div>
                        @break
                        @case('Nagad')
                            <div class="form-group"><label for="edit_mobile_banking">Transaction No</label>
                                <input name="edit_mobile_banking" type="number" id="edit_mobile_banking" class="form-control"
                                    value="{{ $data['supplier_payment']->mobile_banking }}" 
                                    placeholder="Enter Transaction Number">
                            </div>
                        @break
                        @case('Rocket')
                            <div class="form-group"><label for="edit_mobile_banking">Transaction No</label>
                                <input name="edit_mobile_banking" type="number" id="edit_mobile_banking" class="form-control"
                                    value="{{ $data['supplier_payment']->mobile_banking }}" 
                                    placeholder="Enter Transaction Number">
                            </div>
                        @break

                        @case('Cash')
                        
                            
                        @break

                        @case('Online')
                        
                            
                        @break

                        @default
                    @endswitch
                </span>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                    <input type="text" name="comment" id="edit_note" value="{{ $data['supplier_payment']->note }}"
                        class="form-control validate">
                </div>

                <div class="modal-footer">
                    <input type="submit" name="add_supplier" value="Update Supplier Payment" class="btn btn-primary">
                </div>
            </div>
        </div>
</form>
