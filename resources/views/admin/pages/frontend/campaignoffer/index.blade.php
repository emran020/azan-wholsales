@extends('admin.layouts.master')
@section('title')
    Campaign Offer
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Forntend</a></li>
                <li class="active">Campaign Offer</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-sliders"></i>Campaign Offer </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('campaignoffer-create')
                                <li>
                                    <a href="{{ route('admin.campaignoffer.create') }}"> <i class="fa fa-plus"></i> Add Campaign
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
                                    <th>Start Date & Time</th>
                                    <th>End Date & Time</th>
                                    <th>Website Name</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($campaignOffers as $key => $campaignOffer)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $campaignOffer->title }}</td>
                                        <td>{{ $campaignOffer->slug }}</td>
                                        <td>{{ $campaignOffer->start_date_time }}</td>
                                        <td>{{ $campaignOffer->end_date_time }}</td>
                                        <td>
                                            @if ($campaignOffer->web_id == 1)
                                                <span style="color: green;">saverspharma.com</span>
                                            @else
                                                <span style="color: green;">EurasiaSupplies.com</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($campaignOffer->status == 1)
                                                <span style="color: green;">Active</span>
                                            @else
                                                <span style="color: red;">Inactive</span>
                                            @endif
                                        </td>
                                        <td style="text-align:center;">
                                            <div
                                                style="display: flex; gap: 5px; justify-content: center; align-items: center;">
                                                @can('campaignoffer-edit')
                                                    @if ($campaignOffer->status == 0)
                                                        <a href="javascript:void(0)" title="Active"
                                                            onclick="if(confirm('Are you sure you want to active this campaign offer?')) { document.getElementById('activeCampaignOfferForm{{ $campaignOffer->id }}').submit(); }">
                                                            <i class="fa fa-toggle-off"></i>
                                                        </a>
                                                        <form id="activeCampaignOfferForm{{ $campaignOffer->id }}"
                                                            action="{{ route('admin.campaignoffer.status') }}" method="post"
                                                            style="display: none;">
                                                            @csrf
                                                            <input type="hidden" name="id"
                                                                value="{{ $campaignOffer->id }}">
                                                            <input type="hidden" name="status" value="1">
                                                        </form>
                                                    @elseif ($campaignOffer->status == 1)
                                                        <a href="javascript:void(0)" title="Inactive"
                                                            onclick="if(confirm('Are you sure you want to inactive this campaign offer?')) { document.getElementById('inactiveCampaignOfferForm{{ $campaignOffer->id }}').submit(); }">
                                                            <i class="fa fa-toggle-on"></i>
                                                        </a>
                                                        <form id="inactiveCampaignOfferForm{{ $campaignOffer->id }}"
                                                            action="{{ route('admin.campaignoffer.status') }}" method="post"
                                                            style="display: none;">
                                                            @csrf
                                                            <input type="hidden" name="id"
                                                                value="{{ $campaignOffer->id }}">
                                                            <input type="hidden" name="status" value="0">
                                                        </form>
                                                    @endif
                                                @endcan
                                                <a href="javascript:void(0)" class="btn btn-info btn-xs btn-view"
                                                    data-id="{{ $campaignOffer->id }}" title="View">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @can('campaignoffer-edit')
                                                    <a href="{{ route('admin.campaignoffer.edit', $campaignOffer->id) }}"
                                                        class="btn btn-primary btn-xs" title="Edit"><i
                                                            class="fa fa-edit"></i></a>
                                                @endcan
                                                @can('campaignoffer-delete')
                                                    <a href="javascript:void(0)"
                                                        onclick="if(confirm('Are you sure you want to delete this campaign offer?')) { document.getElementById('deleteCampaignOfferForm{{ $campaignOffer->id }}').submit(); }"
                                                        class="btn btn-danger btn-xs" title="Delete"><i
                                                            class="fa fa-trash"></i></a>
                                                    <form id="deleteCampaignOfferForm{{ $campaignOffer->id }}"
                                                        action="{{ route('admin.campaignoffer.delete', $campaignOffer->id) }}"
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
    <!-- Campaign Offer View Modal -->
    <div class="modal fade" id="campaignOfferDetailModal" tabindex="-1" role="dialog"
        aria-labelledby="campaignOfferDetailModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="campaignOfferDetailModalLabel">Campaign Offer Details</h4>
                </div>
                <div class="modal-body" id="campaignOfferDetailContent">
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
        // A migrated image arrives as a full signed S3 URL; only a legacy
        // local path still needs the app origin in front of it.
        function imageSrc(path) {
            path = path || '';
            return path.startsWith('http') ? path : '{{ url('/') }}' + path;
        }

        $(document).ready(function() {
            $('#example').DataTable();
            $('.btn-view').on('click', function() {
                var id = $(this).data('id');
                $('#campaignOfferDetailModal').modal('show');
                $('#campaignOfferDetailContent').html(
                    '<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading...</p></div>'
                );

                $.ajax({
                    url: "{{ url('admin/frontend/campaign-offer/show') }}/" + id,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            console.log(response);
                            var data = response.data;
                            var html = `
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Title:</strong> ${data.title}</p>
                                    <p><strong>Announcement:</strong> ${data.announcement ? data.announcement : 'N/A'}</p>
                                    <p><strong>Slug:</strong> ${data.slug}</p>
                                    <p><strong>Web:</strong> ${data.web_id == 1 ? 'saverspharma.com' : 'EurasiaSupplies.com'}</p>
                                    <p><strong>Start Date:</strong> ${data.start_date_time}</p>
                                    <p><strong>End Date:</strong> ${data.end_date_time}</p>
                                    <p><strong>Status:</strong> ${data.status == 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>'}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Web Banners:</strong></p>
                                    ${data.web_banners && data.web_banners.length > 0
                                        ? data.web_banners.map(b => `<img src="${imageSrc(b.image_path)}" style="width:90px;height:90px;object-fit:cover;border:1px solid #ddd;border-radius:4px;padding:3px;margin:3px;">`).join('')
                                        : '<span class="text-muted">No web banners</span>'
                                    }
                                    <p style="margin-top:12px;"><strong>App Banners:</strong></p>
                                    ${data.app_banners && data.app_banners.length > 0
                                        ? data.app_banners.map(b => `<img src="${imageSrc(b.image_path)}" style="width:90px;height:90px;object-fit:cover;border:1px solid #ddd;border-radius:4px;padding:3px;margin:3px;">`).join('')
                                        : '<span class="text-muted">No app banners</span>'
                                    }
                                </div>
                            </div>
                            <hr>
                            <h4>Promos</h4>
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>URL</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${data.campaign_promo.map(promo => `
                                                               <tr>
                                                                <td>${promo.title}</td>
                                                                <td><img src="${imageSrc(promo.promo_image)}" style="width: 50px; height: 50px; border: 1px solid #ddd; padding: 5px;"></td>
                                                                <td><a href="${promo.url}" target="_blank">${promo.url}</a></td>
                                                                <td><span class="label label-${promo.status == 1 ? 'success' : 'danger'}">${promo.status == 1 ? 'Active' : 'Inactive'}</span></td>
                                                                </tr>
                                                                `).join('')}
                                </tbody>
                            </table>
                            <hr>
                            <h4>Offer Products</h4>
                            <div class="panel-group" id="productAccordion">
                                ${data.campaign_offer_product.map((section, index) => `
                                                            <div class="panel panel-default" style="border-radius: 4px; overflow: hidden; margin-bottom: 5px; border-color: #ddd;">
                                                            <div class="panel-heading" style="padding: 0; background-color: #f5f5f5;">
                                                            <h4 class="panel-title">
                                                            <a data-toggle="collapse" data-parent="#productAccordion" href="#collapse${index}" 
                                                            style="display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; text-decoration: none; color: #333; font-weight: 600;">
                                                            <span><i class="fa fa-folder-open-o" style="margin-right: 8px; color: #337ab7;"></i>${section.title}</span>
                                                            <span class="label label-${section.status == 1 ? 'success' : 'danger'}" style="font-weight: normal; padding: 4px 8px;">${section.status == 1 ? 'Active' : 'Inactive'}</span>
                                                            </a>
                                                            </h4>
                                                            </div>
                                                            <div id="collapse${index}" class="panel-collapse collapse ${index === 0 ? 'in' : ''}">
                                                            <div class="panel-body" style="border-top: 1px solid #ddd; background-color: #fff;">
                                                            <div style="margin-bottom: 15px; padding: 8px 12px; background: #f9f9f9; border-left: 4px solid #337ab7; border-radius: 4px;">
                                                            <strong> <i class="fa fa-text-height"></i> Button Text:</strong>
                                                            <span class="label label-primary" style="font-weight: normal; padding: 4px 8px;">${section.button_text}</span> <br>
                                                            <strong><i class="fa fa-link"></i> Button URL:</strong> 
                                                            <a href="${section.button_url}" target="_blank" style="word-break: break-all; margin-left: 5px;">${section.button_url}</a>
                                                            </div>
                                                            <table class="table table-condensed table-bordered table-hover" style="margin-bottom: 0;">
                                                            <thead style="background-color: #fcfcfc;">
                                                            <tr>
                                                            <th style="width: 150px;">SKU</th>
                                                            <th>Product Name</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            ${section.selected_products.map(p => `
                                                    <tr>
                                                        <td style="font-family: monospace; color: #c7254e;">${p.sku}</td>
                                                        <td>${p.name}</td>
                                                    </tr>
                                                `).join('')}
                                                            </tbody>
                                                            </table>
                                                            </div>
                                                            </div>
                                                            </div>
                                                            `).join('')}
                            </div>
                        `;
                            $('#campaignOfferDetailContent').html(html);
                        }
                    },
                    error: function() {
                        $('#campaignOfferDetailContent').html(
                            '<div class="alert alert-danger">Failed to load data.</div>');
                    }
                });
            });
        });
    </script>
@endpush
