@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row justify-content-center mt-4">
    <div class="col-12">
      <div class="card shadow">

        {{-- Card Header --}}
        <div class="card-header bg-success py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0 font-weight-bold text-primary">Users</h3>
                <div class="card-tools">
                    <a href="{{ route('app_users_csv.export') }}" class="btn btn-dark text-white shadow-sm">
                        <strong>Csv</strong>
                    </a>
                    <a href="{{ route('app_users_excel.export') }}" class="btn btn-dark text-white shadow-sm">
                        <strong>Excel</strong>
                    </a>
                </div>
            </div>
        </div>

        {{-- Card Body --}}
        <div class="card-body pt-0">
          <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped" id="users-table">
              <thead class="thead-light">
                <tr>
                  <th class="text-center">S.NO</th>
                  <th class="text-center">Image</th>
                  <th class="text-center">Name</th>
                  <th class="text-center">Phone</th>
                  <th class="text-center">Status</th>
                  <th class="text-center">Created At</th>
                  <th class="text-center">Updated At</th>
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
  .dataTables_wrapper .row:first-child { margin-top: 15px !important; margin-bottom: 10px !important; }
  .dataTables_filter { text-align: right !important; }
  .dataTables_filter input { width: 250px !important; height: 36px; padding: 6px 12px; font-size: 14px; }
  .dataTables_wrapper .row { align-items: center; margin-left: 0; margin-right: 0; }
  .pagination { margin-bottom: 0; white-space: nowrap; }
  .dataTables_length select { width: 70px !important; min-width: 0 !important; font-size: 1rem; padding: 6px 12px; height: 38px !important; border-radius: 4px; border: 1px solid #ced4da; box-shadow: none; display: inline-block; vertical-align: middle; }
  #statusFilter { width: 200px; font-size: 1.1rem; padding: 8px 12px; height: 38px !important; border-radius: 4px; border: 1px solid #ced4da; box-shadow: none; display: inline-block; vertical-align: middle; }
  .dataTables_filter input { width: 220px !important; height: 38px !important; font-size: 1rem; padding: 6px 12px; border-radius: 4px; border: 1px solid #ced4da; box-shadow: none; display: inline-block; vertical-align: middle; }
</style>


<script>
  $(function () {
    var defaultStatus = "{{ request('status') }}";
    
    var table = $('#users-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('users.index') }}",
        data: function (d) {
          d.status = $('#statusFilter').val();
        }
      },

      pageLength: 25,
      lengthMenu: [25, 50, 75, 100],

      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
        { data: 'profile_image', name: 'profile_image', className: 'text-center', orderable: false, searchable: false },
        { data: 'name', name: 'name', className: 'text-center' },
        { data: 'number', name: 'number', className: 'text-center' },
        { data: 'status', name: 'status', className: 'text-center', orderable: true, searchable: true },
        { data: 'created_at', name: 'created_at', className: 'text-center' },
        { data: 'updated_at', name: 'updated_at', className: 'text-center' },
        { data: 'actions', name: 'actions', className: 'text-center', orderable: false, searchable: false },
      ],

      
      dom: '<"row justify-content-between align-items-center mb-3"'
         + '<"col-sm-6 d-flex align-items-center"l>'
         + '<"col-sm-6 d-flex justify-content-end align-items-center"f>>'
         + 't'
         + '<"row justify-content-between align-items-center mt-2"'
         + '<"col-sm-6"i>'
         + '<"col-sm-6 text-right"p>>',

      
      language: {
        search: "",
        searchPlaceholder: "Search by name or phone",
        lengthMenu: "Show _MENU_ entries"
      },

      responsive: true,
      autoWidth: false,
    });

    var statusFilter = $(
      '<label class="ms-3 mb-0 fw-bold" style="font-weight:600;">Status: ' +
        '<select id="statusFilter" class="form-select">' +
          '<option value="">All</option>' +
          '<option value="active">Active</option>' +
          '<option value="inactive">Inactive</option>' +
        '</select>' +
      '</label>'
    );

    $('#users-table_filter').prepend(statusFilter);
    
    if (defaultStatus) {
        $('#statusFilter').val(defaultStatus);
        table.ajax.reload();
    }

    $('#statusFilter').on('change', function () {
      table.ajax.reload();
    });
  });
</script>
@endpush
