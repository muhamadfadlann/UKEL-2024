@extends('templates.app')

@section('title', 'Layanan Pengaduan Masyarakat')

@section('content')
<main>

    {{-- ───────── HERO ───────── --}}
    <section class="bg-white border-bottom py-5">
        <div class="container py-4">
            <div class="row justify-content-center text-center">
                <div class="col-lg-7">
                    <span class="badge rounded-pill border text-secondary fw-normal px-3 py-2 mb-4 d-inline-block" style="font-size: 0.7rem; letter-spacing: 0.08em; text-transform: uppercase;">
                        Layanan Publik
                    </span>
                    <h1 class="display-5 fw-semibold text-dark mb-3" style="letter-spacing: -0.02em; line-height: 1.15;">
                        Suara Anda <br class="d-none d-md-block"> Penting bagi Kami
                    </h1>
                    <p class="text-secondary mb-5" style="font-size: 1rem; max-width: 480px; margin-inline: auto; line-height: 1.7;">
                        Sampaikan pengaduan Anda dengan mudah, transparan, dan dapat dipertanggungjawabkan.
                    </p>
                    <button class="btn btn-dark px-4 py-2 rounded-3 fw-medium" data-bs-toggle="modal" data-bs-target="#complaintModal" style="font-size: 0.875rem; letter-spacing: 0.02em;">
                        Ajukan Pengaduan
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ───────── STATS ───────── --}}
    <section class="bg-white border-bottom py-4">
        <div class="container">
            <div class="row g-0 text-center">
                <div class="col-4 border-end py-3">
                    <p class="fs-4 fw-semibold text-dark mb-0">1.200+</p>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem;">Pengaduan Masuk</p>
                </div>
                <div class="col-4 border-end py-3">
                    <p class="fs-4 fw-semibold text-dark mb-0">94%</p>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem;">Tingkat Penyelesaian</p>
                </div>
                <div class="col-4 py-3">
                    <p class="fs-4 fw-semibold text-dark mb-0">3 Hari</p>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem;">Rata-rata Respons</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ───────── FEATURES ───────── --}}
    <section class="bg-white py-5">
        <div class="container py-3">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-5 text-center">
                    <p class="text-secondary mb-2" style="font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 500;">Kenapa Kami</p>
                    <h2 class="fw-semibold text-dark mb-0" style="font-size: 1.4rem; letter-spacing: -0.01em;">Dirancang untuk kemudahan Anda</h2>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="border rounded-3 p-4 h-100">
                        <div class="border rounded-2 d-inline-flex align-items-center justify-content-center mb-3 bg-light" style="width: 40px; height: 40px;">
                            <i class="bi bi-speedometer2 text-secondary" style="font-size: 1rem;"></i>
                        </div>
                        <h5 class="fw-medium text-dark mb-2" style="font-size: 0.9rem;">Mudah &amp; Cepat</h5>
                        <p class="text-secondary mb-0" style="font-size: 0.825rem; line-height: 1.6;">Proses pelaporan hanya dalam beberapa langkah sederhana tanpa prosedur rumit.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded-3 p-4 h-100">
                        <div class="border rounded-2 d-inline-flex align-items-center justify-content-center mb-3 bg-light" style="width: 40px; height: 40px;">
                            <i class="bi bi-eye text-secondary" style="font-size: 1rem;"></i>
                        </div>
                        <h5 class="fw-medium text-dark mb-2" style="font-size: 0.9rem;">Transparan</h5>
                        <p class="text-secondary mb-0" style="font-size: 0.825rem; line-height: 1.6;">Lacak status pengaduan Anda secara real-time kapan pun dan di mana pun.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded-3 p-4 h-100">
                        <div class="border rounded-2 d-inline-flex align-items-center justify-content-center mb-3 bg-light" style="width: 40px; height: 40px;">
                            <i class="bi bi-shield-check text-secondary" style="font-size: 1rem;"></i>
                        </div>
                        <h5 class="fw-medium text-dark mb-2" style="font-size: 0.9rem;">Aman &amp; Terjamin</h5>
                        <p class="text-secondary mb-0" style="font-size: 0.825rem; line-height: 1.6;">Privasi dan kerahasiaan identitas pengadu sepenuhnya dilindungi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ───────── CTA STRIP ───────── --}}
    <section class="border-top border-bottom py-5">
        <div class="container">
            <div class="row align-items-center justify-content-between gy-3">
                <div class="col-md-7">
                    <p class="text-secondary mb-1" style="font-size: 0.75rem; letter-spacing: 0.08em; text-transform: uppercase; font-weight: 500;">Siap melaporkan?</p>
                    <h3 class="fw-semibold text-dark mb-0" style="font-size: 1.2rem; letter-spacing: -0.01em;">Sampaikan pengaduan Anda sekarang</h3>
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-dark px-4 py-2 rounded-3 fw-medium" data-bs-toggle="modal" data-bs-target="#complaintModal" style="font-size: 0.875rem;">
                        Mulai Sekarang
                    </button>
                </div>
            </div>
        </div>
    </section>

</main>

{{-- ───────── MODAL ───────── --}}
<div class="modal fade" id="complaintModal" tabindex="-1" aria-labelledby="complaintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border rounded-3 shadow-sm overflow-hidden">

            <div class="modal-header border-bottom px-4 py-3">
                <div>
                    <h5 class="modal-title fw-medium text-dark mb-0" id="complaintModalLabel" style="font-size: 0.95rem;">Formulir Pengaduan</h5>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem;">Isi dengan lengkap dan jelas</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-4">
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label text-secondary fw-medium" style="font-size: 0.78rem;">Nama Lengkap</label>
                        <input type="text" class="form-control rounded-3" id="name" placeholder="Masukkan nama Anda" style="font-size: 0.875rem;">
                    </div>
                    <div class="mb-4">
                        <label for="complaint" class="form-label text-secondary fw-medium" style="font-size: 0.78rem;">Uraian Pengaduan</label>
                        <textarea class="form-control rounded-3" id="complaint" rows="4" placeholder="Jelaskan pengaduan Anda secara detail..." style="font-size: 0.875rem; resize: none;"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light border w-50 rounded-3 fw-medium" data-bs-dismiss="modal" style="font-size: 0.875rem;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-dark w-50 rounded-3 fw-medium" style="font-size: 0.875rem;">
                            Kirim Pengaduan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection