<form id="editResellerForm" action="{{ route('admin.resellers.update', $reseller->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')


    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #3c8dbc; font-weight: bold; margin-top: 0;">
                    <i class="fa fa-user"></i> Personal Information
                </h5>
                <input type="hidden" name="status" value="{{ $reseller->status }}" id="edit_status" class="form-control validate" placeholder="Status">
                <div class="md-form mb-6">
                    <label for="edit_name">Name</label>
                    <input type="text" name="name" id="edit_name" value="{{ $reseller->name }}"
                        class="form-control validate" placeholder="Name">
                    <span class="text-danger error-text edit_name_error"></span>
                </div>

                <div class="md-form mb-6">
                    <label for="edit_email">Email Address</label>
                    <input type="email" name="email" id="edit_email" value="{{ $reseller->email }}"
                        class="form-control validate" placeholder="Email">
                    <span class="text-danger error-text edit_email_error" id="edit_email_error"></span>
                </div>
                <div class="md-form mb-6">
                    <label for="edit_phone">Phone</label>
                    <input type="text" name="phone" id="edit_phone" value="{{ $reseller->phone }}"
                        class="form-control validate" placeholder="01xxxxxxxxx" minlength="11" maxlength="11">
                    <span class="text-danger error-text edit_phone_error" id="edit_phone_error"></span>
                </div>
                <div class="md-form mb-6">
                    <label for="edit_nid_no">NID No</label>
                    <input type="text" name="nid_no" id="edit_nid_no" value="{{ $reseller->nid }}"
                        class="form-control validate" placeholder="NID no">
                    <span class="text-danger error-text edit_nid_no_error" id="edit_nid_no_error"></span>
                </div>
                <div class="md-form mb-4">
                    <label for="edit_reseller_percentage">Reseller Percentage</label>
                    <input type="number" name="reseller_percentage" id="edit_reseller_percentage"
                        value="{{ $reseller->reseller_percentage }}" class="form-control validate"
                        placeholder="Reseller Percentage">
                    <span class="text-danger error-text edit_reseller_percentage_error"></span>
                </div>
                <div class="md-form mb-4">
                    <label for="edit_packet_size_id">Packet Type</label>
                    <select name="packet_size_id" id="edit_packet_size_id" class="form-control">
                        <option value="" data-price="">-- Select Packet Type --</option>
                        @foreach ($packetSizes as $packet)
                            <option value="{{ $packet->id }}" data-price="{{ $packet->price }}"
                                {{ $reseller->packet_size_id == $packet->id ? 'selected' : '' }}>
                                {{ $packet->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-danger error-text edit_packet_size_id_error"></span>
                </div>
                <div class="md-form mb-4">
                    <label for="edit_packet_charge">Packet Charge</label>
                    <input type="text" id="edit_packet_charge" class="form-control" readonly
                        value="{{ optional($packetSizes->firstWhere('id', $reseller->packet_size_id))->price }}"
                        placeholder="Select a packet type">
                </div>
                <div class="md-form mb-6">
                    <label for="edit_password">Password</label>
                    <input type="text" name="password" id="edit_password" class="form-control validate" value=""
                        placeholder="Password">
                </div>
           
            </div>
            <div class="col-md-6">
                   <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #00a65a; font-weight: bold; margin-top: 10px;">
                    <i class="fa fa-shopping-cart"></i> Store Information
                </h5>
                <div class="md-form mb-4">
                    <label for="edit_store_logo">Store Logo</label>
                    <input type="file" name="logo" id="edit_store_logo" class="form-control validate" accept="image/*">
                    @if(isset($reseller->resellerStores->logo) && $reseller->resellerStores->logo)
                        <div class="mt-2">
                            <img src="{{ $reseller->resellerStores->logo }}" alt="Store Logo" style="max-height: 50px;">
                        </div>
                    @endif
                </div>
                <div class="md-form mb-4">
                    <label for="edit_store_name">Store Name</label>
                    <input type="text" name="store_name" id="edit_store_name" value="{{ $reseller->resellerStores->store_name ?? '' }}"
                        class="form-control validate" placeholder="Store Name">
                    <span class="text-danger error-text edit_store_name_error"></span>
                </div>
                <div class="md-form mb-4">
                    <label for="edit_store_phone">Store Phone</label>
                    <input type="text" name="store_phone" id="edit_store_phone" value="{{ $reseller->resellerStores->store_phone ?? '' }}"
                        class="form-control validate" placeholder="Store Phone">
                    <span class="text-danger error-text edit_store_phone_error"></span>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="md-form mb-4">
                            <label for="edit_store_type">Store Type</label>
                            <select class="form-control" name="store_type" id="edit_store_type">
                                <option value="">Select Type</option>
                                <option value="Facebook" {{ ($reseller->resellerStores?->store_type ?? '') == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                                <option value="Youtube" {{ ($reseller->resellerStores?->store_type ?? '') == 'Youtube' ? 'selected' : '' }}>Youtube</option>
                                <option value="Instagram" {{ ($reseller->resellerStores?->store_type ?? '') == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                                <option value="Website" {{ ($reseller->resellerStores?->store_type ?? '') == 'Website' ? 'selected' : '' }}>Website</option>
                                <option value="Other" {{ ($reseller->resellerStores?->store_type ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            <span class="text-danger error-text edit_store_type_error"></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="md-form mb-4">
                            <label for="edit_store_url">Store Url</label>
                            <input type="url" name="store_url" id="edit_store_url" value="{{ $reseller->resellerStores->store_url ?? '' }}" Class="form-control validate"
                                placeholder="Store Url">
                            <span class="text-danger error-text edit_store_url_error"></span>
                        </div>
                    </div>
                </div>
            </div>
                   <div class="col-md-6">
                                <h5 style="background: #f4f4f4; padding: 10px; border-left: 5px solid #00a65a; font-weight: bold; margin-top: 10px;">
                                    <i class="fa fa-truck"></i> Store Shipping Charges Information
                                    <label for="shipping_charge_disable" style="font-weight: normal; float: right; font-size: 13px; margin-top: -5px;">
                                        <input type="checkbox" name="shipping_charge_disable" id="shipping_charge_disable" value="1" @if($reseller->resellerStores->shipping_charge_disable ?? false) checked @endif> Disable
                                    </label>
                                </h5>
                                <div class="md-form mb-4">
                                    <label for="dhaka_inside">Dhaka Inside</label>
                                    <input type="number" name="dhaka_inside" id="dhaka_inside" value="{{ $reseller->resellerStores->dhaka_inside ?? '' }}"
                                        Class="form-control validate" placeholder="Dhaka Inside">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="dhaka_outside">Dhaka Outside</label>
                                    <input type="number" name="dhaka_outside" id="dhaka_outside" value="{{ $reseller->resellerStores->dhaka_outside ?? '' }}"
                                        Class="form-control validate" placeholder="Dhaka Outside">
                                </div>
                            </div>
        </div>

    </div>

    <div class="modal-footer">
        <button class="btn btn-primary">Update Reseller</button>
    </div>
</form>

<script>
    $('#edit_packet_size_id').on('change', function () {
        $('#edit_packet_charge').val($(this).find('option:selected').data('price') || '');
    });
</script>
