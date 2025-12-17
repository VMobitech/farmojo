@php
  $settingsdata = App\Models\SiteSettings::where('id',1)->first();
@endphp
@extends('admin.layouts.admin-login')
@section('content')
<div class="login-page-wrapper">
    <!-- Right Side OTP Form -->
    <div class="login-box">
        <div class="login-container">
            <div class="login-wrapper">
                <div class="login-section">
                    <div class="login-content">
                        <div class="text-center mb-4">
                            <div class="logo-wrapper mb-3">
                                <img src="{{ asset($settingsdata->logo) }}" alt="Farmojo Logo" class="img-fluid logo-img">
                            </div>
                            <h4 class="welcome-text">Verify OTP</h4>
                            <p class="text-muted">Enter the OTP sent to your email</p>
                        </div>

                        @if (Session::has('success') || Session::has('error'))
                            <div class="alert {{ Session::has('success') ? 'alert-success' : 'alert-danger' }} alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas {{ Session::has('success') ? 'fa-check-circle' : 'fa-exclamation-circle' }} me-2"></i>
                                    <strong>{{ Session::get('success') ?? Session::get('error') }}</strong>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="post" action="{{ url('admin/verify-otp') }}" class="login-form">
                            @csrf
                            <input type="hidden" name="email" value="{{ session('reset_email') }}">
                            <div class="form-group mb-4">
                                <label for="otp" class="form-label">Enter OTP</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-key"></i>
                                    </span>
                                    <input type="text" id="otp" name="otp" class="form-control @error('otp') is-invalid @enderror"
                                        placeholder="Enter OTP" maxlength="6">
                                </div>
                                @error('otp')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Verify OTP
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="{{ url('admin/forgot-password') }}" class="text-muted" style="font-size: 0.9rem;">
                                <i class="fas fa-arrow-left me-1"></i> Back to Forgot Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>

<style>
    :root {
        --primary-color: #2E7D32;
        --primary-hover: #1B5E20;
        --secondary-color: #81C784;
        --text-primary: #2C3E50;
        --text-secondary: #7F8C8D;
        --background-white: #FFFFFF;
        --shadow-color: rgba(0, 0, 0, 0.1);
        --border-radius: 12px;
        --transition-speed: 0.3s;
    }

    body {
        min-height: 100vh;
        margin: 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* Full Page Wrapper with Background */
    .login-page-wrapper {
        position: relative;
        min-height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        background: url("{{ asset('uploads/loginimage.png') }}") no-repeat center center;
        background-size: cover;
        padding: 2rem;
    }

    /* Right Side Box */
    .login-box {
        flex: 0 0 450px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: var(--border-radius);
        box-shadow: 0 8px 30px var(--shadow-color);
        padding: 2rem;
        border: 2px solid green;
    }

    .login-wrapper {
        min-height: auto;
    }

    .login-section {
        padding: 1rem;
    }

    .logo-wrapper {
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 80px;
    }

    .logo-img {
        height: 85px;
        width: auto;
        object-fit: contain;
        border-radius: 42px;
        border: 2px solid green;
    }

    .welcome-text {
        color: var(--text-primary);
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .form-label {
        color: var(--text-primary);
        font-weight: 500;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .input-group {
        border-radius: var(--border-radius);
        overflow: hidden;
        transition: all var(--transition-speed);
    }

    .input-group:focus-within {
        box-shadow: 0 0 0 2px var(--primary-color);
    }

    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #E0E0E0;
        border-right: none;
        color: var(--text-secondary);
        padding: 0.75rem 1rem;
    }

    .form-control {
        border: 1px solid #E0E0E0;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        color: var(--text-primary);
        background-color: var(--background-white);
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #E0E0E0;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: var(--border-radius);
        transition: all var(--transition-speed);
    }

    .btn-primary:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-1px);
    }

    .alert {
        border: none;
        border-radius: var(--border-radius);
        padding: 1rem;
    }

    .alert-success {
        background-color: #E8F5E9;
        color: #2E7D32;
        position: relative;
    }

    .alert-danger {
        background-color: #FFEBEE;
        color: #C62828;
        position: relative;
    }

    .alert .btn-close {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        padding: 0.5rem;
        background: transparent;
        border: none;
        font-size: 1.25rem;
        line-height: 1;
        color: inherit;
        opacity: 0.7;
        transition: opacity 0.15s;
    }

    .alert .btn-close:hover {
        opacity: 1;
    }

    @media (max-width: 768px) {
        .login-page-wrapper {
            justify-content: center;
        }
        .login-box {
            flex: 1 1 auto;
            margin: 0;
        }
    }
</style>

<script type="text/javascript">
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        iconColor: 'white',
        showConfirmButton: false,
        customClass: {
            popup: 'colored-toast',
        },
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    @if (Session::has('error'))
        Toast.fire({
            icon: "error",
            title: "{{ Session::get('error') }}"
        });
    @endif

    @if (Session::has('success'))
        Toast.fire({
            icon: "success",
            title: "{{ Session::get('success') }}"
        });
    @endif
</script>
@stop
