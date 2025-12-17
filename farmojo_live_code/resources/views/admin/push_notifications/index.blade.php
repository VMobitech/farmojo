@extends('admin.layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Push Notifications</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Push Notifications</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row mb-3"></div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title" style="color:#2eaf23 !important;">All Push Notifications</h3>
                        <div class="card-tools d-flex" style="gap:10px;">
                            <button id="delete-selected" class="btn btn-danger btn-sm">Delete Selected</button>
                            <a href="{{ route('push-notifications.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Create New Notification
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                {{ session('success') }}
                            </div>
                        @endif

                        <table id="pushNotificationsTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th class="text-center">ID</th>
                                    <th class="text-center">Image</th>
                                    <th class="text-center">Title</th>
                                    <th class="text-center">Users</th>
                                    <th class="text-center">Submitted At</th>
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
</section>

<!-- Users Modal -->
<div class="modal fade" id="usersModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHeaderTitle">Users for Notification</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="notification-details mb-4 p-3 bg-light rounded">
                    <h6 class="text-primary mb-2"><strong>Title:</strong> <span id="notificationTitle"></span></h6>
                    <p class="text-muted mb-0"><strong>Description:</strong> <span id="modalDescription"></span></p>
                </div>
                <div class="users-section">
                    <h6 class="text-dark mb-3">Users List</h6>
                    <div id="usersTableContainer"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
function showUsersModal(notificationId, notificationTitle) {
    $('#modalHeaderTitle').text('Users for Notification: ' + notificationTitle);
    $('#notificationTitle').text(notificationTitle);
    $('#modalDescription').text('Loading...');
    $('#usersTableContainer').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading users...</div>');
    $('#usersModal').modal('show');

    fetch(`/admin/push-notifications/${notificationId}/users`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                $('#modalDescription').text(data.description || 'No description available.');
                let html = `<div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Phone</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>`;
                data.users.forEach((u, i) => {
                    const statusClass = u.status === 'active' ? 'success' : 'secondary';
                    html += `<tr>
                        <td>${i+1}</td>
                        <td>${u.name || 'N/A'}</td>
                        <td>${u.country_code} ${u.number}</td>
                        <td><span class="badge badge-${statusClass}">${u.status.charAt(0).toUpperCase() + u.status.slice(1)}</span></td>
                    </tr>`;
                });
                html += `</tbody></table></div>`;
                $('#usersTableContainer').html(html);
            } else {
                $('#usersTableContainer').html('<div class="alert alert-danger">Failed to load users data.</div>');
            }
        }).catch(err => {
            console.error(err);
            $('#usersTableContainer').html('<div class="alert alert-danger">Error loading users data.</div>');
        });
}

$(document).ready(function() {

    // Initialize table
    var table = $('#pushNotificationsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('push-notifications.index') }}",
        columns: [
            { 
                data: 'id', 
                name: 'id', 
                orderable: false, 
                searchable: false,
                className: 'text-center',
                render: function(data) {
                    return `<input type="checkbox" class="row-checkbox" value="${data}">`;
                }
            },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
            { data: 'image', name: 'image', orderable: false, searchable: false, className: 'text-center' },
            { data: 'title', name: 'title', className: 'text-center' },
            { data: 'users_count', name: 'users_count', orderable: false, searchable: false, className: 'text-center' },
            { data: 'created_at', name: 'created_at', className: 'text-center' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' }
        ],
        lengthMenu: [[25,50,75,100],[25,50,75,100]],
        pageLength: 25,
        order: [[1,'asc']],
        dom: '<"row mb-3"<"col-sm-6"l><"col-sm-6"f>>tip',
        language: { search: "Search:", lengthMenu: "Show _MENU_ entries" }
    });

    // Select All / Deselect All
    $('#select-all').on('click', function(){
        $('input.row-checkbox', table.rows({ page: 'current' }).nodes()).prop('checked', this.checked);
    });

    // Individual checkbox updates select-all
    $('#pushNotificationsTable').on('change', '.row-checkbox', function(){
        var allChecked = $('.row-checkbox').length === $('.row-checkbox:checked').length;
        $('#select-all').prop('checked', allChecked);
    });

    // Delete Selected
    $('#delete-selected').on('click', function(){
        var ids = [];
        $('.row-checkbox:checked').each(function(){ ids.push($(this).val()); });

        if(ids.length === 0){
            alert('No notifications selected');
            return;
        }

        if(confirm('Are you sure to delete selected notifications?')){
            $.ajax({
                url: '{{ route("push-notifications.massDestroy") }}',
                type: 'POST',
                data: { ids: ids, _token: '{{ csrf_token() }}' },
                success: function(res){
                    table.ajax.reload(null, false);
                    $('#select-all').prop('checked', false);
                    alert(res.message);
                },
                error: function(xhr){
                    alert(xhr.responseJSON?.message || 'Something went wrong');
                }
            });
        }
    });
});
</script>
@endpush
