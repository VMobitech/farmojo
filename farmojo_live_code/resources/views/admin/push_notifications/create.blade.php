@extends('admin.layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Create Push Notification</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('push-notifications.index') }}">Push Notifications</a></li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Create New Push Notification</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('push-notifications.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title">Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                               id="title" name="title" value="{{ old('title') }}" required>
                                        @error('title')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="image">Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                <small class="form-text text-muted">Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                                @error('image')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Select Users <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted">Total Users: {{ $users->count() }}</span>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="selectAll">
                                                    Select All
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll">
                                                    Deselect All
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                                            @error('user_ids')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                            
                                            <div class="row">
                                                @forelse($users as $user)
                                                    <div class="col-md-2 col-lg-2 mb-2">
                                                        <div class="card user-card compact {{ in_array($user->id, old('user_ids', [])) ? 'border-primary' : '' }}" 
                                                             style="cursor: pointer; transition: all 0.3s ease;">
                                                            <div class="card-body p-2">
                                                                <div class="form-check mb-1">
                                                                    <input class="form-check-input user-checkbox" type="checkbox" 
                                                                           name="user_ids[]" value="{{ $user->id }}" 
                                                                           id="user_{{ $user->id }}"
                                                                           {{ in_array($user->id, old('user_ids', [])) ? 'checked' : '' }}>
                                                                    <label class="form-check-label small fw-bold" for="user_{{ $user->id }}">
                                                                        {{ $user->name ?? 'N/A' }}
                                                                    </label>
                                                                </div>
                                                                <div class="text-muted small">
                                                                    {{ $user->country_code }} {{ $user->number }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="col-12">
                                                        <p class="text-muted text-center">No active users found.</p>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>
                                        
                                        <div class="mt-2">
                                            <span class="text-muted">Selected: <span id="selectedCount">0</span> users</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Create Notification</button>
                                <a href="{{ route('push-notifications.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.user-card {
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    min-height: 80px;
}

.user-card.compact {
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    min-height: 60px;
}

.user-card:hover {
    border-color: #007bff;
    box-shadow: 0 2px 4px rgba(0,123,255,0.1);
    transform: translateY(-1px);
}

.user-card.selected {
    border-color: #007bff;
    background-color: #f8f9ff;
}

.user-card .form-check-input:checked + .form-check-label {
    color: #007bff;
}

.user-card .card-body {
    padding: 0.5rem;
}

.user-card.compact .card-body {
    padding: 0.5rem;
}

.user-card .text-muted {
    font-size: 0.75rem;
}

.user-card .form-check-label {
    font-size: 0.8rem;
    line-height: 1.2;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Select All functionality
    $('#selectAll').click(function() {
        $('.user-checkbox').prop('checked', true);
        updateSelectedCount();
        updateCardStyles();
    });

    // Deselect All functionality
    $('#deselectAll').click(function() {
        $('.user-checkbox').prop('checked', false);
        updateSelectedCount();
        updateCardStyles();
    });

    // Update selected count when checkboxes change
    $('.user-checkbox').change(function() {
        updateSelectedCount();
        updateCardStyles();
    });

    // Click on card to select/deselect
    $('.user-card').click(function(e) {
        if (!$(e.target).is('input[type="checkbox"]') && !$(e.target).is('label')) {
            var checkbox = $(this).find('.user-checkbox');
            checkbox.prop('checked', !checkbox.prop('checked'));
            updateSelectedCount();
            updateCardStyles();
        }
    });

    // Function to update selected count
    function updateSelectedCount() {
        var selectedCount = $('.user-checkbox:checked').length;
        $('#selectedCount').text(selectedCount);
    }

    // Function to update card styles based on selection
    function updateCardStyles() {
        $('.user-card').each(function() {
            var checkbox = $(this).find('.user-checkbox');
            if (checkbox.is(':checked')) {
                $(this).addClass('selected');
            } else {
                $(this).removeClass('selected');
            }
        });
    }

    // Initialize count and styles on page load
    updateSelectedCount();
    updateCardStyles();
});
</script>
@endpush 