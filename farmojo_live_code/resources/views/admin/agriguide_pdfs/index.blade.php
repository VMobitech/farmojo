@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title m-0 font-weight-bold text-primary">Manage Agri Guide PDFs</h3>
                        <div class="d-flex align-items-center gap-2 mt-2 mt-md-0 flex-wrap">
                            <label for="categoryFilter" class="mr-2 mb-0 font-weight-bold">Filter by Category:</label>
                            <select id="categoryFilter" class="form-control w-auto mr-3">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->title }}">{{ $cat->title }}</option>
                                @endforeach
                            </select>

                            <label for="statusFilterHeader" class="mb-0 mr-2 font-weight-bold">Status:</label>
                            <select id="statusFilterHeader" class="form-control w-auto mr-3">
                                <option value="">All</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>

                            <a href="{{ route('agriguide-pdfs.create') }}" class="btn btn-success shadow-sm">
                                <i class="fas fa-plus"></i> Add New PDF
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

                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-hover table-striped" id="agriguide-pdfs-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>S.NO</th>
                                    <th>Category</th>
                                    <th>Title</th>
                                    <th>PDF File</th>
                                    <th>Status</th>
                                    <th>Added By</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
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
  .dataTables_filter input {
    width: 250px !important;
    height: 36px;
    padding: 6px 12px;
    font-size: 14px;
  }
</style>

<script>
  $(function () {
    let table = $('#agriguide-pdfs-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('agriguide-pdfs.index') }}",
        data: function (d) {
          d.category = $('#categoryFilter').val();
          d.status = $('#statusFilterHeader').val();
        }
      },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: "text-center" },
        { data: 'category', name: 'category_title', className: "text-center" },
        { data: 'title', name: 'title', className: "text-center" },
        { data: 'pdf_file', name: 'pdf_file', orderable: false, searchable: false, className: "text-center" },
        { data: 'status', name: 'status', className: "text-center" },
        { data: 'users_data', name: 'user_name', className: "text-center" },
        { data: 'created_at', name: 'created_at', className: "text-center" },
        { data: 'actions', name: 'actions', orderable: false, searchable: false, className: "text-center" }
      ],
      order: [[6, 'desc']],
      lengthMenu: [10, 25, 50, 100],
      pageLength: 10,
      language: {
        search: "",
        searchPlaceholder: "Search..."
      }
    });

    $('#categoryFilter, #statusFilterHeader').change(function () {
      table.draw();
    });
  });
</script>
@endpush
