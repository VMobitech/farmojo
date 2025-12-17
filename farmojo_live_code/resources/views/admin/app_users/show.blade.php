@extends('admin.layouts.admin')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-xl-11 col-lg-12">
            <div class="card shadow border-0 rounded">
                <div class="card-body px-4 py-4">
                    <h4 class="text-center mb-4"><b>Profile of {{ $user->name ?? '-' }}</b></h4>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endif

                    <div class="d-flex flex-row align-items-start" style="width: 100%;">
                        <!-- Left: User Details Table -->
                        <div class="flex-grow-1" style="max-width: 48%;">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr><th width="35%">Name</th><td>{{ $user->name ?? '-' }}</td></tr>
                                    <tr><th>Phone</th><td>{{ $user->country_code }} {{ $user->number }}</td></tr>
                                    <tr><th>Currrent Location</th><td>{{ $user->current_location ?? '-' }}</td></tr>
                                    <tr><th>Country</th><td>{{ $user->country->name ?? '-' }}</td></tr>
                                    <tr><th>State</th><td>{{ $user->state->name ?? '-' }}</td></tr>
                                    <tr><th>District</th><td>{{ $user->district->name ?? '-' }}</td></tr>
                                    <tr><th>Mandal</th><td>{{ $user->mandal->name ?? '-' }}</td></tr>
                                    <tr><th>Profession</th><td>{{ $user->profession->name ?? '-' }}</td></tr>
                                    <tr><th>Registered At</th><td>{{ $user->created_at->format('d M Y h:i A') ?? '-' }}</td></tr>
                                    <tr><th>Device Type</th><td>{{ ucfirst($user->device_type ?? '-') }}</td></tr>
                                    <tr>
                                        <th>Verified</th>
                                        <td>
                                            <span class="badge bg-{{ $user->is_verified ? 'success' : 'secondary' }}">
                                                {{ $user->is_verified ? 'Yes' : 'No' }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <form action="{{ route('users.update', $user->id) }}" method="POST" class="d-inline-flex align-items-center">
                                                @csrf
                                                @method('PUT')
                                                <select name="status"
                                                    id="statusSelect"
                                                    class="form-select form-select-sm status-dropdown"
                                                    style="width: 120px; margin-right: 16px;">
                                                    <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                                <button type="submit" class="btn btn-success btn-sm">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Middle: Profile Image + Additional Info -->
                        <div style="min-width: 220px; margin-left: 32px;">
                            <div class="mb-3">
                                <h5 class="mb-2" style="text-align:center;"><b>Profile Image</b></h5>
                                <div class="profile-image-popup-container" style="width: 130px; height: 130px; margin: 0 auto;">
                                    <img
                                        src="{{ $user->profile_image ? asset($user->profile_image) : asset('images/default-profile.png') }}"
                                        alt="Profile"
                                        class="profile-image-popup"
                                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 3px;"
                                    >
                                </div>
                            </div>
                            <br>
                            <div>
                                <h5 class="mb-2" style="text-align:center;"><b>Additional Info</b></h5>
                                <table class="table table-bordered w-100 mx-auto mb-0">
                                    <tbody>
                                        <tr><th>Farm Name</th><td>{{ $user->form_name ?? '-'}}</td></tr>
                                        <tr><th>Farm Quantity</th><td>
                                            {{ $user->farm_quantity && $user->size_unit ? $user->farm_quantity . ' ' . $user->size_unit : '-' }}
                                        </td></tr>
                                        <tr><th>Crops Grown</th><td>{{ $user->crop_names ?? '-' }}</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Right: 8 Green Menu Boxes -->
                       <div class="d-flex flex-column align-items-end" style="min-width: 220px; margin-left: 48px;">
                            <a href="{{ route('users.tradehub-innersubcategories.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-store"></i>
                                <span>Trade Hub</span>
                                <span class="badge-count">{{ $pendingTradehubCount ?? 0 }}</span>
                            </a>

                            <a href="{{ route('users.sub-events.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-calendar-alt"></i>
                                <span>Sub Events</span>
                                <span class="badge-count">{{ $pendingSubEventCount ?? 0 }}</span>
                            </a>

                            <a href="{{ route('users.agriguide-pdfs.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-file-pdf"></i>
                                <span>Agri Guide PDF</span>
                                <span class="badge-count">{{ $pendingAgriGuidePdfCount ?? 0 }}</span>
                            </a>

                            <a href="{{ route('users.agriguide-videos.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-video"></i>
                                <span>Agri Guide Video</span>
                                <span class="badge-count">{{ $pendingAgriGuideVideoCount ?? 0 }}</span>
                            </a>

                            <a href="{{ route('users.crop-essentials.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-vial"></i>
                                <span>Crop Essentials</span>
                                <span class="badge-count">{{ $pendingCropEssentialCount ?? 0 }}</span>
                            </a>

                            <a href="{{ route('users.agri-news.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-newspaper"></i>
                                <span>Agri News</span>
                                <span class="badge-count">{{ $pendingAgriNewsCount ?? 0 }}</span>
                            </a>

                            <a href="{{ route('users.agri-support-subcategories.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-seedling"></i>
                                <span>Agri Support</span>
                                <span class="badge-count">{{ $pendingAgriSupportSubCategoryCount ?? 0 }}</span>
                            </a>

                            <a href="{{ route('users.warehouse-subcategories.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-warehouse"></i>
                                <span>Warehouses</span>
                                <span class="badge-count">{{ $pendingWarehousehubCount ?? 0 }}</span>
                            </a>
                            
                            <a href="{{ route('users.others.index', $user->id) }}" class="menu-row-box">
                                <i class="fa fa-warehouse"></i>
                                <span>Others</span>
                                <span class="badge-count">{{ $pendingOthersCount ?? 0 }}</span>
                            </a>
                            
                        </div>

                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Default: normal look */
.badge-count {
    background-color: #007bff; /* blue */
    color: white;
    font-size: 12px;
    padding: 2px 8px;
    border-radius: 20px;
    margin-left: auto;
    margin-right: 8px;
    display: inline-block;
    min-width: 20px;
    text-align: center;
}


.status-dropdown {
    color: #212529;
    background-color: #fff;
    border-color: #ced4da;
    font-weight: bold;
    transition: background 0.2s, color 0.2s;
}
/* Green for active (closed) */
.status-dropdown.active {
    background-color: #198754 !important;
    color: #fff !important;
    border-color: #198754 !important;
}
/* Red for inactive (closed) */
.status-dropdown.inactive {
    background-color: #dc3545 !important;
    color: #fff !important;
    border-color: #dc3545 !important;
}
/* When dropdown is open, revert to normal look */
.status-dropdown:focus {
    background-color: #fff !important;
    color: #212529 !important;
    border-color: #86b7fe !important;
}

/* Make left table narrower */
.col-md-7 {
    max-width: 420px;
    flex: 0 0 420px;
}

/* Menu boxes styling */
.menu-row-box {
    background: #22bb33; /* More vibrant green */
    color: #fff;
    border-radius: 8px;
    width: 200px; /* Increased width to accommodate longer text */
    min-height: 40px;
    display: flex;
    align-items: center;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(34,187,51,0.10);
    font-size: 0.9em; /* Slightly smaller font to fit better */
    margin-bottom: 28px; /* Increased space between boxes */
    padding: 0 16px 0 18px; /* More padding on right for badge */
    transition: background 0.2s, box-shadow 0.2s;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    justify-content: flex-start;
    text-decoration: none; /* Added for <a> tag */
    position: relative; /* For badge positioning */
}


.menu-row-box:last-child {
    margin-bottom: 0;
}
.menu-row-box i {
    color: #fff;
    font-size: 1.15em;
    margin-right: 10px;
    flex-shrink: 0;
}
.menu-row-box span {
    /* font-size: 0.9em; */
    /* color: #fff; */
    text-align: left;
    line-height: 1.1;
    flex: 1;
    margin-right: 8px; /* Add space between text and badge */
}
.menu-row-box:hover {
    background: #1e9e2c;
    color: #ffffffff;
    box-shadow: 0 4px 16px rgba(34,187,51,0.18);
}

.profile-image-popup-container {
    width: 130px;
    height: 130px;
    margin: 0 auto;
    overflow: visible;
    display: flex;
    justify-content: center;
    align-items: center;
}

.profile-image-popup {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 4px;
    transition: transform 0.22s cubic-bezier(.4,2,.6,1), box-shadow 0.18s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
    z-index: 1;
    position: relative;
}

.profile-image-popup-container:hover .profile-image-popup {
    transform: scale(1.7); /* Enlarge the image in place */
    z-index: 10;
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
}

.profile-image-popup-large {
    display: none;
    position: absolute;
    left: 50%;
    top: 0;
    transform: translate(-50%, -110%);
    z-index: 10;
    padding: 6px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.18);
    border: 1px solid #e0e0e0;
}

.profile-image-popup-container:hover .profile-image-popup-large {
    display: block;
    animation: popup-zoom 0.18s cubic-bezier(.4,2,.6,1) both;
}

.badge-count {
    position: absolute;
    top: 6px;
    right: 8px;
    background-color: #fff;
    color: #e53935;
    font-size: 12px;
    font-weight: bold;
    border-radius: 50%;
    padding: 3px 7px;
    min-width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    line-height: 1;
}

/* Slight button width increase and spacing fix */
.menu-row-box {
    width: 200px;
    padding-right: 40px; /* More space for badge */
    position: relative;
}

.menu-row-box .badge-count {
    position: absolute;
    right: 12px;
    top: 8px;
    flex-shrink: 0; /* Prevent badge from shrinking */
}

@keyframes popup-zoom {
    from { opacity: 0; transform: translate(-50%, -120%) scale(0.8);}
    to   { opacity: 1; transform: translate(-50%, -110%) scale(1);}
}
</style>

<script>
function updateDropdownColor() {
    var select = document.getElementById('statusSelect');
    select.classList.remove('active', 'inactive');
    if (select.value === 'active') {
        select.classList.add('active');
    } else {
        select.classList.add('inactive');
    }
}
// On page load and on change
document.addEventListener('DOMContentLoaded', updateDropdownColor);
document.getElementById('statusSelect').addEventListener('change', updateDropdownColor);
// On focus (open), revert to normal look
document.getElementById('statusSelect').addEventListener('focus', function() {
    this.classList.remove('active', 'inactive');
});
// On blur (close), reapply color
document.getElementById('statusSelect').addEventListener('blur', updateDropdownColor);
</script>

<script>
function updateStatusLabel(checkbox) {
    var label = document.getElementById('statusLabel');
    if (checkbox.checked) {
        label.textContent = 'Active';
        label.style.color = '#198754';
        checkbox.value = 'inactive';
    } else {
        label.textContent = 'Inactive';
        label.style.color = '#dc3545';
        checkbox.value = 'active';
    }
}
document.addEventListener('DOMContentLoaded', function() {
    var checkbox = document.getElementById('statusSwitch');
    updateStatusLabel(checkbox);
});
</script>
@endsection
