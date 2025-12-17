@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title m-0 font-weight-bold">{{ $page_title }}</h3>
                    </div>
                </div>

                <form action="{{ route('profile.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $data->id }}">

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label fw-semibold">Name</label>
                                    <input type="text" name="name" id="name"
                                           value="{{ old('name', $data->name) }}"
                                           class="form-control @error('name') is-invalid @enderror"
                                           placeholder="Enter Name" autocomplete="off">
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" id="email"
                                           value="{{ old('email', $data->email) }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="Enter Email" autocomplete="off">
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12 mt-3">
                                <div class="form-group">
                                    <label for="profile_image" class="form-label fw-semibold">Profile Image</label>
                                    <div class="border rounded p-3 text-center bg-light">
                                        <img id="image-preview" src="{{ asset($data->profile_image) }}"
                                             class="rounded-circle mb-2" style="width: 120px; height: 120px; object-fit: cover;">
                                        <div class="mt-2">
                                            <input type="file" name="profile_image" id="file-input" class="form-control" onchange="previewImage(event)">
                                            @error('profile_image')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- JS: Image preview + SweetAlert Toast --}}
<script>
    function previewImage(event) {
        let image = document.getElementById('image-preview');
        image.src = URL.createObjectURL(event.target.files[0]);
    }

    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        iconColor: 'white',
        showConfirmButton: false,
        customClass: { popup: 'colored-toast' },
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    @if (Session::has('error'))
        Toast.fire({ icon: "error", title: "{{ Session::get('error') }}" });
    @endif
    @if (Session::has('success'))
        Toast.fire({ icon: "success", title: "{{ Session::get('success') }}" });
    @endif
</script>
@endsection
