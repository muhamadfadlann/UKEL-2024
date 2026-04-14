@extends('templates.app')

@section('content')
    <div class="container min-h-screen d-flex align-items-center justify-content-center py-5">
        <div class="col-12 col-md-6 col-lg-4">
            <h2 class="fw-bold text-center mb-4" style="letter-spacing: 0.5px;">
                Register
            </h2>

            <div
                style="background: var(--bs-white); border: 0.5px solid rgba(0,0,0,0.1); border-radius: 12px; padding: 2rem;">

                {{-- Brand --}}
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="border rounded-2 d-flex align-items-center justify-content-center bg-dark"
                        style="width: 24px; height: 24px; flex-shrink: 0;">
                        <i class="bi bi-box-seam text-white" style="font-size: 0.6rem;"></i>
                    </div>
                    <span class="text-dark fw-medium" style="font-size: 0.85rem;">UKEL</span>
                </div>

                {{-- Alert --}}
                @if (Session::get('failed'))
                    <div class="d-flex align-items-center gap-2 mb-3 px-3 py-2"
                        style="background: #fff0f0; border: 0.5px solid #f5c2c2; border-radius: 8px; font-size: 0.8rem; color: #a32d2d;">
                        <i class="bi bi-exclamation-circle" style="font-size: 0.85rem;"></i>
                        {{ Session::get('failed') }}
                    </div>
                @endif

                {{-- Heading --}}
                <p class="fw-medium mb-1" style="font-size: 0.875rem;">Buat akun baru</p>
                <p class="text-secondary mb-4" style="font-size: 0.775rem;">Isi data berikut untuk mendaftar</p>

                <form action="{{ route('register.store') }}" method="POST" class="register-form">
                    @csrf

                    {{-- Nama --}}
                    <div class="mb-3">
                        <div class="form-label" style="font-size: 0.7rem; color: #6c757d; letter-spacing: 0.04em;">Nama
                        </div>
                        <div class="d-flex align-items-center gap-2 px-3 py-2 ukel-input">
                            <i class="bi bi-person text-secondary" style="font-size: 0.85rem;"></i>
                            <input type="text" name="name" id="name" placeholder="Masukkan nama" required
                                class="border-0 bg-transparent w-100"
                                style="outline: none; font-size: 0.85rem; color: inherit;">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <div class="form-label" style="font-size: 0.7rem; color: #6c757d; letter-spacing: 0.04em;">Email
                        </div>
                        <div class="d-flex align-items-center gap-2 px-3 py-2 ukel-input">
                            <i class="bi bi-envelope text-secondary" style="font-size: 0.85rem;"></i>
                            <input type="email" name="email" id="email" placeholder="nama@email.com" required
                                class="border-0 bg-transparent w-100"
                                style="outline: none; font-size: 0.85rem; color: inherit;">
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <div class="form-label" style="font-size: 0.7rem; color: #6c757d; letter-spacing: 0.04em;">Kata
                            sandi</div>
                        <div class="d-flex align-items-center gap-2 px-3 py-2 ukel-input">
                            <i class="bi bi-lock text-secondary" style="font-size: 0.85rem;"></i>
                            <input type="password" name="password" id="password" placeholder="Buat kata sandi" required
                                class="border-0 bg-transparent w-100"
                                style="outline: none; font-size: 0.85rem; color: inherit;">
                            <span class="toggle-password" style="cursor: pointer; color: #adb5bd; font-size: 0.85rem;">
                                <i class="bi bi-eye"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Button --}}
                    <button type="submit" class="btn-ukel-primary w-100 mb-3">
                        <i class="bi bi-person-plus me-2" style="font-size: 0.8rem;"></i>Buat Akun
                    </button>

                    <hr style="border-color: rgba(0,0,0,0.08); margin: 1rem 0;">

                    <p class="text-center mb-0" style="font-size: 0.75rem; color: #adb5bd;">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none"
                            style="font-size: 0.75rem;">Masuk di sini</a>
                    </p>

                </form>
            </div>

        </div>
    </div>
@endsection

@push('style')
    <style>
        .ukel-input {
            background: #f8f9fa;
            border: 0.5px solid rgba(0, 0, 0, 0.12);
            border-radius: 8px;
            transition: border-color 0.15s;
        }

        .ukel-input:focus-within {
            border-color: rgba(0, 0, 0, 0.35);
            background: #fff;
        }

        .ukel-input input::placeholder {
            color: #adb5bd;
        }

        .btn-ukel-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            font-size: 0.825rem;
            font-weight: 500;
            background: #212529;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: opacity 0.15s;
        }

        .btn-ukel-primary:hover {
            opacity: 0.85;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.querySelector('.toggle-password');
            const pwInput = document.querySelector('#password');

            toggle.addEventListener('click', function () {
                const isPassword = pwInput.getAttribute('type') === 'password';
                pwInput.setAttribute('type', isPassword ? 'text' : 'password');
                const icon = this.querySelector('i');
                icon.classList.toggle('bi-eye');
                icon.classList.toggle('bi-eye-slash');
            });

            const form = document.querySelector('.register-form');
            const submitBtn = form.querySelector('button[type="submit"]');
            form.addEventListener('submit', function () {
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memuat...';
                submitBtn.disabled = true;
            });
        });
    </script>
@endpush