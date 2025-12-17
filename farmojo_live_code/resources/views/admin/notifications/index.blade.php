@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title m-0 font-weight-bold text-primary">Manage Notifications</h3>
                        <div>
                            <button id="delete-selected" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt mr-1"></i> Delete Selected
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary ml-2">
                                <i class="fas fa-arrow-left mr-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-hover table-striped" id="notifications-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">
                                        <input type="checkbox" id="select-all">
                                    </th>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center">Title</th>
                                    <th class="text-center">Message</th>
                                    <th class="text-center">By</th>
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

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<style>
  .dataTables_filter input {
    width: 250px !important;
    height: 36px;
    padding: 6px 12px;
    font-size: 14px;
  }
  .btn-close {
    background: transparent;
    border: 0;
    font-size: 1.2rem;
    line-height: 1;
  }
</style>

<script>
$(function () {
    var table = $('#notifications-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('notifications.index') }}",
        columns: [
            {
                data: 'id',
                name: 'id',
                className: "text-center",
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return `<input type="checkbox" class="row-checkbox" value="${data}">`;
                }
            },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: "text-center" },
            { data: 'title', name: 'title', className: "text-center" },
            { data: 'description', name: 'description', className: "text-center" },
            { data: 'added_by', name: 'user_id', className: "text-center" },
            { data: 'created_at', name: 'created_at', className: "text-center" },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: "text-center" }
        ],
        order: [[5, 'desc']],
        lengthMenu: [10, 25, 50, 100],
        pageLength: 10,
        language: {
            search: "",
            searchPlaceholder: "Search Title / Message..."
        },
        dom: '<"row justify-content-between align-items-center mb-3"' +
             '<"col-sm-6 d-flex align-items-center"l>' +
             '<"col-sm-6 text-right"f>>' +
             't' +
             '<"row justify-content-between align-items-center mt-2"' +
             '<"col-sm-6"i>' +
             '<"col-sm-6 text-right"p>>',
    });

    // Select/Deselect all checkboxes
    $('#select-all').on('click', function () {
        var rows = table.rows({ 'search': 'applied' }).nodes();
        $('input.row-checkbox', rows).prop('checked', this.checked);
    });

    // Individual checkbox check
    $('#notifications-table').on('change', 'input.row-checkbox', function () {
        if (!this.checked) {
            $('#select-all').prop('checked', false);
        } else {
            var allChecked = $('.row-checkbox').length === $('.row-checkbox:checked').length;
            $('#select-all').prop('checked', allChecked);
        }
    });

    // Delete selected
    $('#delete-selected').on('click', function () {
        var ids = [];
        $('.row-checkbox:checked').each(function () {
            ids.push($(this).val());
        });

        if (ids.length > 0 && confirm('Are you sure to delete selected notifications?')) {
            $.ajax({
                url: '{{ route("admin-notification.massDestroy") }}',
                method: 'POST',
                data: {
                    ids: ids,
                    _token: '{{ csrf_token() }}'
                },
                success: function (res) {
                    table.ajax.reload();
                    alert(res.message || 'Selected notifications deleted successfully');
                }
            });
        } else {
            alert('No notifications selected');
        }
    });
});
</script>
@endpush
