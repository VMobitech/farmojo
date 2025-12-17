@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success py-3 px-3">
                    <h3 class="card-title font-weight-bold text-success mb-0">Manage Tradehub Inner Categories</h3>
                    <div class="row mt-3 mb-2">
                        <div class="col-md-2">
                            <label for="categoryFilter" class="mb-0 font-weight-bold mr-2">Category:</label>
                            <select id="categoryFilter" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="subcategoryFilter" class="mb-0 font-weight-bold mr-2">Subcategory:</label>
                            <select id="subcategoryFilter" class="form-control" disabled>
                                <option value="">All Sub Categories</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="innercategoryFilter" class="mb-0 font-weight-bold mr-2">Inner Category:</label>
                            <select id="innercategoryFilter" class="form-control" disabled>
                                <option value="">All Inner Categories</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="statusFilter" class="mb-0 font-weight-bold mr-2">Status:</label>
                            <select id="statusFilter" class="form-control">
                                <option value="">All</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="{{ route('tradehub-innersubcategories.create') }}" class="btn btn-success shadow-sm w-100" style="min-width: 90px; max-width: 100%;">
                                <i class="fas fa-plus"></i> Add
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" id="innercategories-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center d-none">Category ID</th>
                                    <th class="text-center d-none">Subcategory ID</th>
                                    <th class="text-center d-none">Inner Category ID</th>
                                    <th class="text-center">Inner Category Name</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Added By</th>
                                    <th class="text-center">Created At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<style>
    .dataTables_wrapper .row:first-child {
        margin-top: 15px !important;
        margin-bottom: 10px !important;
    }
    .dataTables_filter input {
        width: 250px !important;
        height: 36px;
        padding: 6px 12px;
        font-size: 14px;
    }
    .dataTables_wrapper .row {
        align-items: center;
        margin-left: 0;
        margin-right: 0;
    }
    .pagination {
        margin-bottom: 0;
        white-space: nowrap;
    }
</style>

<script>
$(function () {
    // Initialize DataTable with server-side processing
    const table = $('#innercategories-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('tradehub-innersubcategories.index') }}",
            data: function (d) {
                d.category = $('#categoryFilter').val();
                d.subcategory = $('#subcategoryFilter').val();
                d.innercategory = $('#innercategoryFilter').val();
                d.status = $('#statusFilter').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: "text-center" },
            { data: 'tradehub_cat_id', name: 'tradehub_cat_id', visible: false, orderable: true, searchable: false }, // hidden, no search
            { data: 'tradehub_subcat_id', name: 'tradehub_subcat_id', visible: false, orderable: true, searchable: false }, // hidden, no search
            { data: 'tradehub_inner_cat_id', name: 'tradehub_inner_cat_id', visible: false, orderable: false, searchable: false }, // hidden, no search, no order
            { data: 'Tradeinnersub.name', name: 'Tradeinnersub.name', className: "text-center", orderable: false, searchable: false }, // you can disable search here if not needed
            { data: 'name', name: 'name', className: "text-center", orderable: true, searchable: true },  // only searchable column
            { data: 'status', name: 'status', className: "text-center", orderable: false, searchable: false },
            { data: 'users_data', name: 'user_id', className: "text-center", orderable: true, searchable: false },
            { data: 'created_at', name: 'created_at', className: "text-center", orderable: true, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: "text-center" },
        ],
        order: [[8, 'desc']],
        lengthChange: true,
        pageLength: 10,
        dom: '<"row justify-content-between align-items-center mb-3"<"col-sm-6"l><"col-sm-6 text-right"f>>t<"row justify-content-between align-items-center mt-2"<"col-sm-6"i><"col-sm-6 text-right"p>>',
        language: {
            search: "",
            searchPlaceholder: "Search Inner Category...",
            lengthMenu: "Show _MENU_ entries"
        },
    });

    // Dependent dropdown for Subcategory based on Category
    $('#categoryFilter').on('change', function () {
        let catId = $(this).val();
        $('#subcategoryFilter').html('<option value="">All Subcategories</option>').prop('disabled', true);
        $('#innercategoryFilter').html('<option value="">All Inner Categories</option>').prop('disabled', true);
        if (catId) {
            $.get(`/admin/get-tradehub-subcategories/${catId}`, function (data) {
                $('#subcategoryFilter').prop('disabled', false);
                data.forEach(item => {
                    $('#subcategoryFilter').append(`<option value="${item.id}">${item.name}</option>`);
                });
            });
        }
        table.draw();
    });

    // Dependent dropdown for Inner Category based on Subcategory
    $('#subcategoryFilter').on('change', function () {
        let subcatId = $(this).val();
        $('#innercategoryFilter').html('<option value="">All Inner Categories</option>').prop('disabled', true);
        if (subcatId) {
            $.get(`/admin/get-tradehub-innercategories/${subcatId}`, function (data) {
                $('#innercategoryFilter').prop('disabled', false);
                data.forEach(item => {
                    $('#innercategoryFilter').append(`<option value="${item.id}">${item.name}</option>`);
                });
            });
        }
        table.draw();
    });

    // Filter by inner category
    $('#innercategoryFilter').on('change', function () {
        table.draw();
    });

    // Filter by status
    $('#statusFilter').on('change', function () {
        table.draw();
    });
});
</script>
@endpush
