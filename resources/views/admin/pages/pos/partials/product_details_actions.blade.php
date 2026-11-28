{{-- Product details footer actions — routes mirror the original admin product details modal --}}
<div class="pd-actions">
    <a href="{{ route('admin.product.print-product-label', $result->id) }}" target="_blank"
        class="pd-action-btn pd-action-primary">
        <i class="fa fa-print"></i>
        <span>Print Label</span>
    </a>
    <a href="{{ route('admin.product.edit-product-label', $result->id) }}" target="_blank"
        class="pd-action-btn pd-action-success">
        <i class="fa fa-pencil"></i>
        <span>Edit Label</span>
    </a>
    @can('products-edit')
        <a href="{{ $result->edit_route }}" class="pd-action-btn pd-action-warning" target="_blank">
            <i class="fa fa-edit"></i>
            <span>Edit</span>
        </a>
    @endcan
    <a href="{{ $result->product_type == '1' ? route('admin.product.all_details', $result->id) : route('admin.combo-products.show', $result->id) }}"
        target="_blank" class="pd-action-btn pd-action-info">
        <i class="fa fa-eye"></i>
        <span>Go To Details</span>
    </a>
</div>
