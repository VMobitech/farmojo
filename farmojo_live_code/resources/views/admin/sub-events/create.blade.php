@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-success">
                        <h4 class="card-title mb-0" style="color: #fff !important;">
                        <i class="fas fa-plus-circle mr-2" style="color: #fff !important;"></i>
                            Create Sub Event
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('sub-events.store') }}" method="POST" enctype="multipart/form-data"
                            id="subEventForm">
                            @csrf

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
                                                    {{ old('events_id') == $event->id ? 'selected' : '' }}>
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
                                            <i class="fas fa-font mr-1"></i></i>Title
                                        </label>
                                        <input type="text" name="title" id="title"
                                            class="form-control form-control-lg @error('title') is-invalid @enderror"
                                            value="{{ old('title') }}" placeholder="Enter sub event title" required>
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
                                    placeholder="Enter detailed description of the sub event" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <!-- Images Section -->
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">
                                    <i class="fas fa-images mr-1"></i>Event Images
                                </label>
                                <div class="card border-dashed">
                                    <div class="card-body">
                                        <div id="imageInputs">
                                            <div class="input-group mb-3">
                                                <div class="custom-file">
                                                    <input type="file" name="images[]" class="custom-file-input image-input"
                                                        multiple accept="image/*" required>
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
                            </div> --}}
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">
                                    <i class="fas fa-images mr-1"></i>Event Images
                                </label>
                                <div class="card border-dashed">
                                    <div class="card-body">
                                        <div id="imageInputs">
                                            <div class="input-group mb-3">
                                                <div class="custom-file">
                                                    <input type="file" name="images[]"
                                                        class="custom-file-input image-input" multiple accept="image/*"
                                                        required>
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

                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    // Initialize Bootstrap custom file input
                                    if (typeof bsCustomFileInput !== 'undefined') {
                                        bsCustomFileInput.init();
                                    }

                                    // Handle file input change for image preview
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

                                    // Add new input group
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

                                        // Re-initialize file input
                                        if (typeof bsCustomFileInput !== 'undefined') {
                                            setTimeout(() => bsCustomFileInput.init(), 10);
                                        }
                                    });

                                    // Remove input group
                                    document.addEventListener('click', function(e) {
                                        if (e.target.classList.contains('remove-image') || e.target.closest('.remove-image')) {
                                            const inputGroup = e.target.closest('.input-group');
                                            if (inputGroup) {
                                                inputGroup.remove();
                                                updateImagePreview();
                                            }
                                        }
                                    });

                                    // Show previews without clearing others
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
                                                        '<small class="text-muted">Image Preview</small>' +
                                                        '</div>' +
                                                        '</div>';
                                                    preview.appendChild(previewDiv);
                                                };
                                                reader.readAsDataURL(input.files[i]);
                                            }
                                        }
                                    }

                                    // Re-render previews (if needed when removing inputs)
                                    function updateImagePreview() {
                                        const preview = document.getElementById('imagePreview');
                                        preview.innerHTML = '';
                                        
                                        document.querySelectorAll('.image-input').forEach(function(input) {
                                            if (input.files && input.files.length > 0) {
                                                previewImages(input);
                                            }
                                        });
                                    }

                                    // Form validation
                                    document.getElementById('subEventForm').addEventListener('submit', function(e) {
                                        let isValid = true;

                                        this.querySelectorAll('[required]').forEach(function(field) {
                                            if (!field.value) {
                                                field.classList.add('is-invalid');
                                                isValid = false;
                                            } else {
                                                field.classList.remove('is-invalid');
                                                field.classList.add('is-valid');
                                            }
                                        });

                                        if (!isValid) {
                                            e.preventDefault();
                                        }
                                    });
                                });
                            </script>


                            <!-- Location Details -->
                            
                            <div class="form-group">
                                <label for="location_url" class="font-weight-bold text-dark">
                                    <i class="fas fa-link mr-1"></i>Location URL
                                </label>
                                <input type="url" name="location_url" id="location_url"
                                    class="form-control @error('location_url') is-invalid @enderror"
                                    value="{{ old('location_url') }}" placeholder="https://maps.google.com/...">
                                @error('location_url')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                    
                            <div class="form-group">
                                <label for="location_text" class="font-weight-bold text-dark">
                                    <i class="fas fa-map-marker-alt mr-1"></i>Location
                                </label>
                                <textarea name="location_text" id="location_text" rows="4"
                                    class="form-control @error('location_text') is-invalid @enderror"
                                    placeholder="Enter location details" required>{{ old('location_text') }}</textarea>
                                @error('location_text')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                                

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="from_date" class="font-weight-bold text-dark">
                                        <i class="fas fa-clock mr-1"></i>From Date
                                    </label>
                                    <input type="date" name="from_date" id="from_date"
                                        class="form-control @error('from_date') is-invalid @enderror" value="{{ old('from_date') }}" required>
                                    @error('from_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="to_date" class="font-weight-bold text-dark">
                                        <i class="fas fa-clock mr-1"></i>To Date
                                    </label>
                                    <input type="date" name="to_date" id="to_date"
                                        class="form-control @error('to_date') is-invalid @enderror" value="{{ old('to_date') }}" required>
                                    @error('to_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="timings" class="font-weight-bold text-dark">
                                        <i class="fas fa-clock mr-1"></i>Timings
                                    </label>
                                    <input type="text" name="timings" id="timings"
                                        class="form-control @error('timings') is-invalid @enderror" value="{{ old('timings') }}" required>
                                    @error('timings')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approve</option>
                                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Reject</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>


                            <!-- Action Buttons -->
                            <div class="form-group text-center pt-3">
                                <button type="submit" class="btn btn-primary btn-lg px-5 mr-3">
                                    <i class="fas fa-save mr-2"></i>Create Sub Event
                                </button>
                                <a href="{{ route('sub-events.index') }}" class="btn btn-secondary btn-lg px-5">
                                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- <script>
        $(document).ready(function() {
            // Initialize Bootstrap custom file input
            if (typeof bsCustomFileInput !== 'undefined') {
                bsCustomFileInput.init();
            }

            // Handle file input change
            $(document).on('change', '.image-input', function() {
                var fileNames = [];
                for (var i = 0; i < this.files.length; i++) {
                    fileNames.push(this.files[i].name);
                }
                $(this).next('.custom-file-label').html(fileNames.join(', '));

                // Preview images
                previewImages(this);
            });

            // Add more images button - Fixed functionality
            $('#addImage').on('click', function() {
                var newInput = $('<div class="input-group mb-3">' +
                    '<div class="custom-file">' +
                    '<input type="file" name="images[]" class="custom-file-input image-input" multiple accept="image/*">' +
                    '<label class="custom-file-label">Choose files</label>' +
                    '</div>' +
                    '<div class="input-group-append">' +
                    '<button type="button" class="btn btn-danger remove-image">' +
                    '<i class="fas fa-minus"></i> Remove' +
                    '</button>' +
                    '</div>' +
                    '</div>');

                $('#imageInputs').append(newInput);

                // Initialize the new custom file input
                if (typeof bsCustomFileInput !== 'undefined') {
                    bsCustomFileInput.init();
                }
            });

            // Remove image input
            $(document).on('click', '.remove-image', function() {
                $(this).closest('.input-group').remove();
                // Clear preview for removed input
                updateImagePreview();
            });

            // Preview images function
            function previewImages(input) {
                var preview = $('#imagePreview');
                preview.empty();

                if (input.files) {
                    for (var i = 0; i < input.files.length; i++) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            preview.append(
                                '<div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-2">' +
                                '<div class="card image-preview-card">' +
                                '<img src="' + e.target.result +
                                '" class="card-img-top">' +
                                '<div class="card-body p-2 text-center">' +
                                '<small class="text-muted">Image Preview</small>' +
                                '</div>' +
                                '</div>' +
                                '</div>'
                            );
                        }
                        reader.readAsDataURL(input.files[i]);
                    }
                }
            }

            // Update image preview for all inputs
            function updateImagePreview() {
                var preview = $('#imagePreview');
                preview.empty();

                $('.image-input').each(function() {
                    if (this.files && this.files.length > 0) {
                        previewImages(this);
                    }
                });
            }

            // Initialize form validation styling
            $('.form-control').on('blur', function() {
                if ($(this).val() === '') {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                }
            });

            // Form submission handling
            $('#subEventForm').on('submit', function() {
                var isValid = true;
                
                // Check required fields
                $(this).find('[required]').each(function() {
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid').addClass('is-valid');
                    }
                });
                
                if (!isValid) {
                    return false;
                }
            });
        });
    </script> --}}

    <style>
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
            border-radius: 0.5rem;
        }

        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
            border-radius: 0.5rem 0.5rem 0 0 !important;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-control {
            border-radius: 0.375rem;
            border: 1px solid #ced4da;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .form-control-lg {
            height: calc(1.5em + 1rem + 2px);
            padding: 0.5rem 1rem;
            font-size: 1.125rem;
        }

        .btn {
            border-radius: 0.375rem;
            font-weight: 500;
            transition: all 0.15s ease-in-out;
        }

        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1.125rem;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-1px);
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #1e7e34;
            border-color: #1e7e34;
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #545b62;
            border-color: #545b62;
            transform: translateY(-1px);
        }

        .custom-file-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .border-dashed {
            border: 2px dashed #dee2e6 !important;
            background-color: #f8f9fa;
        }

        .image-preview-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #dee2e6;
        }

        .image-preview-card:hover {
            transform: scale(1.02);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .input-group-append .btn {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .custom-file {
            position: relative;
            display: inline-block;
            width: 100%;
            height: calc(1.5em + 0.75rem + 2px);
            margin-bottom: 0;
        }

        .custom-file-input {
            position: relative;
            z-index: 2;
            width: 100%;
            height: calc(1.5em + 0.75rem + 2px);
            margin: 0;
            opacity: 0;
        }

        .custom-file-label {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            z-index: 1;
            height: calc(1.5em + 0.75rem + 2px);
            padding: 0.375rem 0.75rem;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .font-weight-bold {
            font-weight: 600 !important;
        }

        .text-dark {
            color: #343a40 !important;
        }

        .shadow-sm {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .col-lg-10 {
                padding: 0 15px;
            }

            .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 1rem;
            }

            .form-control-lg {
                height: calc(1.5em + 0.75rem + 2px);
                padding: 0.375rem 0.75rem;
                font-size: 1rem;
            }
        }
    </style>
@endsection
