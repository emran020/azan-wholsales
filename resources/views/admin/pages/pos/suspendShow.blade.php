<div class="modal-header modal-primary">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">×</i>
        </button>
        <h4 class="modal-title" id="ajaxModalLabel">
            Suspended Sales </h4>
    </div>
    <div class="modal-body">
        Please click the button below to open
        <div class="row">
            <ul class="">
                <li class="text-center">
                    @forelse ($result as $item)
                    {{-- {{ route('admin.pos.suspend_edit',$item->id) }} --}}
                        <a href="{{ route('admin.pos.suspend_edit',$item->id) }}" class="btn btn-info sus_sale" id="1">
                            <p>{{ $item->reference_note }}</p>
                            <strong>{{ ucfirst($item->customer->name) }}</strong>
                            <br>Date: {{ $item->created_at }}
                            <br>Items: {{ $item->total_qty }}
                            <br>Total:{{ number_format($item->grand_total, 2) }}
                        </a>
                    @empty
                <li>{{ 'No Data Found!!!' }}</li>
                @endforelse
                </li>

            </ul>
        </div>
        <div class="clearfix"></div>
    </div>
