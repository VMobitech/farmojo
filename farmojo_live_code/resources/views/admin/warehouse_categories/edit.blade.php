@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title text-white">Edit Warehouse Category</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('warehouse-categories.update', $warehouseCategory->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text"
                                   class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title"
                                   value="{{ old('title', $warehouseCategory->title) }}" required>
                            @error('title')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="image">Image</label><br>
                            @if($warehouseCategory->image)
                                <img src="{{ asset($warehouseCategory->image) }}" alt="Image" class="img-thumbnail mb-2" style="max-width: 100px;">
                            @endif
                            <input type="file"
                                   class="form-control-file @error('image') is-invalid @enderror"
                                   id="image" name="image">
                            @error('image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                <option value="">-- Select Status --</option>
                                <option value="active" {{ old('status', $warehouseCategory->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $warehouseCategory->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="priority_order">Priority Order</label>
                            <input type="number"
                                   class="form-control @error('priority_order') is-invalid @enderror"
                                   id="priority_order" name="priority_order"
                                   value="{{ old('priority_order', $warehouseCategory->priority_order) }}" min="0" required>
                            @error('priority_order')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group text-center pt-2">
                            <button type="submit" class="btn btn-success text-white px-4">
                                <i class="fas fa-save mr-1"></i> Update Category
                            </button>
                            <a href="{{ route('warehouse-categories.index') }}" class="btn btn-secondary px-4">
                                <i class="fas fa-arrow-left mr-1"></i> Cancel
                            </a>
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
