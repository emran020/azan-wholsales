@extends('admin.layouts.master')
@section('title')
    Tax Rate List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Tax</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Tax Rate
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('tax-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addTaxModalForm">
                                        <i class="fa fa-plus"></i> Add Tax </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Tax Rate</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody aria-live="polite" aria-relevant="all">
                                @foreach ($taxes as $tax)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class=" sorting_1">{{ $tax->name }}</td>
                                        <td class="">{{ $tax->code }}</td>
                                        <td class="">{{ $tax->rate }}</td>
                                        <td class="">
                                            @if ($tax->status == 0)
                                                <span onclick="getTaxID({{ $tax->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($tax->status == 1)
                                                <span onclick="getTaxID({{ $tax->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                {{-- <a href="" title="" class="tip"
                                                    data-original-title="Print Barcodes"><i class="fa fa-print"></i>
                                                </a> --}}
                                                @can('tax-edit')
                                                <a href="" onclick="editTaxdModal({{ $tax->id }})"
                                                    data-toggle="modal" data-target="#modalEditTaxdForm" class="tip"
                                                    data-original-title="Edit Tax"><i class="fa fa-edit"></i>
                                                </a>
                                                @endcan
                                                {{-- <a class="" href="#"
                                                    onclick="
                                                var result = confirm('Are you sure you want to delete this record?');
                                                if(result){
                                                event.preventDefault();
                                                document.getElementById('delete-form-{{ $tax->id }}').submit();
                                                }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $tax->id }}"
                                                    action="{{ route('admin.tax.destroy', [$tax->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form> --}}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        {{-- {{ $brands->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addTaxModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Tax Rate</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <form action="{{ route('admin.tax.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="code">Code</label>
                            <input type="text" id="code" name="code" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="rate">Rate </label>
                            <input type="number" min="0" name="rate" id="rate"
                                class="form-control validate" required>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Tax Rate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditTaxdForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Tax Rate</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateTaxFormModal">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
    <div class="modal fade" id="deactiveModal" tabindex="-1" role="dialog" aria-labelledby="deactiveModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Deactive</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start  Deactive --}}
                <form action="{{ route('admin.tax.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="tax_id" id="deactive_tax_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the tax?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="0" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Deactivate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End  Deactive --}}
            </div>
        </div>
    </div>
    <div class="modal fade" id="activeModal" tabindex="-1" role="dialog" aria-labelledby="activeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Active</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start  Deactive --}}
                <form action="{{ route('admin.tax.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="tax_id" id="active_tax_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the tax?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="1" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Activate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End  Deactive --}}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function editTaxdModal(taxId) {
            // console.log(taxId);
            $.ajax({
                    url: '{{ URL::route('admin.tax.edit', 'brandId') }}',
                    type: 'GET',
                    data: {
                        id: taxId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateTaxFormModal").html(data.html);
                    console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function getTaxID(taxID) {
            // console.log(taxID);
            $('#deactive_tax_id').val(taxID);
            $('#active_tax_id').val(taxID);
        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush
