@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h3 class="card-title m-0 font-weight-bold text-primary">{{ $user->name }}'s Tradehub Inner Subcategories</h3>
                        <a href="{{ route('users.show', $user->id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Back
                        </a>
                    </div>
                </div>

                {{-- Filters --}}
                <div class="row mt-3 mb-2 px-3">
                    <div class="col-md-3">
                        <label class="mb-0 font-weight-bold mr-2">Category:</label>
                        <select id="categoryFilter" class="form-control">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="mb-0 font-weight-bold mr-2">Subcategory:</label>
                        <select id="subcategoryFilter" class="form-control" disabled>
                            <option value="">All Sub Categories</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="mb-0 font-weight-bold mr-2">Inner Category:</label>
                        <select id="innercategoryFilter" class="form-control" disabled>
                            <option value="">All Inner Categories</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="mb-0 font-weight-bold mr-2">Status:</label>
                        <select id="statusFilter" class="form-control">
                            <option value="">All</option>
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" id="innercategories-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>S.NO</th>
                                    <th>Inner Category Name</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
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

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(function () {
    let table = $('#innercategories-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('users.tradehub-innersubcategories.index', $user->id) }}",
            data: function (d) {
                d.tradehub_cat_id = $('#categoryFilter').val();
                d.tradehub_subcat_id = $('#subcategoryFilter').val();
                d.tradehub_inner_cat_id = $('#innercategoryFilter').val();
                d.status = $('#statusFilter').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'Tradeinnersub.name', name: 'Tradeinnersub.name' , orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });

    $('#categoryFilter, #subcategoryFilter, #innercategoryFilter, #statusFilter').on('change', function () {
        table.draw();
    });

    $('#categoryFilter').on('change', function () {
        let catId = $(this).val();
        $('#subcategoryFilter').empty().append('<option value="">All Subcategories</option>').prop('disabled', true);
        $('#innercategoryFilter').empty().append('<option value="">All Inner Categories</option>').prop('disabled', true);
        if (catId) {
            $.get(`/admin/get-tradehub-subcategories/${catId}`, function (data) {
                $('#subcategoryFilter').prop('disabled', false);
                data.forEach(item => {
                    $('#subcategoryFilter').append(`<option value="${item.id}">${item.name}</option>`);
                });
            });
        }
    });

    $('#subcategoryFilter').on('change', function () {
        let subcatId = $(this).val();
        $('#innercategoryFilter').empty().append('<option value="">All Inner Categories</option>').prop('disabled', true);
        if (subcatId) {
            $.get(`/admin/get-tradehub-innercategories/${subcatId}`, function (data) {
                $('#innercategoryFilter').prop('disabled', false);
                data.forEach(item => {
                    $('#innercategoryFilter').append(`<option value="${item.id}">${item.name}</option>`);
                });
            });
        }
    });
});
</script>
@endpush
