@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid py-3 px-4"> <!-- Added padding for spacing -->
        <div class="row mb-3">
            <div class="col-auto">
                <h3 class="fw-bold">{{ $page_title }}</h3>
            </div>
        </div>

        <div class="card shadow-sm rounded-3">
            <div class="card-body">
                <form action="{{ route('site-settings.update', $settings->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <ul class="nav nav-tabs mb-3" id="settingsTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab">
                                General Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab">
                                App Support Information
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="settingsTabContent">
                        <!-- General Settings Tab -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Site Title</label>
                                <input type="text" name="site_name" class="form-control"
                                    value="{{ old('site_name', $settings->site_name) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Logo</label>
                                @if ($settings->logo)
                                    <div class="mb-2">
                                        <img src="{{ asset($settings->logo) }}" alt="Current logo" style="max-height: 60px;">
                                    </div>
                                @endif
                                <input type="file" name="logo" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Favicon</label>
                                @if ($settings->fav_icon)
                                    <div class="mb-2">
                                        <img src="{{ asset($settings->fav_icon) }}" alt="Current favicon" style="max-height: 40px;">
                                    </div>
                                @endif
                                <input type="file" name="fav_icon" class="form-control">
                            </div>
                        </div>

                        <!-- Contact Information Tab -->
                        <div class="tab-pane fade" id="contact" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Title</label>
                                <input type="text" name="support_title" class="form-control"
                                    value="{{ old('support_title', $settings->support_title) }}">
                            </div>

                           
                            <div class="form-group">
                                <label for="support_description">Description</label>
                                <textarea class="form-control @error('support_description') is-invalid @enderror"
                                          id="support_description" name="support_description" rows="4"
                                          placeholder="Enter description">{{ old('support_description', $settings->support_description) }}</textarea>
                            
                                @error('support_description')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mobile</label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $settings->phone) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $settings->email) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">WhatsApp</label>
                                <input type="text" name="whatsapp" class="form-control"
                                    value="{{ old('whatsapp', $settings->whatsapp) }}">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-success px-4">Update Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
