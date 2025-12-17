@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">

                <div class="card-header bg-success py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title m-0 font-weight-bold text-primary">Manage Tradehub Subcategories</h3>
                        <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                            <label for="categoryFilter" class="mr-2 mb-0 font-weight-bold">Filter by Category:</label>
                            <select id="categoryFilter" class="form-control w-auto mr-3">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>

                            <a href="{{ route('tradehub-subcategories.create') }}" class="btn btn-success shadow-sm">
                                <i class="fas fa-plus"></i> Add New Subcategory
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
                        <table class="table table-bordered table-hover table-striped" id="tradehub-subcategories-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center">Category</th>
                                    <th class="text-center">Subcategory Name</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Created At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subcategories as $index => $sub)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $sub->Tradecat->name ?? '—' }}</td>
                                    <td class="text-center">{{ $sub->name }}</td>
                                    <td class="text-center">
                                        @if($sub->status === 'active')
                                            <span class="badge badge-success px-3 py-2">Active</span>
                                        @else
                                            <span class="badge badge-danger px-3 py-2">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $sub->created_at->format('j M Y g:i a') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('tradehub-subcategories.edit', $sub->id) }}" class="btn btn-warning btn-sm mx-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <!-- <form action="{{ route('tradehub-subcategories.destroy', $sub->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm mx-1" title="Delete" onclick="return confirm('Are you sure you want to delete this subcategory?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form> -->
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- DataTables CSS + JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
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
    const table = $('#tradehub-subcategories-table').DataTable({
      paging: true,
      info: true,
      ordering: true,
      searching: true,
      autoWidth: false,
      lengthChange: true,
      pageLength: 10,
      dom: '<"row justify-content-between align-items-center mb-3"'
         + '<"col-sm-6 d-flex align-items-center"l>'
         + '<"col-sm-6 text-right"f>>'
         + 't'
         + '<"row justify-content-between align-items-center mt-2"'
         + '<"col-sm-6"i>'
         + '<"col-sm-6 text-right"p>>',
      language: {
        search: "",
        searchPlaceholder: "Search Subcategory...",
        lengthMenu: "Show _MENU_ entries"
      }
    });

    $('#categoryFilter').on('change', function () {
      const selected = $(this).val();
      if (selected) {
        table.column(1).search('^' + selected + '$', true, false).draw();
      } else {
        table.column(1).search('').draw();
      }
    });
  });
</script>
@endpush
