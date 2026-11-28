@extends('admin.layouts.master')
@section('title') Generics @endsection

@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="#">Settings</a></li>
            <li class="active">Generics</li>
        </ul>
    </div>
</div>

<div class="box">
    {{-- Header --}}
    <div class="box-header" style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); border-radius:8px; padding:8px 12px; display:inline-flex; align-items:center; justify-content:center;">
                <i class="fa fa-flask" style="color:#fff; font-size:18px;"></i>
            </div>
            <div>
                <h2 style="margin:0; font-size:18px; font-weight:700; color:#2d3748;">Generics</h2>
                <small style="color:#718096;">Manage pharmaceutical generic names</small>
            </div>
        </div>
        @can('generics-create')
        <a href="{{ route('admin.generics.create') }}"
           style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:#fff; border:none; border-radius:8px; padding:9px 18px; font-size:13px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(102,126,234,.35);">
            <i class="fa fa-plus"></i> Add Generic
        </a>
        @endcan
    </div>

    <div class="box-content" style="padding:20px;">

        {{-- Alert --}}
        @include('admin.alert_message')

        {{-- Search & Filter --}}
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px; margin-bottom:20px;">
            <form method="GET" action="{{ route('admin.generics.index') }}" style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;">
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
                    <a href="{{ route('admin.generics.index') }}" class="btn btn-default" style="border-radius:7px; padding:7px 14px;">
                        <i class="fa fa-refresh"></i>
                    </a>
                </div>
            </form>
        </div>

        {{-- Stats Cards --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:14px; margin-bottom:20px;">
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; border-left:4px solid #667eea;">
                <div style="font-size:22px; font-weight:700; color:#667eea;">{{ $generics->total() }}</div>
                <div style="font-size:12px; color:#718096; font-weight:500;">Total</div>
            </div>
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 16px; border-left:4px solid #48bb78;">
                <div style="font-size:22px; font-weight:700; color:#48bb78;">{{ $generics->getCollection()->where('status','active')->count() }}</div>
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
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0;">Generic Name</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center;">Products</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center;">Controlled</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center;">Antibiotics</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center;">Status</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center;">Approval</th>
                            <th style="font-size:12px; font-weight:700; color:#4a5568; padding:12px 16px; border-bottom:2px solid #e2e8f0; text-align:center; width:150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($generics as $generic)
                        @php
                            $productCount = (int) ($generic->products_count ?? 0);
                        @endphp
                        <tr style="transition:background .15s;" onmouseover="this.style.background='#f7fafc'" onmouseout="this.style.background=''">
                            <td style="padding:12px 16px; vertical-align:middle; color:#718096; font-size:13px;">
                                {{ $generics->firstItem() + $loop->index }}
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle;">
                                <div style="font-weight:600; color:#2d3748; font-size:14px;">{{ $generic->name }}</div>
                                @if($generic->brief_description)
                                    <div style="font-size:12px; color:#718096; margin-top:2px; max-width:350px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                        {{ strip_tags($generic->brief_description) }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                <button type="button"
                                        class="js-show-generic-products"
                                        data-url="{{ route('admin.generics.show', $generic->id) }}"
                                        data-medicine-url="{{ route('admin.medicine-products.index', ['generic_id' => $generic->id]) }}"
                                        data-generic-name="{{ $generic->name }}"
                                        style="background:{{ $productCount > 0 ? '#ebf4ff' : '#edf2f7' }}; color:{{ $productCount > 0 ? '#2b6cb0' : '#718096' }}; border:1px solid {{ $productCount > 0 ? '#bee3f8' : '#e2e8f0' }}; font-size:11px; font-weight:700; padding:3px 11px; border-radius:20px; cursor:pointer; display:inline-flex; align-items:center; gap:5px;"
                                        title="Show products for {{ $generic->name }}">
                                    <i class="fa fa-medkit"></i> {{ $productCount }}
                                </button>
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                @if($generic->is_controlled)
                                    <span style="background:#fed7d7; color:#c53030; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px;">
                                        <i class="fa fa-exclamation-triangle"></i> Yes
                                    </span>
                                @else
                                    <span style="background:#e2e8f0; color:#718096; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px;">No</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                @if($generic->is_antibiotics)
                                    <span style="background:#fefcbf; color:#744210; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px;">
                                        <i class="fa fa-medkit"></i> Yes
                                    </span>
                                @else
                                    <span style="background:#e2e8f0; color:#718096; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px;">No</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                @if($generic->status === 'active')
                                    <span onclick="getGenericID({{ $generic->id }})" data-toggle="modal" data-target="#deactivateModal"
                                          style="background:#c6f6d5; color:#276749; font-size:11px; font-weight:600; padding:4px 12px; border-radius:20px; cursor:pointer; display:inline-block;">
                                        <i class="fa fa-check-circle"></i> Active
                                    </span>
                                @else
                                    <span onclick="getGenericID({{ $generic->id }})" data-toggle="modal" data-target="#activateModal"
                                          style="background:#fed7d7; color:#9b2c2c; font-size:11px; font-weight:600; padding:4px 12px; border-radius:20px; cursor:pointer; display:inline-block;">
                                        <i class="fa fa-times-circle"></i> Inactive
                                    </span>
                                @endif
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                @php
                                    $approvalColors = ['new'=>['#bee3f8','#2b6cb0'],'approved'=>['#c6f6d5','#276749'],'rejected'=>['#fed7d7','#9b2c2c']];
                                    $c = $approvalColors[$generic->approval_status] ?? ['#e2e8f0','#4a5568'];
                                @endphp
                                <span style="background:{{ $c[0] }}; color:{{ $c[1] }}; font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; text-transform:capitalize;">
                                    {{ $generic->approval_status }}
                                </span>
                            </td>
                            <td style="padding:12px 16px; vertical-align:middle; text-align:center;">
                                <div style="display:flex; gap:6px; justify-content:center;">
                                    <button type="button"
                                            class="js-show-generic-products"
                                            data-url="{{ route('admin.generics.show', $generic->id) }}"
                                            data-medicine-url="{{ route('admin.medicine-products.index', ['generic_id' => $generic->id]) }}"
                                            data-generic-name="{{ $generic->name }}"
                                            style="width:30px; height:30px; border-radius:7px; background:#e6fffa; color:#2c7a7b; border:none; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; font-size:13px;"
                                            title="Show Products ({{ $productCount }})">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    @can('generics-edit')
                                    <a href="{{ route('admin.generics.edit', $generic->id) }}"
                                       style="width:30px; height:30px; border-radius:7px; background:#ebf4ff; color:#3182ce; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; font-size:13px;"
                                       title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    @endcan
                                    @can('generics-delete')
                                    <button onclick="confirmDelete({{ $generic->id }})"
                                            style="width:30px; height:30px; border-radius:7px; background:#fff5f5; color:#e53e3e; border:none; cursor:pointer; font-size:13px;"
                                            title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <form id="delete-generic-{{ $generic->id }}" action="{{ route('admin.generics.destroy', $generic->id) }}" method="POST" style="display:none;">
                                        @csrf @method('DELETE')
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align:center; padding:40px; color:#a0aec0;">
                                <i class="fa fa-flask" style="font-size:32px; margin-bottom:10px; display:block; opacity:.4;"></i>
                                No generics found. <a href="{{ route('admin.generics.create') }}">Add the first one</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($generics->hasPages())
        <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div style="font-size:13px; color:#718096;">
                Showing {{ $generics->firstItem() }} – {{ $generics->lastItem() }} of {{ $generics->total() }} generics
            </div>
            {{ $generics->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Activate Modal --}}
<div class="modal fade" id="activateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#c6f6d5;">
                <h5 class="modal-title" style="color:#276749; font-weight:700;"><i class="fa fa-check-circle"></i> Activate Generic</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.generics.status') }}" method="POST">
                @csrf
                <input type="hidden" name="generic_id" id="activate_generic_id">
                <input type="hidden" name="status" value="active">
                <div class="modal-body"><p>Activate this generic?</p></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm">Activate</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Deactivate Modal --}}
<div class="modal fade" id="deactivateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#fed7d7;">
                <h5 class="modal-title" style="color:#9b2c2c; font-weight:700;"><i class="fa fa-times-circle"></i> Deactivate Generic</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.generics.status') }}" method="POST">
                @csrf
                <input type="hidden" name="generic_id" id="deactivate_generic_id">
                <input type="hidden" name="status" value="inactive">
                <div class="modal-body"><p>Deactivate this generic?</p></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm">Deactivate</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- Generic Products Modal --}}
<style>
    .select2-drop, .select2-dropdown { z-index: 9999 !important; }
</style>
<div class="modal fade" id="genericProductsModal" role="dialog" aria-labelledby="genericProductsModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="width:94%; max-width:1080px;">
        <div class="modal-content" style="border-radius:12px; overflow:hidden; border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); border:none; padding:15px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:.9; font-size:22px;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="genericProductsModalTitle" style="color:#fff; font-weight:700; font-size:16px; margin:0;">
                    <i class="fa fa-medkit"></i> Products of <span id="genericProductsModalName">Generic</span>
                </h4>
            </div>
            <div class="modal-body" id="genericProductsModalBody" style="padding:18px 20px;">
                <div style="text-align:center; padding:35px; color:#718096;">
                    <i class="fa fa-spinner fa-spin fa-2x"></i>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #e2e8f0; padding:12px 20px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    @canany(['medicine-products-list', 'medicine-products-create', 'medicine-products-edit', 'medicine-products-delete'])
                        <a href="#" id="genericProductsFullListLink" class="btn btn-info btn-sm" style="border-radius:7px; font-weight:600;">
                            <i class="fa fa-external-link"></i> Open in Medicine Products
                        </a>
                    @endcanany
                </div>
                <div style="display:flex; gap:8px; align-items:center;">
                    @canany(['generics-edit', 'medicine-products-edit', 'products-edit'])
                        <button type="button"
                                id="js-assign-generic-categories-btn"
                                class="btn btn-primary btn-sm"
                                style="border-radius:7px; font-weight:600; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); border:none; padding:6px 14px;">
                            <i class="fa fa-check-circle"></i> Assign Categories
                        </button>
                    @endcanany
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="border-radius:7px; font-weight:600;">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function getGenericID(id) {
        $('#activate_generic_id').val(id);
        $('#deactivate_generic_id').val(id);
    }

    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this generic? This action cannot be undone.')) {
            document.getElementById('delete-generic-' + id).submit();
        }
    }

    var selectedGenericProductIds = {};
    var selectedGenericCategoryIds = [];
    var initialAssignedGenericProductCount = 0;

    function syncGenericProductSelectionUI() {
        var $checkboxes = $('#genericProductsModalBody .js-generic-product-checkbox');
        var $selectAll = $('#js-generic-select-all-products');
        var visibleCount = $checkboxes.length;
        var visibleCheckedCount = 0;

        $checkboxes.each(function () {
            var pid = String($(this).val());
            var isChecked = !!selectedGenericProductIds[pid];
            $(this).prop('checked', isChecked);
            $(this).closest('tr').css('background-color', isChecked ? '#f0f9ff' : '');
            if (isChecked) {
                visibleCheckedCount++;
            }
        });

        if ($selectAll.length) {
            if (visibleCount === 0) {
                $selectAll.prop('checked', false).prop('indeterminate', false);
            } else {
                $selectAll.prop('checked', visibleCheckedCount === visibleCount);
                $selectAll.prop('indeterminate', visibleCheckedCount > 0 && visibleCheckedCount < visibleCount);
            }
        }

        var totalSelected = Object.keys(selectedGenericProductIds).length;
        $('#js-generic-selected-count').text(totalSelected);
        if (totalSelected > 0) {
            $('#js-generic-selected-badge').show();
        } else {
            $('#js-generic-selected-badge').hide();
        }
    }

    function applyAssignedProductIds(assignedIds) {
        selectedGenericProductIds = {};
        initialAssignedGenericProductCount = $.isArray(assignedIds) ? assignedIds.length : 0;
        if ($.isArray(assignedIds)) {
            $.each(assignedIds, function (_, pid) {
                selectedGenericProductIds[String(pid)] = true;
            });
        }
    }

    function applyAssignedCategoryIds(assignedIds) {
        selectedGenericCategoryIds = [];
        if ($.isArray(assignedIds)) {
            $.each(assignedIds, function (_, cid) {
                selectedGenericCategoryIds.push(String(cid));
            });
        }
    }

    function getSelectedModalCategoryIds() {
        var $catSelect = $('#generic_modal_category_id');
        if (!$catSelect.length) {
            return [];
        }
        if ($.fn.select2 && $catSelect.data('select2')) {
            return $catSelect.select2('val') || [];
        }
        return $catSelect.val() || [];
    }

    function initModalCategorySelect() {
        var $catSelect = $('#generic_modal_category_id');
        if (!$catSelect.length) {
            return;
        }
        $catSelect.val(selectedGenericCategoryIds);
        if ($.fn.select2) {
            $catSelect.select2({
                placeholder: 'Select Categories...',
                width: '100%'
            });
            $catSelect.select2('val', selectedGenericCategoryIds);
        }
    }

    function loadGenericProductsModal(url, data, seedAssignedProducts) {
        var $body = $('#genericProductsModalBody');
        if (!seedAssignedProducts && $('#generic_modal_category_id').length) {
            selectedGenericCategoryIds = getSelectedModalCategoryIds();
        }
        $body.html('<div style="text-align:center; padding:35px; color:#718096;"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');

        $.ajax({
            url: url,
            type: 'GET',
            data: data || {},
            dataType: 'json',
            success: function (res) {
                if (res.generic_name) {
                    $('#genericProductsModalName').text(res.generic_name);
                }
                if (seedAssignedProducts) {
                    applyAssignedProductIds(res.assigned_product_ids || []);
                    applyAssignedCategoryIds(res.assigned_category_ids || []);
                }
                $body.html(res.html || '<div class="alert alert-warning" style="margin:0;">No products found.</div>');
                initModalCategorySelect();
                syncGenericProductSelectionUI();
            },
            error: function () {
                $body.html('<div class="alert alert-danger" style="margin:0;">Failed to load products for this generic. Please try again.</div>');
            }
        });
    }

    $(document).on('click', '.js-show-generic-products', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var url = $btn.data('url');
        var medicineUrl = $btn.data('medicine-url');
        var genericName = $btn.data('generic-name');

        selectedGenericProductIds = {};
        selectedGenericCategoryIds = [];
        initialAssignedGenericProductCount = 0;

        $('#genericProductsModalName').text(genericName || 'Generic');
        $('#genericProductsFullListLink').attr('href', medicineUrl || '#');
        $('#genericProductsModal').modal('show');

        loadGenericProductsModal(url, {}, true);
    });

    $(document).on('change', '#generic_modal_category_id', function () {
        var val = $(this).val();
        if (val && val.length > 0) {
            $('#generic_modal_category_error').hide().text('');
        }
    });

    $(document).on('change', '#js-generic-select-all-products', function () {
        var shouldCheck = $(this).is(':checked');
        $('#genericProductsModalBody .js-generic-product-checkbox').each(function () {
            var pid = String($(this).val());
            if (shouldCheck) {
                selectedGenericProductIds[pid] = true;
            } else {
                delete selectedGenericProductIds[pid];
            }
        });
        if (Object.keys(selectedGenericProductIds).length > 0) {
            $('#generic_modal_product_error').hide().text('');
        }
        syncGenericProductSelectionUI();
    });

    $(document).on('change', '.js-generic-product-checkbox', function () {
        var pid = String($(this).val());
        if ($(this).is(':checked')) {
            selectedGenericProductIds[pid] = true;
            $('#generic_modal_product_error').hide().text('');
        } else {
            delete selectedGenericProductIds[pid];
        }
        syncGenericProductSelectionUI();
    });

    $(document).on('click', '.js-generic-clear-selection', function (e) {
        e.preventDefault();
        selectedGenericProductIds = {};
        syncGenericProductSelectionUI();
    });

    $(document).on('click', '#js-assign-generic-categories-btn', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var $root = $('#generic-products-modal-root');
        var assignUrl = $root.data('assign-url');
        if (!assignUrl) {
            return;
        }

        $('#generic_modal_category_error').hide().text('');
        $('#generic_modal_product_error').hide().text('');
        $('#generic_modal_success_alert').hide().text('');

        var categoryIds = getSelectedModalCategoryIds();
        var productIds = Object.keys(selectedGenericProductIds);
        var allowUncheckAll = productIds.length === 0 && initialAssignedGenericProductCount > 0;
        var hasError = false;

        if (!allowUncheckAll && (!categoryIds || categoryIds.length === 0)) {
            $('#generic_modal_category_error').text('Please select at least one category.').show();
            hasError = true;
        }

        if (!allowUncheckAll && (!productIds || productIds.length === 0)) {
            $('#generic_modal_product_error').text('Please select at least one product.').show();
            hasError = true;
        }

        if (hasError) {
            return;
        }

        var currentKeyword = $('.js-generic-products-search-form input[name="keyword"]').val() || '';
        var currentPage = parseInt($('#genericProductsModalBody .js-generic-products-pagination .active span').first().text(), 10) || 1;
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: assignUrl,
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('meta[name="_token"]').attr('content')
            },
            data: {
                category_id: categoryIds,
                product_ids: productIds,
                keyword: currentKeyword,
                page: currentPage
            },
            success: function (res) {
                applyAssignedProductIds(res.assigned_product_ids || []);
                applyAssignedCategoryIds(res.assigned_category_ids || []);

                if (res.html) {
                    $('#genericProductsModalBody').html(res.html);
                    initModalCategorySelect();
                    syncGenericProductSelectionUI();
                }

                if (res.message) {
                    var $alert = $('#generic_modal_success_alert');
                    $alert.removeClass('alert-success alert-info')
                        .addClass(res.already_assigned ? 'alert-info' : 'alert-success')
                        .text(res.message)
                        .fadeIn(150);
                }
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var errs = xhr.responseJSON.errors;
                    var catMsgs = [];
                    var prodMsgs = [];

                    $.each(errs, function (field, messages) {
                        if (field === 'category_id' || field.indexOf('category_id.') === 0) {
                            catMsgs = catMsgs.concat(messages);
                        } else if (field === 'product_ids' || field.indexOf('product_ids.') === 0) {
                            prodMsgs = prodMsgs.concat(messages);
                        }
                    });

                    if (catMsgs.length > 0) {
                        $('#generic_modal_category_error').text(catMsgs[0]).show();
                    }
                    if (prodMsgs.length > 0) {
                        $('#generic_modal_product_error').text(prodMsgs[0]).show();
                    }
                } else {
                    $('#generic_modal_product_error').text('Failed to assign categories. Please try again.').show();
                }
            },
            complete: function () {
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
    });

    $(document).on('submit', '.js-generic-products-search-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        loadGenericProductsModal($form.attr('action'), $form.serialize());
    });

    $(document).on('click', '.js-generic-products-reset', function (e) {
        e.preventDefault();
        loadGenericProductsModal($(this).data('url'));
    });

    $(document).on('click', '#genericProductsModalBody .js-generic-products-pagination a', function (e) {
        e.preventDefault();
        var pageUrl = $(this).attr('href');
        if (pageUrl && pageUrl !== '#') {
            loadGenericProductsModal(pageUrl);
        }
    });
</script>
@endpush
