@extends('templates.app')

@section('title', 'Daftar Laporan')

@section('content')

{{-- ───────── HEADER ───────── --}}
<section class="bg-white border-bottom py-4">
    <div class="container">
        <div class="row align-items-center justify-content-between gy-3">
            <div class="col-md-7">
                <p class="text-secondary mb-1" style="font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 500;">Laporan</p>
                <h1 class="fw-semibold text-dark mb-0" style="font-size: 1.4rem; letter-spacing: -0.01em;">Daftar Laporan</h1>
            </div>
            <div class="col-md-auto">
                <a href="{{ route('report.create') }}" class="btn btn-dark rounded-3 px-4 py-2 fw-medium" style="font-size: 0.875rem;">
                    <i class="bi bi-plus me-1"></i> Tambah Laporan
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ───────── FILTER ───────── --}}
<section class="bg-white border-bottom py-4">
    <div class="container">
        <form method="GET" action="{{ route('report.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-10">
                    <label for="province" class="form-label text-secondary fw-medium mb-1" style="font-size: 0.78rem;">Filter Provinsi</label>
                    <select name="province" id="province" class="form-select rounded-3 border" style="font-size: 0.875rem;">
                        <option value="">Semua Provinsi</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark rounded-3 w-100 py-2 fw-medium" style="font-size: 0.875rem;">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

{{-- ───────── REPORT CARDS ───────── --}}
<section class="py-5">
    <div class="container">
        <div class="row g-3">

            @forelse($reports as $report)
            <div class="col-md-4">
                <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column" style="transition: border-color 0.2s;">
                    <div style="height: 180px; overflow: hidden;">
                        <img src="{{ asset('assets/images/' . ($report->image ?? 'default.jpg')) }}"
                            alt="{{ $report->name ?? 'Laporan' }}"
                            class="w-100 h-100" style="object-fit: cover;">
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">

                        {{-- Description --}}
                        <p class="text-dark fw-medium mb-1" style="font-size: 0.875rem; line-height: 1.5;">
                            {{ Str::limit($report->description ?? 'Deskripsi tidak tersedia', 80) }}
                        </p>
                        <p class="text-secondary mb-2" style="font-size: 0.775rem;">
                            {{ $report['user']['email'] ?? 'Email tidak tersedia' }}
                        </p>
                        <p id="province-{{ $report->id }}" class="text-secondary mb-3" style="font-size: 0.775rem;">
                            <i class="bi bi-geo-alt me-1"></i>Memuat lokasi...
                        </p>

                        {{-- Meta --}}
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-3 mt-auto">
                            <span class="badge border text-secondary fw-normal rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                {{ $report->type ?? 'Tidak diketahui' }}
                            </span>
                            <span class="badge border text-secondary fw-normal rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                {{ \Carbon\Carbon::parse($report->created_at)->format('d M Y') ?? '-' }}
                            </span>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3 text-secondary" style="font-size: 0.8rem;">
                                <span>
                                    <i class="bi bi-eye me-1"></i>{{ $report->viewers ?? '0' }}
                                </span>
                                <span style="cursor: pointer;" onclick="toggleLove({{ $report->id }})">
                                    <i class="bi bi-heart me-1" id="love-{{ $report->id }}"
                                        style="{{ $report->voting > 0 ? 'color: #dc3545;' : '' }}"></i>
                                    <span id="voting-count-{{ $report->id }}">{{ $report->voting ?? '0' }}</span>
                                </span>
                            </div>
                            <a href="{{ route('report.show', ['id' => $report->id]) }}"
                                class="btn btn-light border rounded-3 px-3 py-1 text-secondary" style="font-size: 0.8rem;">
                                Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            @empty
            <div class="col-12">
                <div class="border rounded-3 p-5 text-center">
                    <i class="bi bi-inbox text-secondary d-block mb-3" style="font-size: 2rem;"></i>
                    <p class="text-secondary mb-0" style="font-size: 0.875rem;">Tidak ada laporan yang tersedia.</p>
                </div>
            </div>
            @endforelse

        </div>
    </div>
</section>

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const reports = @json($reports);

        reports.forEach(report => {
            const provinceId = report.province;
            const provinceElement = document.getElementById(`province-${report.id}`);

            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json`)
                .then(response => response.json())
                .then(provinces => {
                    const province = provinces.find(p => p.id == provinceId);
                    const provinceName = province ? province.name : 'Lokasi tidak tersedia';
                    provinceElement.innerHTML = `<i class="bi bi-geo-alt me-1"></i>${provinceName}`;
                })
                .catch(() => {
                    provinceElement.textContent = 'Lokasi tidak tersedia';
                });
        });

        const provinceSelect = document.getElementById('province');
        fetch("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json")
            .then(response => response.json())
            .then(data => {
                data.forEach(province => {
                    const option = document.createElement('option');
                    option.value = province.id;
                    option.textContent = province.name;
                    provinceSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
    });

    function toggleLove(reportId) {
        const heartIcon = document.getElementById('love-' + reportId);
        const votingCountElement = document.getElementById('voting-count-' + reportId);
        let isLoved = heartIcon.style.color === 'rgb(220, 53, 69)';

        heartIcon.style.color = isLoved ? '' : '#dc3545';
        votingCountElement.innerText = parseInt(votingCountElement.innerText) + (isLoved ? -1 : 1);

        fetch(`/report/${reportId}/vote`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ vote: !isLoved })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                heartIcon.style.color = isLoved ? '#dc3545' : '';
                votingCountElement.innerText = parseInt(votingCountElement.innerText) + (isLoved ? 1 : -1);
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>
@endpush

@endsection