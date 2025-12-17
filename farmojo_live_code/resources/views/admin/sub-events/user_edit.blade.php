@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-success">
                        <h4 class="card-title mb-0" style="color: #fff !important;">
                        <i class="fas fa-plus-circle mr-2" style="color: #fff !important;"></i>
                            Update Sub Event for {{ $user->name }}
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('users.sub-events.update', [$user->id, $subEvent->id]) }}" method="POST" enctype="multipart/form-data"
                            id="subEventForm">
                            @csrf
                            @method('PUT')

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_name">Added By</label>
                                    <input type="text" class="form-control" id="user_name"
                                        value="{{ $subEvent->users_data ? $subEvent->users_data->name : 'Admin' }}" disabled>
                                </div>
                            </div>

                            <!-- Event Selection -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="events_id" class="font-weight-bold text-dark">
                                            <i class="fas fa-calendar-alt mr-1"></i>Event
                                        </label>
                                        <select name="events_id" id="events_id"
                                            class="form-control form-control-lg @error('events_id') is-invalid @enderror"
                                            required>
                                            <option value="">Select Event</option>
                                            @foreach ($events as $event)
                                                <option value="{{ $event->id }}"
                                                    {{ old('events_id', $subEvent->events_id) == $event->id ? 'selected' : '' }}>
                                                    {{ $event->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('events_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title" class="font-weight-bold text-dark">
                                            <i class="fas fa-heading mr-1"></i>Title
                                        </label>
                                        <input type="text" name="title" id="title"
                                            class="form-control form-control-lg @error('title') is-invalid @enderror"
                                            value="{{ old('title', $subEvent->title) }}" placeholder="Enter sub event title" required>
                                        @error('title')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label for="description" class="font-weight-bold text-dark">
                                    <i class="fas fa-align-left mr-1"></i>Description
                                </label>
                                <textarea name="description" id="description" rows="4"
                                    class="ckeditor @error('description') is-invalid @enderror"
                                    placeholder="Enter detailed description of the sub event" required>{{ old('description', $subEvent->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Existing Images Section -->
                            @if($subEvent->images && count(json_decode($subEvent->images, true)) > 0)
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">
                                        <i class="fas fa-images mr-1"></i>Current Images
                                    </label>
                                    <div class="card border-info">
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach(json_decode($subEvent->images, true) as $index => $image)
                                                    <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-2">
                                                        <div class="card image-preview-card position-relative">
                                                            <img src="{{ asset($image) }}" class="card-img-top">
                                                            <div class="card-body p-2 text-center">
                                                                <small class="text-muted">Current Image</small>
                                                            </div>
                                                            <button type="button" class="btn btn-danger btn-sm position-absolute"
                                                                    style="top: 5px; right: 5px;"
                                                                    onclick="removeExistingImage(this, '{{ $image }}', {{ $index }})">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- New Images Section -->
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">
                                    <i class="fas fa-plus-circle mr-1"></i>Add New Images
                                </label>
                                <div class="card border-dashed">
                                    <div class="card-body">
                                        <div id="imageInputs">
                                            <div class="input-group mb-3">
                                                <div class="custom-file">
                                                    <input type="file" name="images[]"
                                                        class="custom-file-input image-input" multiple accept="image/*">
                                                    <label class="custom-file-label">Choose files</label>
                                                </div>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-success" id="addImage">
                                                        <i class="fas fa-plus"></i> Add More
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="imagePreview" class="mt-3 row"></div>
                                        @error('images.*')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Location Details -->
                            <div class="form-group">
                                <label for="location_url" class="font-weight-bold text-dark">
                                    <i class="fas fa-link mr-1"></i>Location URL
                                </label>
                                <input type="url" name="location_url" id="location_url"
                                    class="form-control @error('location_url') is-invalid @enderror"
                                    value="{{ old('location_url', $subEvent->location_url) }}" placeholder="https://maps.google.com/...">
                                @error('location_url')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        
                            <div class="form-group">
                                <label for="location_text" class="font-weight-bold text-dark">
                                    <i class="fas fa-map-marker-alt mr-1"></i>Location Text
                                </label>
                                <textarea name="location_text" id="location_text" rows="4"
                                    class="form-control @error('location_text') is-invalid @enderror"
                                    placeholder="Enter location address" required>{{ old('location_text', $subEvent->location_text) }}</textarea>
                                @error('location_text')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Date -->
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="from_date" class="font-weight-bold text-dark">
                                        <i class="fas fa-clock mr-1"></i>From Date
                                    </label>
                                    <input type="date" name="from_date" id="from_date"
                                        class="form-control @error('from_date') is-invalid @enderror"
                                        value="{{ old('from_date', $subEvent->from_date ? $subEvent->from_date->format('Y-m-d') : '') }}" required>
                                    @error('from_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="to_date" class="font-weight-bold text-dark">
                                        <i class="fas fa-clock mr-1"></i>To Date
                                    </label>
                                    <input type="date" name="to_date" id="to_date"
                                        class="form-control @error('to_date') is-invalid @enderror"
                                        value="{{ old('to_date', $subEvent->to_date ? $subEvent->to_date->format('Y-m-d') : '') }}" required>
                                    @error('to_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="timings" class="font-weight-bold text-dark">
                                        <i class="fas fa-clock mr-1"></i>Timings
                                    </label>
                                    <input type="text" name="timings" id="timings"
                                        class="form-control @error('timings') is-invalid @enderror"
                                        value="{{ old('timings', $subEvent->timings) }}" required>
                                    @error('timings')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="pending" {{ old('status', $subEvent->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status', $subEvent->status) == 'approved' ? 'selected' : '' }}>Approve</option>
                                    <option value="rejected" {{ old('status', $subEvent->status) == 'rejected' ? 'selected' : '' }}>Reject</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-group text-center pt-3">
                                <button type="submit" class="btn btn-primary btn-lg px-5 mr-3">
                                    <i class="fas fa-save mr-2"></i>Update Sub Event
                                </button>
                                <a href="{{ route('users.sub-events.index', $user->id) }}" class="btn btn-secondary btn-lg px-5">
                                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof bsCustomFileInput !== 'undefined') {
                bsCustomFileInput.init();
            }
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('image-input')) {
                    var fileNames = [];
                    for (let i = 0; i < e.target.files.length; i++) {
                        fileNames.push(e.target.files[i].name);
                    }
                    e.target.nextElementSibling.textContent = fileNames.join(', ');
                    previewImages(e.target);
                }
            });
            document.getElementById('addImage').addEventListener('click', function() {
                const newInput = document.createElement('div');
                newInput.className = 'input-group mb-3';
                newInput.innerHTML = 
                    '<div class="custom-file">' +
                    '<input type="file" name="images[]" class="custom-file-input image-input" multiple accept="image/*">' +
                    '<label class="custom-file-label">Choose files</label>' +
                    '</div>' +
                    '<div class="input-group-append">' +
                    '<button type="button" class="btn btn-danger remove-image">' +
                    '<i class="fas fa-minus"></i> Remove' +
                    '</button>' +
                    '</div>';
                document.getElementById('imageInputs').appendChild(newInput);
                if (typeof bsCustomFileInput !== 'undefined') {
                    setTimeout(() => bsCustomFileInput.init(), 10);
                }
            });
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-image') || e.target.closest('.remove-image')) {
                    const inputGroup = e.target.closest('.input-group');
                    if (inputGroup) {
                        inputGroup.remove();
                        updateImagePreview();
                    }
                }
            });
            function previewImages(input) {
                var preview = document.getElementById('imagePreview');
                if (input.files) {
                    for (let i = 0; i < input.files.length; i++) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const previewDiv = document.createElement('div');
                            previewDiv.className = 'col-lg-2 col-md-3 col-sm-4 col-6 mb-2';
                            previewDiv.innerHTML = 
                                '<div class="card image-preview-card">' +
                                '<img src="' + e.target.result + '" class="card-img-top">' +
                                '<div class="card-body p-2 text-center">' +
                                '<small class="text-muted">New Image Preview</small>' +
                                '</div>' +
                                '</div>';
                            preview.appendChild(previewDiv);
                        };
                        reader.readAsDataURL(input.files[i]);
                    }
                }
            }
            function updateImagePreview() {
                const preview = document.getElementById('imagePreview');
                preview.innerHTML = '';
                document.querySelectorAll('.image-input').forEach(function(input) {
                    if (input.files && input.files.length > 0) {
                        previewImages(input);
                    }
                });
            }
        });
        function removeExistingImage(button, imagePath, index) {
            if (confirm('Are you sure you want to remove this image?')) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'removed_images[]';
                hiddenInput.value = imagePath;
                document.getElementById('subEventForm').appendChild(hiddenInput);
                button.closest('.col-lg-2').remove();
            }
        }
    </script>
@endsection 