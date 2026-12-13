@extends('layouts.login')

@section('title', 'Masuk - SIA ITI')

@section('content')
    <main class="login-shell">
        <section class="login-hero" aria-label="Institut Teknologi Indonesia">
            <img class="login-hero-image"
                 src="{{ asset('frontend/assets/iti-campus-login.png') }}"
                 alt="Area kampus Institut Teknologi Indonesia"
                 fetchpriority="high">
            <div class="login-hero-copy">
                <p>SELAMAT DATANG</p>
                <h1>Sistem Informasi Akademik</h1>
                <strong>Institut Teknologi Indonesia</strong>
                <span>Satu akun untuk layanan akademik Anda.</span>
            </div>
        </section>

        <section class="login-panel" aria-labelledby="login-heading">
            <div class="login-brand" aria-label="Institut Teknologi Indonesia">
                <span class="login-brand-diamond" aria-hidden="true">
                    <span>ITI</span>
                </span>
                <span class="login-brand-name">INSTITUT TEKNOLOGI<br>INDONESIA</span>
            </div>

            <div class="login-content">
                <h2 id="login-heading">Masuk dan Verifikasi</h2>
                <p class="login-intro">Gunakan akun yang dibuat oleh administrator untuk mengakses layanan akademik.</p>

                <div class="login-divider"><span>Masuk dengan akun SIA ITI</span></div>

                @if ($errors->any())
                    <p class="login-error" role="alert">{{ $errors->first() }}</p>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="login-form">
                    @csrf
                    <div class="login-field">
                        <label for="email">Email <span aria-hidden="true">*</span></label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               autocomplete="username"
                               placeholder="nama@kampus.ac.id"
                               required
                               autofocus>
                    </div>

                    <div class="login-field">
                        <label for="password">Kata sandi <span aria-hidden="true">*</span></label>
                        <div class="login-password-input">
                            <input id="password"
                                   name="password"
                                   type="password"
                                   autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   required>
                            <button class="password-visibility" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                                    <circle cx="12" cy="12" r="2.7"></circle>
                                    <path class="eye-slash" d="m4 4 16 16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="login-options">
                        <label class="remember-option" for="remember">
                            <input id="remember" name="remember" type="checkbox" value="1">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button class="login-submit" type="submit">Masuk</button>
                </form>

                <p class="login-help">Belum memiliki akun? Hubungi administrator kampus.</p>
            </div>

            <footer class="login-footer">© {{ date('Y') }} Institut Teknologi Indonesia</footer>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordVisibility = document.querySelector('.password-visibility');

        passwordVisibility.addEventListener('click', function () {
            const isVisible = passwordInput.type === 'text';
            passwordInput.type = isVisible ? 'password' : 'text';
            passwordVisibility.setAttribute('aria-pressed', String(!isVisible));
            passwordVisibility.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
        });
    </script>
@endsection
