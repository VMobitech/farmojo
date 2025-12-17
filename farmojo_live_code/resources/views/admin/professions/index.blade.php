@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row justify-content-center mt-4">
    <div class="col-12">
      <div class="card shadow">

        {{-- Card Header --}}
        <div class="card-header bg-success py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title m-0 font-weight-bold text-primary">Manage Professions</h3>
            <div>
              <a href="{{ route('professions.create') }}" class="btn btn-success text-white shadow-sm">
                <i class="fas fa-plus mr-1"></i> Add New Profession
              </a>
            </div>
          </div>
        </div>

        {{-- Card Body --}}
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
            <table class="table table-bordered table-hover table-striped" id="professions-table">
              <thead class="thead-light">
                <tr>
                  <th class="text-center" width="5%">S.NO</th>
                  <th class="text-center">Name</th>
                  <th class="text-center" width="15%">Status</th>
                  <th class="text-center" width="20%">Created At</th>
                  <th class="text-center" width="20%">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($professions as $index => $data)
                  <tr>
                    <td class="text-center align-middle">{{ $index + 1 }}</td>
                    <td class="text-center align-middle">{{ $data->name }}</td>
                    <td class="text-center align-middle">
                      @if ($data->status === 'active')
                        <span class="badge badge-success px-3 py-2">Active</span>
                      @else
                        <span class="badge badge-danger px-3 py-2">Inactive</span>
                      @endif
                    </td>
                    <td class="text-center align-middle">{{ $data->created_at->format('j M Y g:i a') }}</td>
                    <td class="text-center align-middle">
                      <div class="btn-group" role="group">
                        <a href="{{ route('professions.edit', $data) }}" class="btn btn-warning btn-sm mx-1" title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <!-- <button type="button" class="btn btn-danger btn-sm mx-1" 
                          title="Delete" onclick="confirmDelete({{ $data->id }}, '{{ $data->name }}')">
                          <i class="fas fa-trash"></i>
                        </button> -->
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

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete the profession "<span id="professionName"></span>"?</p>
        <p class="text-danger mb-0">This action cannot be undone!</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <form id="deleteForm" action="" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function confirmDelete(id, name) {
    document.getElementById('professionName').textContent = name;
    document.getElementById('deleteForm').action = `/admin/professions/${id}`;
    $('#deleteModal').modal('show');
  }
</script>
@endsection

@push('scripts')
<!-- DataTables CSS + JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<!-- DataTable Styling -->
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

<!-- DataTable Init -->
<script>
  $(function () {
    $('#professions-table').DataTable({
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
        searchPlaceholder: "Search by name",
        lengthMenu: "Show _MENU_ entries"
      },
      columnDefs: [
        { orderable: false, targets: [4] }
      ]
    });
  });
</script>
@endpush
