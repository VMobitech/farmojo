@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success py-3 d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold text-success m-0">Manage Login Logs</h3>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center" id="logs-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>S.No</th>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>IP Address</th>
                                    <th>Login Time</th>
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

<style>
  .dataTables_wrapper .row:first-child {
    margin-top: 15px !important;
    margin-bottom: 10px !important;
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
  .dataTables_filter {
    display: none !important;
  }
</style>

<script>
$(function () {
    $('#logs-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('logs.index') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: "text-center" },
            { data: 'user_name', name: 'user_name', className: "text-center" },
            { data: 'user_email', name: 'user_email', className: "text-center" },
            { data: 'ip_address', name: 'ip_address', className: "text-center" },
            { data: 'login_time', name: 'login_time', className: "text-center" },
        ],
        order: [[4, 'desc']], // sort by login_time desc
        paging: true,
        info: true,
        ordering: true,
        searching: false, // no search box
        lengthChange: true,
        pageLength: 10,
        dom: '<"row justify-content-between align-items-center mb-3"'
             + '<"col-sm-6 d-flex align-items-center"l>'
             + '<"col-sm-6 text-right">>'
             + 't'
             + '<"row justify-content-between align-items-center mt-2"'
             + '<"col-sm-6"i>'
             + '<"col-sm-6 text-right"p>>',
        language: {
            lengthMenu: "Show _MENU_ entries"
        }
    });
});
</script>
@endpush
