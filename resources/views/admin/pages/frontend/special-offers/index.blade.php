@extends('admin.layouts.master')
@section('title')
    Special Offer
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Frontend</a></li>
                <li class="active">Special Offer</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Special Offer </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('special-offers-create')
                                <li>
                                    <a href="{{ route('admin.special-offers.create') }}"> <i class="fa fa-plus"></i> Add Special
                                        Offer </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please update the information below. The field labels marked with * are
                        required input fields.
                    </p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Banner image</th>
                                    <th>App Banner image</th>
                                    <th>Start Date & Time</th>
                                    <th>End Date & Time</th>
                                    <th>Website Name</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($specialOffers as $key => $specialOffer)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $specialOffer->title }}</td>
                                        <td>{{ $specialOffer->slug }}</td>
                                        <td>
                                            @if($specialOffer->bg_image)
                                                <img src="{{ media_url($specialOffer->bg_image) }}"
                                                    alt="Banner Image" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if($specialOffer->app_bg_image)
                                                <img src="{{ media_url($specialOffer->app_bg_image) }}"
                                                    alt="App Banner Image" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $specialOffer->start_date_time }}</td>
                                        <td>{{ $specialOffer->end_date_time }}</td>
                                        <td>
                                            @if ($specialOffer->web_id == 1)
                                                <span style="color: green;">saverspharma.com</span>
                                            @else
                                                <span style="color: green;">EurasiaSupplies.com</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($specialOffer->status == 1)
                                                <span style="color: green;">Active</span>
                                            @else
                                                <span style="color: red;">Inactive</span>
                                            @endif
                                        </td>
                                        <td style="text-align:center;">
                                            <div
                                                style="display: flex; gap: 5px; justify-content: center; align-items: center;">
                                                @can('special-offers-edit')
                                                    @if ($specialOffer->status == 0)
                                                        <a href="javascript:void(0)" title="Active"
                                                            onclick="if(confirm('Are you sure you want to active this special offer?')) { document.getElementById('activeSpecialOfferForm{{ $specialOffer->id }}').submit(); }">
                                                            <i class="fa fa-toggle-off"></i>
                                                        </a>
                                                        <form id="activeSpecialOfferForm{{ $specialOffer->id }}"
                                                            action="{{ route('admin.special-offers.status') }}" method="post"
                                                            style="display: none;">
                                                            @csrf
                                                            <input type="hidden" name="id"
                                                                value="{{ $specialOffer->id }}">
                                                            <input type="hidden" name="status" value="1">
                                                        </form>
                                                    @elseif ($specialOffer->status == 1)
                                                        <a href="javascript:void(0)" title="Inactive"
                                                            onclick="if(confirm('Are you sure you want to inactive this special offer?')) { document.getElementById('inactiveSpecialOfferForm{{ $specialOffer->id }}').submit(); }">
                                                            <i class="fa fa-toggle-on"></i>
                                                        </a>
                                                        <form id="inactiveSpecialOfferForm{{ $specialOffer->id }}"
                                                            action="{{ route('admin.special-offers.status') }}" method="post"
                                                            style="display: none;">
                                                            @csrf
                                                            <input type="hidden" name="id"
                                                                value="{{ $specialOffer->id }}">
                                                            <input type="hidden" name="status" value="0">
                                                        </form>
                                                    @endif
                                                @endcan
                                                <a href="javascript:void(0)" class="btn btn-info btn-xs btn-view"
                                                    data-id="{{ $specialOffer->id }}" title="View">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @can('special-offers-edit')
                                                    <a href="{{ route('admin.special-offers.edit', $specialOffer->id) }}"
                                                        class="btn btn-primary btn-xs" title="Edit"><i
                                                            class="fa fa-edit"></i></a>
                                                @endcan
                                                @can('special-offers-delete')
                                                    <a href="javascript:void(0)"
                                                        onclick="if(confirm('Are you sure you want to delete this special offer?')) { document.getElementById('deleteSpecialOfferForm{{ $specialOffer->id }}').submit(); }"
                                                        class="btn btn-danger btn-xs" title="Delete"><i
                                                            class="fa fa-trash"></i></a>
                                                    <form id="deleteSpecialOfferForm{{ $specialOffer->id }}"
                                                        action="{{ route('admin.special-offers.delete', $specialOffer->id) }}"
                                                        method="post" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Special Offer View Modal -->
    <div class="modal fade" id="specialOfferDetailModal" tabindex="-1" role="dialog"
        aria-labelledby="specialOfferDetailModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="specialOfferDetailModalLabel">Special Offer Details</h4>
                </div>
                <div class="modal-body" id="specialOfferDetailContent">
                    <div class="text-center">
                        <i class="fa fa-spinner fa-spin fa-3x"></i>
                        <p>Loading...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection



@push('scripts')
    <script>
        $(document).ready(function() {
            $('#example').DataTable();
            $('.btn-view').on('click', function() {
                var id = $(this).data('id');
                $('#specialOfferDetailModal').modal('show');
                $('#specialOfferDetailContent').html(
                    '<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading...</p></div>'
                );

                $.ajax({
                    url: "{{ url('admin/frontend/special-offers/show') }}/" + id,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            var data = response.data;
                            var html = `
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Title:</strong> ${data.title ? data.title : 'N/A'}</p>
                                    <p><strong>Slug:</strong> ${data.slug ? data.slug : 'N/A'}</p>
                                    <p><strong>Offer Text:</strong> ${data.offer_text ? data.offer_text : 'N/A'}</p>
                                    <p><strong>Web:</strong> ${data.web_id == 1 ? 'saverspharma.com' : 'EurasiaSupplies.com'}</p>
                                    <p><strong>Start Date:</strong> ${data.start_date_time ? data.start_date_time : 'N/A'}</p>
                                    <p><strong>End Date:</strong> ${data.end_date_time ? data.end_date_time : 'N/A'}</p>
                                    <p><strong>Button Text:</strong> ${data.button_text ? data.button_text : 'N/A'}</p>
                                    <p><strong>Button Link:</strong> <a href="${data.button_link}" target="_blank">${data.button_link ? data.button_link : 'N/A'}</a></p>
                                    <p><strong>Status:</strong> ${data.status == 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>'}</p>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p><strong>Background Image:</strong></p>
                                    ${data.bg_image ? `<img src="${data.bg_image.startsWith('/') ? data.bg_image : '{{ url('/') }}/' + data.bg_image}" style="width: 100%; max-width: 300px; height: auto; border: 1px solid #ddd; padding: 5px;">` : 'N/A'}
                                </div>
                            </div>
                            <hr>
                            <h4>Linked Products</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="linkedProductsTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>SKU</th>
                                            <th>Product Name</th>
                                            <th>Quantity</th>
                                            <th>Sale Price</th>
                                            <th>Special Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.products && data.products.length > 0 ? data.products.map((product, index) => `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${product.sku}</td>
                                                <td>${product.name}</td>
                                                <td>${product.quantity ?? 0}</td>
                                                <td>${product.product_prices && product.product_prices.length > 0 ? product.product_prices[0].price_2 : 0}</td>
                                                <td>${product.product_prices && product.product_prices.length > 0 ? product.product_prices[0].special_price_eu : 0}</td>
                                            </tr>
                                        `).join('') : '<tr><td colspan="6" class="text-center">No products linked</td></tr>'}
                                    </tbody>
                                </table>
                            </div>
                        `;
                            $('#specialOfferDetailContent').html(html);
                            if (data.products && data.products.length > 0) {
                                $('#linkedProductsTable').DataTable({
                                    "pageLength": 25,
                                    "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
                                });
                            }
                        }
                    },
                    error: function() {
                        $('#specialOfferDetailContent').html(
                            '<div class="alert alert-danger">Failed to load data.</div>');
                    }
                });
            });
        });
    </script>
@endpush
