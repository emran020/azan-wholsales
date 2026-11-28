    @foreach ($customers as $item)
         <input type="text" class="form-control" name="name" value=" {{ ucfirst($item->name) }} - {{ $item->phone }}" id="add_customer" placeholder="Enter Customers Name/Phone " autocomplete="on">
         <input type="hidden" onchange="getCustomer();" id="customer_id" name="customer_id" value="{{ $item->id }}">
     @endforeach

