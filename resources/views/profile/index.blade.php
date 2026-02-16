@extends('layouts.app')

@section('title', __('User Profile'))

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 fw-bold text-dark mb-0">{{ __('User Profile') }}</h1>
        <p class="text-muted">{{ __('Manage your account information and security settings.') }}</p>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Information -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0" style="border-radius: 1.25rem;">
            <div class="card-header bg-white p-4 border-0">
                <h5 class="fw-bold mb-0">{{ __('Profile Information') }}</h5>
                <p class="text-muted small mb-0">{{ __("Update your account's profile information and email address.") }}</p>
            </div>
            <div class="card-body p-4 pt-0">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4 text-center">
                        <div class="position-relative d-inline-block">
                            <img id="photo_preview" src="{{ $user->profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=0D8ABC&color=fff' }}" class="rounded-circle border border-4 border-white shadow-sm" width="120" height="120" style="object-fit: cover;">
                            <label for="profile_photo" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 cursor-pointer shadow-sm" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-camera smaller"></i>
                                <input type="file" name="profile_photo" id="profile_photo" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </label>
                        </div>
                        <p class="text-muted smaller mt-2 mb-0">{{ __('Click icon to change photo') }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">{{ __('Name') }}</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control border-2" required>
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">{{ __('Email Address') }}</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control border-2" required>
                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">{{ __('Phone Number') }}</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control border-2">
                        @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="border-radius: 0.75rem;">
                        {{ __('Save Changes') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Security (Update Password) -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0" style="border-radius: 1.25rem;">
            <div class="card-header bg-white p-4 border-0">
                <h5 class="fw-bold mb-0">{{ __('Update Password') }}</h5>
                <p class="text-muted small mb-0">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
            </div>
            <div class="card-body p-4 pt-0">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold small">{{ __('Current Password') }}</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="current_password" class="form-control border-2 border-end-0" required>
                            <span class="input-group-text bg-white border-2 border-start-0 cursor-pointer" onclick="togglePassword('current_password', this)">
                                <i class="fas fa-eye-slash text-muted"></i>
                            </span>
                        </div>
                        @error('current_password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">{{ __('New Password') }}</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control border-2 border-end-0" required>
                            <span class="input-group-text bg-white border-2 border-start-0 cursor-pointer" onclick="togglePassword('password', this)">
                                <i class="fas fa-eye-slash text-muted"></i>
                            </span>
                        </div>
                        @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">{{ __('Confirm Password') }}</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-2 border-end-0" required>
                            <span class="input-group-text bg-white border-2 border-start-0 cursor-pointer" onclick="togglePassword('password_confirmation', this)">
                                <i class="fas fa-eye-slash text-muted"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark fw-bold px-4 py-2" style="border-radius: 0.75rem;">
                        {{ __('Update Password') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#photo_preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function togglePassword(inputId, el) {
        const input = document.getElementById(inputId);
        const icon = el.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }
</script>
<style>
    .cursor-pointer { cursor: pointer; }
</style>
@endpush
@endsection
