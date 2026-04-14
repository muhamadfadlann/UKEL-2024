@extends('templates.app')

@section('title', 'Monitoring Laporan')

@section('content')

{{-- ───────── HEADER ───────── --}}
<section class="bg-white border-bottom py-4">
    <div class="container">
        <p class="text-secondary mb-1" style="font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 500;">Pantau</p>
        <h1 class="fw-semibold text-dark mb-0" style="font-size: 1.4rem; letter-spacing: -0.01em;">Monitoring Laporan</h1>
    </div>
</section>

{{-- ───────── CONTENT ───────── --}}
<section class="py-5">
    <div class="container">

        @if ($reports->isEmpty())
            <div class="border rounded-3 p-5 text-center">
                <i class="bi bi-inbox text-secondary d-block mb-3" style="font-size: 2rem;"></i>
                <p class="text-secondary mb-0" style="font-size: 0.875rem;">Belum ada laporan yang pernah dibuat.</p>
            </div>

        @else
            <div class="d-flex flex-column gap-3">

                @foreach ($reports as $key => $report)
                <div class="border rounded-3 overflow-hidden">

                    {{-- Card Header --}}
                    <div class="border-bottom px-4 py-3 d-flex align-items-center justify-content-between bg-white">
                        <div>
                            <p class="text-secondary mb-0" style="font-size: 0.7rem; letter-spacing: 0.06em; text-transform: uppercase; font-weight: 500;">Pengaduan</p>
                            <p class="text-dark fw-medium mb-0" style="font-size: 0.875rem;">
                                {{ \Carbon\Carbon::parse($report->created_at)->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <span class="badge border text-secondary fw-normal rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                            {{ $report->type ?? 'Tidak diketahui' }}
                        </span>
                    </div>

                    {{-- Tabs --}}
                    <div class="border-bottom d-flex bg-white">
                        <button onclick="toggleView('data', {{ $key }})"
                            class="tab-btn border-0 bg-transparent px-4 py-2 text-secondary fw-medium"
                            id="tab-data-{{ $key }}"
                            style="font-size: 0.8rem; border-bottom: 2px solid transparent !important;">
                            <i class="bi bi-file-text me-1"></i> Data
                        </button>
                        <button onclick="toggleView('image', {{ $key }})"
                            class="tab-btn border-0 bg-transparent px-4 py-2 text-secondary fw-medium"
                            id="tab-image-{{ $key }}"
                            style="font-size: 0.8rem; border-bottom: 2px solid transparent !important;">
                            <i class="bi bi-image me-1"></i> Gambar
                        </button>
                        <button onclick="toggleView('status', {{ $key }})"
                            class="tab-btn border-0 bg-transparent px-4 py-2 text-secondary fw-medium"
                            id="tab-status-{{ $key }}"
                            style="font-size: 0.8rem; border-bottom: 2px solid transparent !important;">
                            <i class="bi bi-activity me-1"></i> Status
                        </button>
                    </div>

                    {{-- Tab: Data --}}
                    <div id="data-row-{{ $key }}" class="content-panel px-4 py-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p class="text-secondary mb-1" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.07em; font-weight: 500;">Deskripsi</p>
                                <p class="text-dark mb-0" style="font-size: 0.875rem; line-height: 1.6;">{{ $report->description }}</p>
                            </div>
                            <div class="col-md-6">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <p class="text-secondary mb-1" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.07em; font-weight: 500;">Email</p>
                                        <p class="text-dark mb-0" style="font-size: 0.875rem;">{{ $report->user->email }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-secondary mb-1" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.07em; font-weight: 500;">Lokasi</p>
                                        <p class="text-dark mb-0" style="font-size: 0.875rem;">{{ $report->province }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tab: Image --}}
                    <div id="image-row-{{ $key }}" class="content-panel px-4 py-4 d-none">
                        <div class="rounded-3 overflow-hidden border" style="max-width: 480px;">
                            <img src="{{ asset('assets/images/' . ($report->image ?? 'default.jpg')) }}"
                                alt="{{ $report->name ?? 'Laporan' }}"
                                class="w-100" style="height: 240px; object-fit: cover;">
                        </div>
                    </div>

                    {{-- Tab: Status --}}
                    <div id="status-row-{{ $key }}" class="content-panel px-4 py-4 d-none">

                        @if ($report->response && $report->response->response_status)
                            {{-- Status Badge --}}
                            <div class="d-flex align-items-center gap-2 mb-4">
                                <span class="badge border text-secondary fw-normal rounded-pill px-3 py-2" style="font-size: 0.75rem;">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ $report->response->response_status }}
                                </span>
                            </div>

                            {{-- Progress History --}}
                            @if ($progresses->isEmpty())
                                <p class="text-secondary mb-0" style="font-size: 0.875rem;">Belum ada progress yang tercatat.</p>
                            @else
                                <p class="text-secondary mb-3" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.07em; font-weight: 500;">Riwayat Progress</p>
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($progresses as $progress)
                                        @if (is_array($progress->histories) && count($progress->histories) > 0)
                                            @foreach ($progress->histories as $history)
                                            <div class="border rounded-3 px-3 py-3 d-flex gap-3">
                                                <div class="border rounded-2 d-flex align-items-center justify-content-center bg-light flex-shrink-0" style="width: 36px; height: 36px;">
                                                    <i class="bi bi-clock-history text-secondary" style="font-size: 0.75rem;"></i>
                                                </div>
                                                <div>
                                                    <p class="text-secondary mb-1" style="font-size: 0.75rem;">
                                                        {{ \Carbon\Carbon::parse($history['created_at'])->format('d M Y, H:i') }}
                                                    </p>
                                                    <p class="text-dark mb-0" style="font-size: 0.875rem;">{{ $history['response_progress'] }}</p>
                                                </div>
                                            </div>
                                            @endforeach
                                        @else
                                            <p class="text-secondary mb-0" style="font-size: 0.875rem;">Tidak ada progress untuk response ini.</p>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                        @else
                            {{-- Belum ada respon --}}
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="border rounded-2 d-flex align-items-center justify-content-center bg-light" style="width: 36px; height: 36px;">
                                        <i class="bi bi-hourglass-split text-secondary" style="font-size: 0.75rem;"></i>
                                    </div>
                                    <p class="text-secondary mb-0" style="font-size: 0.875rem;">Belum ada respon dari petugas.</p>
                                </div>
                                <button class="btn btn-light border rounded-3 px-3 py-2 text-secondary"
                                    style="font-size: 0.8rem;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    onclick="setReportId({{ $report->id }}, '{{ addslashes($report->description) }}')">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </div>
                        @endif

                    </div>
                </div>
                @endforeach

            </div>
        @endif

    </div>
</section>

{{-- ───────── DELETE MODAL ───────── --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border rounded-3 shadow-sm overflow-hidden">

            <div class="modal-header border-bottom px-4 py-3">
                <div>
                    <h5 class="modal-title fw-medium text-dark mb-0" id="deleteModalLabel" style="font-size: 0.95rem;">Hapus Pengaduan</h5>
                    <p class="text-secondary mb-0" style="font-size: 0.75rem;">Tindakan ini tidak dapat dibatalkan</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body px-4 py-4">
                    <p class="text-secondary mb-0" style="font-size: 0.875rem;">
                        Apakah Anda yakin ingin menghapus pengaduan:
                        <span class="text-dark fw-medium" id="deleteDescription"></span>?
                    </p>
                </div>
                <div class="modal-footer border-top px-4 py-3 d-flex gap-2">
                    <button type="button" class="btn btn-light border rounded-3 w-50 fw-medium" data-bs-dismiss="modal" style="font-size: 0.875rem;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-dark rounded-3 w-50 fw-medium" style="font-size: 0.875rem;">
                        Hapus
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('script')
<script>
    function toggleView(view, reportIndex) {
        const card = event.target.closest('.border.rounded-3');

        card.querySelectorAll('.content-panel').forEach(panel => panel.classList.add('d-none'));
        card.querySelectorAll('.tab-btn').forEach(btn => {
            btn.style.borderBottom = '2px solid transparent';
            btn.classList.remove('text-dark');
            btn.classList.add('text-secondary');
        });

        const target = card.querySelector(`#${view}-row-${reportIndex}`);
        if (target) target.classList.remove('d-none');

        const activeTab = card.querySelector(`#tab-${view}-${reportIndex}`);
        if (activeTab) {
            activeTab.style.borderBottom = '2px solid #1a1a1a';
            activeTab.classList.remove('text-secondary');
            activeTab.classList.add('text-dark');
        }
    }

    function setReportId(reportId, description) {
        document.getElementById('deleteForm').action = `/report/${reportId}`;
        document.getElementById('deleteDescription').textContent = description;
    }

    // Activate first tab on each card by default
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[id^="tab-data-"]').forEach(btn => btn.click());
    });
</script>
@endpush

@endsection