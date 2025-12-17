@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-11 col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success">
                    <h4 class="card-title mb-0" style="color: #fff !important;">
                        <i class="fas fa-plus-circle mr-2" style="color: #fff !important;"></i>
                        Edit Tradehub Inner Subcategory for {{ $user->name }}
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('users.tradehub-innersubcategories.update', [$user->id, $innersubcategory->id]) }}" method="POST" enctype="multipart/form-data" id="innerSubcatForm">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="user_name">Added By</label>
                            <input type="text" class="form-control" id="user_name"
                                value="{{ $innersubcategory->users_data ? $innersubcategory->users_data->name : 'Admin' }}" disabled>
                        </div>

                        <div class="row">
                            <!-- Category -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tradehub_cat_id" class="font-weight-bold">Category</label>
                                    <select name="tradehub_cat_id" id="tradehub_cat_id" class="form-control" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ $innersubcategory->tradehub_cat_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('tradehub_cat_id')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <!-- Subcategory -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tradehub_subcat_id" class="font-weight-bold">Subcategory</label>
                                    <select name="tradehub_subcat_id" id="tradehub_subcat_id" class="form-control" required>
                                        <option value="">Select Subcategory</option>
                                        @foreach($subcategories as $subcat)
                                            <option value="{{ $subcat->id }}" {{ $innersubcategory->tradehub_subcat_id == $subcat->id ? 'selected' : '' }}>{{ $subcat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('tradehub_subcat_id')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <!-- Inner Category -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tradehub_inner_cat_id" class="font-weight-bold">Inner Category</label>
                                    <select name="tradehub_inner_cat_id" id="tradehub_inner_cat_id" class="form-control" required>
                                        <option value="">Select Inner Category</option>
                                        @foreach($innercategories as $innercat)
                                            <option value="{{ $innercat->id }}" {{ $innersubcategory->tradehub_inner_cat_id == $innercat->id ? 'selected' : '' }}>{{ $innercat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('tradehub_inner_cat_id')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <!-- Name -->
                        <div class="form-group">
                            <label class="font-weight-bold">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $innersubcategory->name }}" required>
                            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label class="font-weight-bold">Description</label>
                            <textarea name="description" class="form-control ckeditor" rows="4" required>{{ $innersubcategory->description }}</textarea>
                            @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <!-- Images with Preview -->
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">
                                <i class="fas fa-images mr-1"></i>Event Images
                            </label>
                            <div class="card border-dashed">
                                <div class="card-body">
                                    <div id="imageInputs">
                                        <div class="input-group mb-3">
                                            <div class="custom-file">
                                                <input type="file" name="images[]" class="custom-file-input image-input" multiple accept="image/*">
                                                <label class="custom-file-label">Choose files</label>
                                            </div>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-success" id="addImage">
                                                    <i class="fas fa-plus"></i> Add More
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="imagePreview" class="mt-3 row">
                                        @if($innersubcategory->images)
                                            @foreach(json_decode($innersubcategory->images, true) as $img)
                                                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-2 existing-image-preview">
                                                    <div class="card image-preview-card">
                                                        <img src="{{ asset($img) }}" class="card-img-top" style="height: 100px; object-fit: cover;">
                                                        <div class="card-body p-2 text-center">
                                                            <small class="text-muted">Image</small>
                                                        </div>
                                                        <button type="button" class="btn btn-danger btn-sm btn-block remove-existing-image mt-1" data-img="{{ $img }}">
                                                            <i class="fas fa-minus"></i> Remove
                                                        </button>
                                                        <input type="hidden" name="existing_images[]" value="{{ $img }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    @error('images.*')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="form-group">
                            <label for="price" class="font-weight-bold">Price</label>
                            <input type="text" name="price" class="form-control" value="{{ $innersubcategory->price }}" required>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    {{ $innersubcategory->currency ?? '' }}
                                </span>
                            </div>
                            @error('price')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <!-- Quantity -->
                        <div class="form-row">
                            <!-- Quantity Available -->
                            <div class="form-group col-md-6">
                                <label for="quantity_available" class="font-weight-bold">Quantity Available</label>
                                <input type="text" 
                                       name="quantity_available" 
                                       class="form-control" 
                                       value="{{ old('quantity_available', $innersubcategory->quantity_available) }}" 
                                       required>
                                @error('quantity_available')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        
                            <!-- Quantity Unit -->
                            <div class="form-group col-md-6">
                                <label for="quantity_weight" class="font-weight-bold">Unit</label>
                                <select name="quantity_weight" id="quantity_weight" class="form-control" required>
                                    <option value="">-- Select Unit --</option>
                                    <option value="kgs" {{ old('quantity_weight', $innersubcategory->quantity_weight) == 'kgs' ? 'selected' : '' }}>Kilograms (kg)</option>
                                    <option value="tons" {{ old('quantity_weight', $innersubcategory->quantity_weight) == 'tons' ? 'selected' : '' }}>Tons (tons)</option>
                                    <option value="grms" {{ old('quantity_weight', $innersubcategory->quantity_weight) == 'grms' ? 'selected' : '' }}>Grams (g)</option>
                                    <option value="ltrs" {{ old('quantity_weight', $innersubcategory->quantity_weight) == 'ltrs' ? 'selected' : '' }}>Liters (L)</option>
                                    <option value="ml" {{ old('quantity_weight', $innersubcategory->quantity_weight) == 'ml' ? 'selected' : '' }}>Milliliters (ml)</option>
                                    <option value="lbs" {{ old('quantity_weight', $innersubcategory->quantity_weight) == 'lbs' ? 'selected' : '' }}>Pounds (lbs)</option>
                                </select>
                                @error('quantity_weight')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        </div>


                        <!-- Google Maps URL -->
                        <div class="form-group">
                            <label for="location_url" class="font-weight-bold">Google Maps URL</label>
                            <input type="url" name="location_url" class="form-control" value="{{ $innersubcategory->location_url }}" placeholder="https://maps.google.com/..." required>
                            @error('location_url')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <!-- Location Text -->
                        <div class="form-group">
                            <label for="location_text" class="font-weight-bold">Location Description</label>
                            <textarea name="location_text" class="form-control" rows="2" required>{{ $innersubcategory->location_text }}</textarea>
                            @error('location_text')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <label for="status" class="font-weight-bold">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="">-- Select Status --</option>
                                <option value="pending" {{ $innersubcategory->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $innersubcategory->status == 'approved' ? 'selected' : '' }}>Approve</option>
                                <option value="rejected" {{ $innersubcategory->status == 'rejected' ? 'selected' : '' }}>Reject</option>
                            </select>
                            @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <!-- Buttons -->
                        <div class="form-group text-center pt-3">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-save mr-1"></i> Update
                            </button>
                            <a href="{{ route('users.tradehub-innersubcategories.index', $user->id) }}" class="btn btn-secondary px-4">
                                <i class="fas fa-arrow-left mr-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>

<!-- Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof bsCustomFileInput !== 'undefined') {
        bsCustomFileInput.init();
    }

    // Remove existing image
    document.querySelectorAll('.remove-existing-image').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const img = this.getAttribute('data-img');
            this.closest('.existing-image-preview').remove();
            // Add a new hidden input for each removed image
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'removed_images[]';
            input.value = img;
            document.getElementById('innerSubcatForm').appendChild(input);
        });
    });

    // Dependent dropdowns
    $('#tradehub_cat_id').on('change', function () {
        let catId = $(this).val();
        $('#tradehub_subcat_id').html('<option value="">Loading...</option>');
        $.get('/admin/get-user-tradehub-subcategories/' + catId, function (data) {
            let options = '<option value="">Select Subcategory</option>';
            data.forEach(item => {
                options += `<option value="${item.id}">${item.name}</option>`;
            });
            $('#tradehub_subcat_id').html(options);
            $('#tradehub_inner_cat_id').html('<option value="">Select Inner Category</option>');
        });
    });

    $('#tradehub_subcat_id').on('change', function () {
        let subcatId = $(this).val();
        $('#tradehub_inner_cat_id').html('<option value="">Loading...</option>');
        $.get('/admin/get-user-tradehub-innercategories/' + subcatId, function (data) {
            let options = '<option value="">Select Inner Category</option>';
            data.forEach(item => {
                options += `<option value="${item.id}">${item.name}</option>`;
            });
            $('#tradehub_inner_cat_id').html(options);
        });
    });

    // Image Upload + Preview for new images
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

        if (typeof bsCustomFileInput !== 'undefined') {
            setTimeout(() => bsCustomFileInput.init(), 10);
        }
    });

    // Remove new image input group
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-image') || e.target.closest('.remove-image')) {
            const inputGroup = e.target.closest('.input-group');
            if (inputGroup) {
                inputGroup.remove();
                updateImagePreview();
            }
        }
    });

    // Show previews for new images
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
                        '<img src="' + e.target.result + '" class="card-img-top" style="height: 100px; object-fit: cover;">' +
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
});
</script>
@endsection
