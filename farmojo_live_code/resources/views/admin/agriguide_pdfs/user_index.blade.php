@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4">
        <div class="col-12">
            <div class="card shadow">

                <div class="card-header bg-success py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h3 class="card-title m-0 font-weight-bold text-primary">{{ $user->name }}'s Agri Guide PDFs</h3>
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

                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-hover table-striped" id="agriguide-pdfs-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center">Category</th>
                                    <th class="text-center">Title</th>
                                    <th class="text-center">PDF File</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Created At</th>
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

<script>
$(function () {
    let table = $('#agriguide-pdfs-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('users.agriguide-pdfs.index', $user->id) }}",
            data: function (d) {
                d.category_id = $('#categoryFilter').val();
                d.status = $('#statusFilterHeader').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
            { data: 'category', name: 'category_title', className: 'text-center',orderable: false, searchable: false  },
            { data: 'title', name: 'title', className: 'text-center' },
            { data: 'pdf_file', name: 'pdf_file', className: 'text-center', orderable: false, searchable: false },
            { data: 'status', name: 'status', className: 'text-center', orderable: false, searchable: false  },
            { data: 'created_at', name: 'created_at', className: 'text-center', searchable: false  },
            { data: 'actions', name: 'actions', className: 'text-center', orderable: false, searchable: false }
        ],
        order: [[5, 'desc']],
        language: {
            search: "",
            searchPlaceholder: "Search PDF...",
            lengthMenu: "Show _MENU_ entries"
        }
    });

    $('#categoryFilter, #statusFilterHeader').change(function () {
        table.draw();
    });
});
</script>
@endpush
