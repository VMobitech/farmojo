@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="row justify-content-center mt-4">
    <div class="col-12">
      <div class="card shadow">

        {{-- Card Header --}}
        <div class="card-header bg-success py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title m-0 font-weight-bold text-primary">Manage Districts</h3>
            <div>
              <a href="{{ route('districts.create') }}" class="btn btn-success text-white shadow-sm">
                <i class="fas fa-plus mr-1"></i> Add New District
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
            <table class="table table-bordered table-hover table-striped" id="districts-table">
              <thead class="thead-light">
                <tr>
                  <th class="text-center">S.NO</th>
                  <th class="text-center">Country</th>
                  <th class="text-center">State</th>
                  <th class="text-center">District Name</th>
                  <th class="text-center">Created At</th>
                  <th class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($districts as $index => $data)
                <tr>
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-center">{{ $data->country->name ?? 'N/A' }}</td>
                  <td class="text-center">{{ $data->state->name ?? 'N/A' }}</td>
                  <td class="text-center">{{ $data->name }}</td>
                  <td class="text-center">{{ $data->created_at->format('j M Y g:i a') }}</td>
                  <td class="text-center">
                    <div class="btn-group" role="group">
                      <a href="{{ route('districts.edit', $data) }}" class="btn btn-warning btn-sm mx-1" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <!-- <form action="{{ route('districts.destroy', $data) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm mx-1" onclick="return confirm('Are you sure you want to delete this data?')" title="Delete">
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

<!-- DataTables Custom Styling -->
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

<!-- DataTable Init Script -->
<script>
  $(function () {
    $('#districts-table').DataTable({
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
        searchPlaceholder: "Search by district name",
        lengthMenu: "Show _MENU_ entries"
      },
      columnDefs: [
        { orderable: false, targets: [5] }
      ]
    });
  });
</script>
@endpush
