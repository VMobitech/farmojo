@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title">Edit Category</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('agri-guide-categories.update', ['agri_guide_category' => $agri_guide_category->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                id="title" name="title" value="{{ old('title', $agri_guide_category->title) }}" required>
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="image">Image</label>
                            <div class="mb-2">
                                <img src="{{ asset($agri_guide_category->image) }}" alt="{{ $agri_guide_category->title }}"
                                    style="max-width: 200px;">
                            </div>
                            <input type="file" class="form-control-file @error('image') is-invalid @enderror"
                                id="image" name="image">
                            <!-- <small class="form-text text-muted">Leave empty to keep the current image</small> -->
                            @error('image')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                                <option value="active" {{ old('status', $agri_guide_category->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $agri_guide_category->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="priority_order">Priority Order</label>
                            <input type="number" class="form-control @error('priority_order') is-invalid @enderror"
                                id="priority_order" name="priority_order"
                                value="{{ old('priority_order', $agri_guide_category->priority_order) }}"
                                min="0" required>
                            @error('priority_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update Category</button>
                            <a href="{{ route('agri-guide-categories.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Show file name in custom file input
    $(document).ready(function () {
        bsCustomFileInput.init();
    });
</script>
@endpush
