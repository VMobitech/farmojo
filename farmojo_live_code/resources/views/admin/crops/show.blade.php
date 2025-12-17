@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success py-3">
                    <h3 class="card-title">Crop Details</h3>
                    <div class="card-tools">
                        <a href="{{ route('crops.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-list"></i> Back to List
                        </a>
                        <a href="{{ route('crops.edit', $crop) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 200px">ID</th>
                                    <td>{{ $loop->iteration }}</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $crop->name }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($crop->status === 'active')
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $crop->created_at->format('j M Y g:i a') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $crop->updated_at->format('j M Y g:i a') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($crop->image)
                                <div class="text-center">
                                    <img src="{{ asset($crop->image) }}" alt="{{ $crop->name }}" class="img-fluid img-thumbnail">
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No image available for this crop.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 