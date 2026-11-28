<form action="{{ route('admin.siteupdate', $siteSettings->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="web_id">Select Web*</label>
            <select name="web_id" id="web_id" class="form-control validate" required>
                <option value="" disabled>Select Web</option>
                <option value="1" {{ $siteSettings->web_id == 1 ? 'selected' : '' }}>Saverspharma.com</option>
                <option value="2" {{ $siteSettings->web_id == 2 ? 'selected' : '' }}>Eurasiasupplies.com</option>
                <option value="3" {{ $siteSettings->web_id == 3 ? 'selected' : '' }}>Azanwholesale.com</option>
            </select>
        </div>

        @if ( $siteSettings->title )
            
     
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="code">Title</label>
            <input type="text" id="title" value="{{ $siteSettings->title }}" name="title" class="form-control validate"
                value="">
        </div>
        @endif
        

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
