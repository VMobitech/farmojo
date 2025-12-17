@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title m-0 font-weight-bold text-primary">Export Form Submissions</h3>
                        <button id="delete-selected" class="btn btn-danger btn-sm">Delete Selected</button>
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
                        <table class="table table-bordered table-hover table-striped" id="contact-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">
                                        <input type="checkbox" id="select-all">
                                    </th>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Phone</th>
                                    <th class="text-center">Submitted At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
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

<style>
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-top: 1rem;
        margin-bottom: 1rem;
    }
    .dataTables_wrapper .dataTables_filter {
        margin-left: -10px;
    }
    .dataTables_filter input {
        width: 320px !important;
        height: 38px;
        padding: 6px 12px;
        font-size: 14px;
        border: 1px solid #ced4da;
        border-radius: 4px;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 1rem;
    }
</style>

<script>
$(function () {
    $('#contact-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('exportcontactform.index') }}",
        columns: [
            {
                data: 'id',
                name: 'id',
                className: 'text-center',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `<input type="checkbox" class="row-checkbox" value="${data}">`;
                }
            },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
            { data: 'name', name: 'name', className: 'text-center' },
            { data: 'email', name: 'email', className: 'text-center' },
            { data: 'phone', name: 'phone', className: 'text-center' },
            { data: 'created_at', name: 'created_at', className: 'text-center' },
            { data: 'actions', name: 'actions', className: 'text-center', orderable: false, searchable: false }
        ],
        pageLength: 10,
        lengthChange: true,
        language: {
            searchPlaceholder: "Search by name, email or phone...",
            search: "",
            lengthMenu: "Show _MENU_ entries"
        },
        dom: '<"row justify-content-between align-items-center mb-2"'
            + '<"col-sm-6 d-flex align-items-center"l>'
            + '<"col-sm-6 text-left"f>>'
            + 't'
            + '<"row justify-content-between align-items-center mt-2"'
            + '<"col-sm-6"i>'
            + '<"col-sm-6 text-right"p>>'
    });
    
    // Select all / deselect all
    $('#select-all').on('click', function() {
        var rows = table.rows({ 'search': 'applied' }).nodes();
        $('input.row-checkbox', rows).prop('checked', this.checked);
    });

    // Individual row checkbox change
    $('#contact-table').on('change', 'input.row-checkbox', function() {
        if (!this.checked) {
            $('#select-all').prop('checked', false);
        } else {
            var allChecked = $('.row-checkbox').length === $('.row-checkbox:checked').length;
            $('#select-all').prop('checked', allChecked);
        }
    });

    // Delete selected
    $('#delete-selected').on('click', function() {
        var ids = [];
        $('.row-checkbox:checked').each(function() {
            ids.push($(this).val());
        });

        if (ids.length > 0 && confirm('Are you sure to delete selected contacts?')) {
            $.ajax({
                url: '{{ route("exportcontactform.massDestroy") }}',
                method: 'POST',
                data: {
                    ids: ids,
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    table.ajax.reload();
                    alert(res.message || 'Selected contacts deleted successfully');
                }
            });
        } else {
            alert('No contacts selected');
        }
    });
});
</script>
@endpush
