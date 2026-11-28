<form action="{{ route('admin.currencies.update', $currency->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-4">
            <label for="code">Currency Code</label>
            <input type="text" id="code" name="code" value="{{$currency->code}}" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label for="currency_name">Currency Name</label>
            <input type="text" id="currency_name" value="{{$currency->currency_name}}" name="currency_name" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label for="exchange_rate">Exchange Rate</label>
            <input type="text" id="exchange_rate" value="{{$currency->exchange_rate}}" name="exchange_rate" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label for="symbol">Symbol</label>
            <input type="text" id="symbol" name="symbol" value="{{$currency->symbol}}" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <input type="checkbox" id="auto_update" name="1">
            <label for="auto_update">Auto Update Rate</label>
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Currencies</button>
    </div>

</form>
