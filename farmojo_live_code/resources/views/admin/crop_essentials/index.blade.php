@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row justify-content-center mt-4">
    <div class="col-12">
      <div class="card shadow">

        <div class="card-header bg-success py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title m-0 font-weight-bold text-primary">Manage Crop Essentials</h3>
                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0 flex-wrap">

                    <label for="statusFilter" class="mb-0 mr-2 font-weight-bold">Status:</label>
                    <select id="statusFilter" class="form-control w-auto mr-3">
                        <option value="">All</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>

                    <a href="{{ route('crop-essentials.create') }}" class="btn btn-success shadow-sm">
                        <i class="fas fa-plus"></i> Add New Brand
                    </a>
                </div>
            </div>
        </div>


        <div class="card-body pt-0">
          <div class="table-responsive mt-2">
            <table class="table table-bordered table-hover table-striped" id="crop-essentials-table">
              <thead class="thead-light">
                <tr>
                  <th class="text-center">S.NO</th>
                  <th class="text-center">Image</th>
                  <th class="text-center">Brand Name</th>
                  <th class="text-center">Added By</th>
                  <th class="text-center">Status</th>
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
  .dataTables_filter input {
    width: 250px !important;
    height: 36px;
    padding: 6px 12px;
    font-size: 14px;
  }
</style>

<script>
$(function () {
  var table = $('#crop-essentials-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: "{{ route('crop-essentials.index') }}",
      data: function (d) {
        d.status = $('#statusFilter').val();
      }
    },
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: "text-center" },
      { data: 'image', name: 'image', orderable: false, searchable: false, className: "text-center" },
      { data: 'brand_name', name: 'brand_name', className: "text-center" },
      { data: 'users_data', name: 'user_id', className: "text-center" },
      { data: 'status', name: 'status', className: "text-center" },
      { data: 'created_at', name: 'created_at', className: "text-center" },
      { data: 'actions', name: 'actions', orderable: false, searchable: false, className: "text-center" }
    ],
    order: [[5, 'desc']], // created_at desc
    lengthMenu: [10, 25, 50, 100],
    pageLength: 10,
    language: {
      search: "",
      searchPlaceholder: "Search Brand..."
    }
  });

  $('#statusFilter').change(function () {
    table.draw();
  });
});
</script>
@endpush
