@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="card shadow-sm">
                    <style>
                        .card-header .card-title,
                        .card-header .card-title * {
                            color: #fff !important;
                        }
                        .image-preview-card img,
                        .card-img-top {
                            height: 120px !important;
                            object-fit: cover;
                            width: 100%;
                            border-radius: 0.5rem 0.5rem 0 0;
                        }
                        .image-preview-card {
                            max-width: 140px;
                            margin-left: auto;
                            margin-right: auto;
                        }
                    </style>
                    <div class="card-header bg-success">
                        <h4 class="card-title mb-0" style="color: #fff !important;">
                        <i class="fas fa-plus-circle mr-2" style="color: #fff !important;"></i>
                            Update Warehouse Sub Category for {{ $user->name }}
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('users.warehouse-subcategories.update', [$user->id, $subCategory->id]) }}" method="POST" enctype="multipart/form-data"
                            id="warehouseSubCategoryForm">
                            @csrf
                            @method('PUT')


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_name">Added By</label>
                                    <input type="text" class="form-control" id="user_name"
                                        value="{{ $subCategory->users_data ? $subCategory->users_data->name : 'Admin' }}" disabled>
                                </div>
                            </div>

                            <!-- Category Selection -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id" class="font-weight-bold text-dark">
                                            <i class="fas fa-warehouse mr-1"></i>Category
                                        </label>
                                        <select name="category_id" id="category_id"
                                            class="form-control form-control-lg @error('category_id') is-invalid @enderror"
                                            required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id', $subCategory->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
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
                                            value="{{ old('title', $subCategory->title) }}" placeholder="Enter sub category title" required>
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
                                    placeholder="Enter detailed description" required>{{ old('description', $subCategory->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Existing Images Section -->
                            @if($subCategory->images && count(json_decode($subCategory->images, true)) > 0)
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">
                                        <i class="fas fa-images mr-1"></i>Current Images
                                    </label>
                                    <div class="card border-info">
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach(json_decode($subCategory->images, true) as $index => $image)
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

                            <!-- Location URL -->
                            <div class="form-group">
                                <label for="location_url" class="font-weight-bold text-dark">
                                    <i class="fas fa-link mr-1"></i>Location URL
                                </label>
                                <input type="url" name="location_url" id="location_url"
                                    class="form-control @error('location_url') is-invalid @enderror"
                                    value="{{ old('location_url', $subCategory->location_url) }}" placeholder="https://maps.google.com/..." required>
                                @error('location_url')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-row">
                                <!-- Capacity -->
                                <div class="form-group col-md-6">
                                    <label for="capacity" class="font-weight-bold text-dark">
                                        <i class="fas fa-boxes mr-1"></i>Capacity
                                    </label>
                                    <input type="text" name="capacity" id="capacity"
                                        class="form-control @error('capacity') is-invalid @enderror"
                                        value="{{ old('capacity', $subCategory->capacity) }}" placeholder="Enter capacity" required>
                                    @error('capacity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="quantity_weight" class="font-weight-bold">Unit</label>
                                    <select name="quantity_weight" id="quantity_weight"
                                            class="form-control @error('quantity_weight') is-invalid @enderror" required>
                                        <option value="">-- Select Unit --</option>
                                        <option value="kgs" {{ old('quantity_weight', $subCategory->quantity_weight) == 'kgs' ? 'selected' : '' }}>Kilograms (kg)</option>
                                        <option value="tons" {{ old('quantity_weight', $subCategory->quantity_weight) == 'tons' ? 'selected' : '' }}>Tons (tons)</option>
                                        <option value="grms" {{ old('quantity_weight', $subCategory->quantity_weight) == 'grms' ? 'selected' : '' }}>Grams (g)</option>
                                        <option value="ltrs" {{ old('quantity_weight', $subCategory->quantity_weight) == 'ltrs' ? 'selected' : '' }}>Liters (L)</option>
                                        <option value="ml" {{ old('quantity_weight', $subCategory->quantity_weight) == 'ml' ? 'selected' : '' }}>Milliliters (ml)</option>
                                        <option value="lbs" {{ old('quantity_weight', $subCategory->quantity_weight) == 'lbs' ? 'selected' : '' }}>Pounds (lbs)</option>
                                    </select>
                                    @error('quantity_weight')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Storage Type -->
                            <div class="form-group">
                                <label for="storage_type" class="font-weight-bold text-dark">
                                    <i class="fas fa-archive mr-1"></i>Storage Type
                                </label>
                                <input type="text" name="storage_type" id="storage_type"
                                    class="form-control @error('storage_type') is-invalid @enderror"
                                    value="{{ old('storage_type', $subCategory->storage_type) }}" placeholder="Enter storage type" required>
                                @error('storage_type')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Commidity -->
                            <div class="form-group">
                                <label for="commidity" class="font-weight-bold text-dark">
                                    <i class="fas fa-seedling mr-1"></i>Commodity
                                </label>
                                <input type="text" name="commidity" id="commidity"
                                    class="form-control @error('commidity') is-invalid @enderror"
                                    value="{{ old('commidity', $subCategory->commidity) }}" placeholder="Enter commodity" required>
                                @error('commidity')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Availability -->
                            <div class="form-group">
                                <label for="availability" class="font-weight-bold text-dark">
                                    <i class="fas fa-check-circle mr-1"></i>Availability
                                </label>
                                <input type="text" name="availability" id="availability"
                                    class="form-control @error('availability') is-invalid @enderror"
                                    value="{{ old('availability', $subCategory->availability) }}" placeholder="Enter availability" required>
                                @error('availability')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="pending" {{ old('status', $subCategory->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status', $subCategory->status) == 'approved' ? 'selected' : '' }}>Approve</option>
                                    <option value="rejected" {{ old('status', $subCategory->status) == 'rejected' ? 'selected' : '' }}>Reject</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-group text-center pt-3">
                                <button type="submit" class="btn btn-primary btn-lg px-5 mr-3">
                                    <i class="fas fa-save mr-2"></i>Update Sub Category
                                </button>
                                <a href="{{ route('users.warehouse-subcategories.index', $user->id) }}" class="btn btn-secondary btn-lg px-5">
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
            document.getElementById('warehouseSubCategoryForm').addEventListener('submit', function(e) {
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
        function removeExistingImage(button, imagePath, index) {
            if (confirm('Are you sure you want to remove this image?')) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'removed_images[]';
                hiddenInput.value = imagePath;
                document.getElementById('warehouseSubCategoryForm').appendChild(hiddenInput);
                button.closest('.col-lg-2').remove();
            }
        }
    </script>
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
        .border-info {
            border-color: #17a2b8 !important;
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
