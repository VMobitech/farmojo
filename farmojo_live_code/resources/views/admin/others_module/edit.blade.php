@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title font-weight-bold text-primary m-0">Edit Others</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('others-module.update', $others_module) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="user_name">Added By</label>
                            <input type="text" class="form-control" id="user_name"
                                value="{{ $others_module->users_data ? $others_module->users_data->name : 'Admin' }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title', $others_module->title) }}"
                                   placeholder="Enter news title" required>
                            @error('title')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4"
                                      placeholder="Enter description">{{ old('description', $others_module->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="links">Links</label>
                            <textarea class="form-control @error('links') is-invalid @enderror"
                                      id="links" name="links" rows="2"
                                      placeholder="Paste video/news link">{{ old('links', $others_module->links) }}</textarea>
                            @error('links')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        @if(!empty($others_module->links))
                            <div class="mt-2">
                                <a href="{{ $others_module->links }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-external-link-alt"></i> View Link
                                </a>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="image">Image</label>
                            @if ($others_module->image)
                                <div class="mb-2">
                                    <img src="{{ asset($others_module->image) }}" alt="Current Image" style="max-height: 150px;">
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
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                                <option value="pending" {{ old('status', $others_module->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $others_module->status) == 'approved' ? 'selected' : '' }}>Approve</option>
                                <option value="rejected" {{ old('status', $others_module->status) == 'rejected' ? 'selected' : '' }}>Reject</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                      

                        <div class="form-group d-flex justify-content-between">
                            <a href="{{ route('others-module.index') }}" class="btn btn-secondary">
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
