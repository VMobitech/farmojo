@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title font-weight-bold text-primary m-0">Edit Video</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('agriguide-videos.update', $agriguide_video->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="user_name">Added By</label>
                            <input type="text" class="form-control" id="user_name"
                                value="{{ $agriguide_video->users_data ? $agriguide_video->users_data->name : 'Admin' }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Category <span class="text-danger">*</span></label>
                            <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $agriguide_video->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="title">Video Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                id="title" name="title" value="{{ old('title', $agriguide_video->title) }}" placeholder="Enter video title" required>
                            @error('title')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="video_link">Video Link <span class="text-danger">*</span></label>
                            <input type="url" class="form-control @error('video_link') is-invalid @enderror"
                                id="video_link" name="video_link" value="{{ old('video_link', $agriguide_video->video_link) }}" placeholder="https://example.com/video" required>
                            @error('video_link')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror

                            @if ($agriguide_video->video_link)
                                <div class="mt-3">
                                    <a href="{{ $agriguide_video->video_link }}" target="_blank" class="btn btn-outline-info btn-sm">
                                        <i class="fas fa-video mr-1"></i> View Current Video
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="form-group col-md-6">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                                <option value="pending" {{ old('status', $agriguide_video->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $agriguide_video->status) == 'approved' ? 'selected' : '' }}>Approve</option>
                                <option value="rejected" {{ old('status', $agriguide_video->status) == 'rejected' ? 'selected' : '' }}>Reject</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group d-flex justify-content-between">
                            <a href="{{ route('agriguide-videos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Update Video
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
