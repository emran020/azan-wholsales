@extends('admin.layouts.master')
@section('title') Product Forms @endsection

@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="#">Settings</a></li>
            <li class="active">Product Forms</li>
        </ul>
    </div>
</div>

<div class="box">
    <div class="box-header" style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%); border-radius:8px; padding:8px 12px; display:inline-flex; align-items:center; justify-content:center;">
                <i class="fa fa-th-large" style="color:#fff; font-size:18px;"></i>
            </div>
            <div>
                <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">Product Forms</h2>
                <small style="color:#718096;">Manage product dosage forms (Tablet, Capsule, Syrup, etc.)</small>
            </div>
        </div>
        @can('product-forms-create')
        <button data-toggle="modal" data-target="#addProductFormModal"
                style="background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%); color:#fff; border:none; border-radius:8px; padding:9px 18px; font-size:13px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(79,172,254,.35);">
            <i class="fa fa-plus"></i> Add Product Form
        </button>
        @endcan
    </div>

    <div class="box-content" style="padding:20px;">
        @include('admin.alert_message')

        {{-- Search --}}
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px; margin-bottom:20px;">
            <form method="GET" action="{{ route('admin.product_forms.index') }}" style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:600; color:#4a5568; margin-bottom:4px; display:block;">Search</label>
                    <div style="position:relative;">
                        <i class="fa fa-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#a0aec0;"></i>
                        <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Search by name..."
                               class="form-control" style="padding-left:32px; border-radius:7px; border:1px solid #cbd5e0;">
                    </div>
                </div>
                <div style="min-width:110px;">
                    <label style="font-size:12px; font-weight:600; color:#4a5568; margin-bottom:4px; display:block;">Per Page</label>
                    <select name="per_page" class="form-control" style="border-radius:7px; border:1px solid #cbd5e0;">
                        @foreach([25, 50, 100] as $n)
                            <option value="{{ $n }}" {{ $per_page == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:flex; gap:8px;">
                    <button type="submit" class="btn btn-primary" style="border-radius:7px; padding:7px 18px; font-weight:600;">
                        <i class="fa fa-search"></i> Search
                    </button>
                    <a href="{{ route('admin.product_forms.index') }}" class="btn btn-default" style="border-radius:7px; padding:7px 14px;">
                        <i class="fa fa-refresh"></i>
                    </a>
                </div>
            </form>
        </div>

        {{-- Stats --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:14px; margin-bottom:20px;">
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; border-left:4px solid #4facfe;">
                <div style="font-size:22px; font-weight:700; color:#4facfe;">{{ $productForms->total() }}</div>
                <div style="font-size:12px; color:#718096; font-weight:500;">Total Forms</div>
            </div>
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; border-left:4px solid #48bb78;">
                <div style="font-size:22px; font-weight:700; color:#48bb78;">{{ $productForms->getCollection()->where('status','active')->count() }}</div>
                <div style="font-size:12px; color:#718096; font-weight:500;">Active (this page)</div>
            </div>
        </div>

        {{-- Table --}}
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; overflow:hidden;">
            <div class="table-responsive">
                <table class="table table-hover" style="margin:0;">
                    <thead>
                        <tr style="background:linear-gradient(135deg,#f7fafc 0%,#edf2f7 100%);">
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; width:50px;">#</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0;">Form Name</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0;">Name (Bangla)</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0;">Description</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center;">Status</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center; width:100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productForms as $form)
                        <tr onmouseover="this.style.background='#f7fafc'" onmouseout="this.style.background=''">
                            <td style="padding:12px 16px; vertical-align:middle; color:#718096; font-size:13px;">
                                {{ $productForms->firstItem() + $loop->index }}
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle;">
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <div style="width:32px; height:32px; background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%); border-radius:7px; display:flex; align-items:center; justify-content:center;">
                                        <i class="fa fa-th-large" style="color:#fff; font-size:12px;"></i>
                                    </div>
                                    <span style="font-weight:600; color:#2d3748; font-size:14px;">{{ $form->name }}</span>
                                </div>
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; color:#4a5568;">{{ $form->name_bn ?? '—' }}</td>
                            <td style="padding:12px 16px; vertical-align:middle; color:#718096; font-size:13px; max-width:250px;">
                                {{ $form->description ? \Str::limit($form->description, 60) : '—' }}
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                @if($form->status === 'active')
                                    <span onclick="getFormID({{ $form->id }})" data-toggle="modal" data-target="#deactivateFormModal"
                                          style="background:#c6f6d5; color:#276749; font-size:11px; font-weight:600; padding:4px 12px; border-radius:20px; cursor:pointer; display:inline-block;">
                                        <i class="fa fa-check-circle"></i> Active
                                    </span>
                                @else
                                    <span onclick="getFormID({{ $form->id }})" data-toggle="modal" data-target="#activateFormModal"
                                          style="background:#fed7d7; color:#9b2c2c; font-size:11px; font-weight:600; padding:4px 12px; border-radius:20px; cursor:pointer; display:inline-block;">
                                        <i class="fa fa-times-circle"></i> Inactive
                                    </span>
                                @endif
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                <div style="display:flex; gap:6px; justify-content:center;">
                                    @can('product-forms-edit')
                                    <button onclick="editProductFormModal({{ $form->id }})" data-toggle="modal" data-target="#editProductFormModal"
                                            style="width:30px; height:30px; border-radius:7px; background:#ebf4ff; color:#3182ce; border:none; cursor:pointer; font-size:13px;" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    @endcan
                                    @can('product-forms-delete')
                                    <button onclick="confirmFormDelete({{ $form->id }})"
                                            style="width:30px; height:30px; border-radius:7px; background:#fff5f5; color:#e53e3e; border:none; cursor:pointer; font-size:13px;" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $form->id }}" action="{{ route('admin.product_forms.destroy', $form->id) }}" method="POST" style="display:none;">
                                        @csrf @method('DELETE')
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:#a0aec0;">
                                <i class="fa fa-th-large" style="font-size:32px; margin-bottom:10px; display:block; opacity:.4;"></i>
                                No product forms found.
                                @can('product-forms-create')
                                <a href="#" data-toggle="modal" data-target="#addProductFormModal">Add the first one</a>.
                                @endcan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($productForms->hasPages())
        <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div style="font-size:13px; color:#718096;">
                Showing {{ $productForms->firstItem() }} – {{ $productForms->lastItem() }} of {{ $productForms->total() }} product forms
            </div>
            {{ $productForms->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="addProductFormModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%); border:none; padding:16px 20px;">
                <h5 class="modal-title" style="color:#fff; font-weight:700; margin:0;">
                    <i class="fa fa-plus-circle"></i> Add Product Form
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:.9; font-size:20px;">&times;</button>
            </div>
            <form action="{{ route('admin.product_forms.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding:24px;">
                    <div class="form-group">
                        <label style="font-weight:600; color:#4a5568; font-size:13px;">Form Name <span style="color:#e53e3e;">*</span></label>
                        <input type="text" name="name" class="form-control" style="border-radius:7px;" placeholder="e.g. Tablet, Capsule, Syrup" required>
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600; color:#4a5568; font-size:13px;">Form Name (Bangla)</label>
                        <input type="text" name="name_bn" class="form-control" style="border-radius:7px;" placeholder="বাংলা নাম">
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600; color:#4a5568; font-size:13px;">Description</label>
                        <textarea name="description" rows="3" class="form-control" style="border-radius:7px;" placeholder="Brief description..."></textarea>
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600; color:#4a5568; font-size:13px;">Description (Bangla)</label>
                        <textarea name="description_bn" rows="3" class="form-control" style="border-radius:7px;" placeholder="বাংলা বিবরণ..."></textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label style="font-weight:600; color:#4a5568; font-size:13px;">Status</label>
                        <select name="status" class="form-control" style="border-radius:7px;">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e2e8f0; padding:16px 20px; justify-content:flex-end; gap:8px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius:7px; font-weight:600;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="border-radius:7px; font-weight:600; background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%); border:none;">
                        <i class="fa fa-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editProductFormModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%); border:none; padding:16px 20px;">
                <h5 class="modal-title" style="color:#fff; font-weight:700; margin:0;">
                    <i class="fa fa-edit"></i> Edit Product Form
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:.9; font-size:20px;">&times;</button>
            </div>
            <div id="editProductFormContent"></div>
        </div>
    </div>
</div>

{{-- Activate Modal --}}
<div class="modal fade" id="activateFormModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#c6f6d5;">
                <h5 class="modal-title" style="color:#276749; font-weight:700;"><i class="fa fa-check-circle"></i> Activate</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.product_forms.status') }}" method="POST">
                @csrf
                <input type="hidden" name="product_form_id" id="activate_form_id">
                <input type="hidden" name="status" value="active">
                <div class="modal-body"><p>Activate this product form?</p></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm">Activate</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Deactivate Modal --}}
<div class="modal fade" id="deactivateFormModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fed7d7;">
                <h5 class="modal-title" style="color:#9b2c2c; font-weight:700;"><i class="fa fa-times-circle"></i> Deactivate</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.product_forms.status') }}" method="POST">
                @csrf
                <input type="hidden" name="product_form_id" id="deactivate_form_id">
                <input type="hidden" name="status" value="inactive">
                <div class="modal-body"><p>Deactivate this product form?</p></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm">Deactivate</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editProductFormModal(id) {
        $.ajax({
            url: '{{ URL::route("admin.product_forms.edit", "ID") }}'.replace('ID', id),
            type: 'GET',
            success: function(data) {
                $('#editProductFormContent').html(data.html);
            },
            error: function() {
                alert('Server error. Please try again.');
            }
        });
    }

    function getFormID(id) {
        $('#activate_form_id').val(id);
        $('#deactivate_form_id').val(id);
    }

    function confirmFormDelete(id) {
        if (confirm('Are you sure you want to delete this product form?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endpush
