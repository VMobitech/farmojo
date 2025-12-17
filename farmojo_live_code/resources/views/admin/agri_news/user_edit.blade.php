@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title font-weight-bold text-primary m-0">Edit Agri News for {{ $user->name }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.agri-news.update', [$user->id, $agri_news->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="user_name">Added By</label>
                            <input type="text" class="form-control" id="user_name"
                                value="{{ $user->name }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title', $agri_news->title) }}"
                                   placeholder="Enter news title" required>
                            @error('title')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4"
                                      placeholder="Enter description">{{ old('description', $agri_news->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="links">Links</label>
                            <textarea class="form-control @error('links') is-invalid @enderror"
                                      id="links" name="links" rows="2"
                                      placeholder="Paste video/news link">{{ old('links', $agri_news->links) }}</textarea>
                            @error('links')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        @if(!empty($agri_news->links))
                            <div class="mt-2">
                                <a href="{{ $agri_news->links }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-external-link-alt"></i> View Link
                                </a>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="image">Image</label>
                            @if ($agri_news->image)
                                <div class="mb-2">
                                    <img src="{{ asset($agri_news->image) }}" alt="Current Image" style="max-height: 150px;">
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
                                <option value="pending" {{ old('status', $agri_news->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $agri_news->status) == 'approved' ? 'selected' : '' }}>Approve</option>
                                <option value="rejected" {{ old('status', $agri_news->status) == 'rejected' ? 'selected' : '' }}>Reject</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                      

                        <div class="form-group d-flex justify-content-between">
                            <a href="{{ route('users.agri-news.index', $user->id) }}" class="btn btn-secondary">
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