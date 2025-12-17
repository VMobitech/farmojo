@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">
                <!-- Header -->
                 <div class="card-header bg-success py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h3 class="card-title m-0 font-weight-bold text-primary">{{ $user->name }}'s Sub Events</h3>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-md-0">
                            <!-- Event Filter -->
                            <label for="eventFilter" class="mb-0 mr-2 font-weight-bold">Filter by Event:</label>
                            <select id="eventFilter" class="form-control mr-3 w-auto">
                                <option value="">All Events</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->title }}">{{ $event->title }}</option>
                                @endforeach
                            </select>

                            <!-- Status Filter -->
                            <label for="statusFilter" class="mb-0 mr-2 font-weight-bold">Status:</label>
                            <select id="statusFilter" class="form-control mr-3 w-auto">
                                <option value="">All</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>

                            <!-- Add New -->
                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-secondary mt-2 mt-md-0">
                                <i class="fas fa-arrow-left mr-1"></i> Back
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
                        <table class="table table-bordered table-hover table-striped" id="sub-events-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center">Event</th>
                                    <th class="text-center">Title</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Created At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- DataTables will populate this --}}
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
<!-- DataTables -->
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
    const table = $('#sub-events-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: "{{ route('users.sub-events.index', $user->id) }}",
        data: function(d) {
          d.event = $('#eventFilter').val();
          d.status = $('#statusFilter').val();
        }
      },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
        { data: 'event.title', name: 'event.title', orderable: false, searchable: false, className: 'text-center' },
        { data: 'title', name: 'title', className: 'text-center' },
        { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center' },
        { data: 'created_at', name: 'created_at', className: 'text-center' },
        { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
      ],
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
        searchPlaceholder: "Search Sub Event...",
        lengthMenu: "Show _MENU_ entries"
      }
    });

    $('#eventFilter, #statusFilter').on('change', function () {
      table.ajax.reload();
    });
  });
</script>
@endpush
