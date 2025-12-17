@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title font-weight-bold text-primary m-0">Edit Inner Category</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('tradehub-innercategories.update', $tradehubinnercategory->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="tradehub_cat_id">Category <span class="text-danger">*</span></label>
                            <select class="form-control @error('tradehub_cat_id') is-invalid @enderror" id="tradehub_cat_id" name="tradehub_cat_id" required>
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('tradehub_cat_id', $tradehubinnercategory->tradehub_cat_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tradehub_cat_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tradehub_subcat_id">Subcategory <span class="text-danger">*</span></label>
                            <select class="form-control @error('tradehub_subcat_id') is-invalid @enderror" id="tradehub_subcat_id" name="tradehub_subcat_id" required>
                                <option value="">-- Select Subcategory --</option>
                                @foreach ($subcategories as $sub)
                                    @if ($sub->tradehub_cat_id == $tradehubinnercategory->tradehub_cat_id)
                                        <option value="{{ $sub->id }}" {{ old('tradehub_subcat_id', $tradehubinnercategory->tradehub_subcat_id) == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @error('tradehub_subcat_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="name">Inner Category Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $tradehubinnercategory->name) }}" required>
                            @error('name')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="image">Image</label>
                            <div class="mb-2">
                                <img src="{{ asset($tradehubinnercategory->image) }}" alt="Current Image" width="100" class="border rounded">
                            </div>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('image') is-invalid @enderror" id="image" name="image">
                                <label class="custom-file-label" for="image">Choose new image</label>
                            </div>
                            @error('image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">-- Select Status --</option>
                                <option value="active" {{ old('status', $tradehubinnercategory->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $tradehubinnercategory->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group d-flex justify-content-between">
                            <a href="{{ route('tradehub-innercategories.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>
<script>
    $(document).ready(function () {
        bsCustomFileInput.init();

        $('#tradehub_cat_id').on('change', function () {
            const categoryId = $(this).val();

            $('#tradehub_subcat_id').html('<option value="">-- Loading... --</option>').prop('disabled', true);

            if (categoryId) {
                $.ajax({
                    url: "{{ url('/admin/get-tradehub-subcategories') }}/" + categoryId,
                    type: "GET",
                    success: function (data) {
                        let options = '<option value="">-- Select Subcategory --</option>';
                        data.forEach(function (item) {
                            options += `<option value="${item.id}">${item.name}</option>`;
                        });
                        $('#tradehub_subcat_id').html(options).prop('disabled', false);
                    },
                    error: function () {
                        $('#tradehub_subcat_id').html('<option value="">-- Failed to load --</option>').prop('disabled', true);
                    }
                });
            } else {
                $('#tradehub_subcat_id').html('<option value="">-- Select Category First --</option>').prop('disabled', true);
            }
        });
    });
</script>
@endpush
