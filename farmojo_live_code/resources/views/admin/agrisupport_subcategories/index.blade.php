@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">

                <!-- Card Header -->
                <div class="card-header bg-success py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h3 class="card-title m-0 font-weight-bold text-primary">Manage Agri Support Subcategories</h3>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-md-0">
                            <!-- Category Filter -->
                            <label for="categoryFilter" class="mb-0 mr-2 font-weight-bold">Filter by Category:</label>
                            <select id="categoryFilter" class="form-control mr-3 w-auto">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->title }}">{{ $category->title }}</option>
                                @endforeach
                            </select>

                            <!-- Status Filter -->
                            <label for="statusFilterHeader" class="mb-0 mr-2 font-weight-bold">Status:</label>
                            <select id="statusFilterHeader" class="form-control mr-3 w-auto">
                                <option value="">All</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>

                            <!-- Add New -->
                            <a href="{{ route('agri-support-subcategories.create') }}" class="btn btn-success shadow-sm">
                                <i class="fas fa-plus"></i> Add New Subcategory
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped" id="agrisupport-subcategories-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center">Category</th>
                                    <th class="text-center">Title</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Created At</th>
                                    <th class="text-center">Added By</th>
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
<!-- DataTables Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
@endpush

@push('scripts')
<!-- jQuery and DataTables JS -->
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

  .gap-2 > *:not(:last-child) {
    margin-right: 0.5rem;
  }
</style>

<script>
  $(function () {
    const table = $('#agrisupport-subcategories-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('agri-support-subcategories.index') }}",
        data: function (d) {
          d.category = $('#categoryFilter').val();
          d.status = $('#statusFilterHeader').val();
        }
      },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: "text-center" },
        { data: 'category', name: 'category', className: "text-center" },
        { data: 'title', name: 'title', className: "text-center" },
        { data: 'status', name: 'status', className: "text-center" },
        { data: 'created_at', name: 'created_at', className: "text-center" },
        { data: 'users_data', name: 'users_data', className: "text-center" },
        { data: 'actions', name: 'actions', orderable: false, searchable: false, className: "text-center" }
      ],
      order: [[4, 'desc']], // default sort by created_at desc
      lengthMenu: [10, 25, 50, 100],
      pageLength: 10,
      language: {
        search: "",
        searchPlaceholder: "Search Subcategory..."
      },
      dom: '<"row justify-content-between align-items-center mb-3"' +
           '<"col-sm-6 d-flex align-items-center"l>' +
           '<"col-sm-6 text-right"f>>' +
           't' +
           '<"row justify-content-between align-items-center mt-2"' +
           '<"col-sm-6"i>' +
           '<"col-sm-6 text-right"p>>',
    });

    // Filters redraw table on change
    $('#categoryFilter, #statusFilterHeader').on('change', function () {
      table.draw();
    });
  });
</script>
@endpush
