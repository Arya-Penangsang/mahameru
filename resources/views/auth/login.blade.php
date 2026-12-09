@extends('layouts.public')

@section('title', 'Masuk Petugas & Admin | MAHAMERU')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-lg-5 col-md-7">
            <div class="card card-custom bg-white p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="height: 56px;" class="mb-3">
                    <h4 class="fw-bold text-dark mb-1">Masuk Pengelola</h4>
                    <p class="text-muted small">Silakan masukkan email, kata sandi, dan kode keamanan untuk mengakses dashboard MAHAMERU.</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <!-- Email / Username -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email / Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person"></i></span>
                            <input type="text" 
                                   name="email" 
                                   class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" 
                                   placeholder="Masukkan Email atau Username" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key"></i></span>
                            <input type="password" 
                                   name="password" 
                                   id="passwordInput" 
                                   class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror" 
                                   placeholder="Masukkan Kata Sandi" 
                                   required>
                            <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kode Keamanan Visual CAPTCHA -->
                    <div class="mb-4">
                        <label class="form-label small fw-semibold d-flex justify-content-between align-items-center">
                            <span>Kode Keamanan (CAPTCHA) <span class="text-danger">*</span></span>
                            <small class="text-muted fw-normal">Klik gambar untuk muat ulang</small>
                        </label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img id="captchaImage" 
                                 src="{{ route('captcha') }}" 
                                 alt="Kode CAPTCHA" 
                                 class="rounded border shadow-sm" 
                                 style="height: 44px; width: 160px; object-fit: contain; cursor: pointer; transition: opacity 0.2s;" 
                                 onclick="refreshCaptcha()" 
                                 title="Klik untuk memuat ulang kode">
                            <button type="button" 
                                    class="btn btn-outline-secondary btn-sm rounded-circle p-2" 
                                    style="width: 38px; height: 38px;" 
                                    onclick="refreshCaptcha()" 
                                    title="Muat ulang kode CAPTCHA baru">
                                <i class="bi bi-arrow-clockwise fs-6"></i>
                            </button>
                        </div>
                        <input type="text" 
                               name="captcha" 
                               id="captchaInput" 
                               class="form-control text-center text-uppercase fw-bold font-monospace @error('captcha') is-invalid @enderror" 
                               style="letter-spacing: 0.25em; font-size: 1.15rem;" 
                               placeholder="KETIK 5 KODE DI ATAS" 
                               maxlength="5" 
                               required 
                               autocomplete="off">
                        @error('captcha')
                            <div class="invalid-feedback d-block small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                            <label class="form-check-label small text-muted" for="rememberMe">
                                Ingat sesi saya
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-semibold shadow-sm mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                    </button>
                </form>

                <div class="alert alert-light border small text-muted text-center py-2 mb-0">
                    <i class="bi bi-shield-lock text-primary me-1"></i> Dilindungi enkripsi sesi, proteksi brute-force, dan CAPTCHA visual.
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="small text-muted text-decoration-none">
                    &larr; Kembali ke Beranda Utama
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });
    }

    function refreshCaptcha() {
        const captchaImg = document.getElementById('captchaImage');
        if (captchaImg) {
            captchaImg.style.opacity = '0.3';
            captchaImg.src = '{{ route('captcha') }}?' + Date.now();
            setTimeout(() => {
                captchaImg.style.opacity = '1';
                const input = document.getElementById('captchaInput');
                if (input) input.value = '';
            }, 200);
        }
    }
</script>
@endpush
@endsection
