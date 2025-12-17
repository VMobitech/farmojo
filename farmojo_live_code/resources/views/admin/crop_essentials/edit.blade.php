@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title font-weight-bold text-primary m-0">Edit Crop Essential</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('crop-essentials.update', $crop_essential->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="user_name">Added By</label>
                            <input type="text" class="form-control" id="user_name"
                                value="{{ $crop_essential->users_data ? $crop_essential->users_data->name : 'Admin' }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="brand_name">Brand Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('brand_name') is-invalid @enderror"
                                id="brand_name" name="brand_name"
                                value="{{ old('brand_name', $crop_essential->brand_name) }}" required>
                            @error('brand_name')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        
                            <div class="form-group">
                                <label for="image">Brand Image</label>
                                @if ($crop_essential->image)
                                    <div class="mb-2">
                                        <img src="{{ asset($crop_essential->image) }}" alt="{{ $crop_essential->brand_name }}" class="img-thumbnail" style="max-width: 150px;">
                                    </div>
                                @endif
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('image') is-invalid @enderror" id="image" name="image">
                                    <label class="custom-file-label" for="image">Choose new image (optional)</label>
                                </div>
                                @error('image')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="brand_link">Brand Link <span class="text-danger">*</span></label>
                                <input type="url" class="form-control @error('brand_link') is-invalid @enderror"
                                    id="brand_link" name="brand_link"
                                    value="{{ old('brand_link', $crop_essential->brand_link) }}" required
                                    placeholder="Enter new brand link if you want to update">
                                @error('brand_link')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror

                                @if ($crop_essential->brand_link)
                                    <div class="mt-2">
                                        <strong>Current Link:</strong>
                                        <a href="{{ $crop_essential->brand_link }}" target="_blank" class="btn btn-sm btn-outline-primary ml-2">
                                            <i class="fas fa-external-link-alt"></i> Visit
                                        </a>
                                    </div>
                                @endif
                            </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="pending" {{ old('status', $crop_essential->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status', $crop_essential->status) == 'approved' ? 'selected' : '' }}>Approve</option>
                                    <option value="rejected" {{ old('status', $crop_essential->status) == 'rejected' ? 'selected' : '' }}>Reject</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <div class="form-group d-flex justify-content-between">
                            <a href="{{ route('crop-essentials.index') }}" class="btn btn-secondary">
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
    });
</script>
@endpush
