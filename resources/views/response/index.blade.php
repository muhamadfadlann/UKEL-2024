@extends('templates.app')
@section('content')

<div class="container py-5">

  {{-- Filter & Export --}}
  <div class="row g-4 mb-5">

    {{-- Search --}}
    <div class="col-12">
      <div class="border rounded-3 p-4 bg-white">
        <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Filter laporan</p>
        <form method="GET" action="{{ route('response') }}" class="row g-3">
          <div class="col-md-10">
            <label for="province-search" class="form-label text-secondary" style="font-size:0.825rem;">Pilih provinsi</label>
            <select name="province" id="province-search" class="form-select" style="font-size:0.85rem;">
              <option value="">Semua provinsi</option>
            </select>
          </div>
          <div class="col-md-2 align-self-end">
            <button type="submit" class="btn btn-dark w-100" style="font-size:0.825rem;">Cari</button>
          </div>
        </form>
      </div>
    </div>

    {{-- Export --}}
    <div class="col-12">
      <div class="border rounded-3 p-4 bg-white">
        <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Export data</p>
        <form method="GET" action="{{ route('report.export') }}" class="row g-3">
          <div class="col-md-6">
            <label for="province-export" class="form-label text-secondary" style="font-size:0.825rem;">Pilih provinsi untuk export</label>
            <select name="province" id="province-export" class="form-select" style="font-size:0.85rem;">
              <option value="">Semua provinsi</option>
            </select>
          </div>
          <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-outline-dark w-100" id="export-button" disabled style="font-size:0.825rem;">
              <i class="bi bi-download me-1"></i> Export
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>

  {{-- Tabel --}}
  <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Daftar laporan</p>
  <div class="border rounded-3 overflow-hidden bg-white">
    <div class="table-responsive">
      <table class="table mb-0" style="font-size:0.85rem;">
        <thead style="background:#f8f9fa; border-bottom:1px solid #e9ecef;">
          <tr>
            <th class="px-4 py-3 text-secondary fw-normal" style="font-size:0.75rem; letter-spacing:0.04em; text-transform:uppercase;">#</th>
            <th class="px-4 py-3 text-secondary fw-normal" style="font-size:0.75rem; letter-spacing:0.04em; text-transform:uppercase;">Pengirim</th>
            <th class="px-4 py-3 text-secondary fw-normal" style="font-size:0.75rem; letter-spacing:0.04em; text-transform:uppercase;">Provinsi</th>
            <th class="px-4 py-3 text-secondary fw-normal" style="font-size:0.75rem; letter-spacing:0.04em; text-transform:uppercase;">Deskripsi</th>
            <th class="px-4 py-3 text-secondary fw-normal" style="font-size:0.75rem; letter-spacing:0.04em; text-transform:uppercase;">Voting</th>
            <th class="px-4 py-3 text-secondary fw-normal" style="font-size:0.75rem; letter-spacing:0.04em; text-transform:uppercase;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($responses as $index => $report)
          <tr style="border-bottom:0.5px solid #f0f0f0;">
            <td class="px-4 py-3 text-secondary">{{ $index + 1 }}</td>
            <td class="px-4 py-3">
              <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('assets/images/' . ($report->image ?? 'default.jpg')) }}"
                     alt="{{ $report->name ?? 'No Name' }}"
                     style="width:40px; height:40px; object-fit:cover; border-radius:8px; border:0.5px solid #e9ecef;">
                <span class="text-secondary" style="font-size:0.825rem;">{{ $report['user']['email'] ?? 'Tidak tersedia' }}</span>
              </div>
            </td>
            <td class="px-4 py-3 text-secondary" id="province-{{ $report->id }}">
              <span class="text-secondary" style="font-size:0.8rem;">Memuat...</span>
            </td>
            <td class="px-4 py-3" style="max-width:260px;">
              <span class="text-dark" style="font-size:0.825rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                {{ $report->description ?? 'Tidak tersedia' }}
              </span>
            </td>
            <td class="px-4 py-3">
              <span class="text-secondary" style="font-size:0.825rem;">
                <i class="bi bi-eye me-1"></i>{{ $report->voting ?? 0 }}
              </span>
            </td>
            <td class="px-4 py-3">
              <a href="{{ route('response.show', ['id' => $report->id]) }}"
                 class="btn btn-sm btn-outline-dark px-3"
                 style="font-size:0.775rem;">Detail</a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center text-secondary py-5" style="font-size:0.875rem;">
              Tidak ada laporan yang tersedia.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const provinceSelectSearch = document.getElementById('province-search');
  const provinceSelectExport = document.getElementById('province-export');
  const exportButton = document.getElementById('export-button');
  const reports = @json($responses);
  let availableProvinces = [];

  reports.forEach(report => {
    if (!availableProvinces.includes(report.province)) {
      availableProvinces.push(report.province);
    }
  });

  fetch("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json")
    .then(r => r.json())
    .then(data => {
      data.forEach(province => {
        const opt1 = document.createElement('option');
        opt1.value = province.id;
        opt1.textContent = province.name;
        provinceSelectSearch.appendChild(opt1);

        if (availableProvinces.includes(province.id)) {
          const opt2 = document.createElement('option');
          opt2.value = province.id;
          opt2.textContent = province.name;
          provinceSelectExport.appendChild(opt2);
        }
      });
    })
    .catch(err => console.error('Error:', err));

  provinceSelectExport.addEventListener('change', function () {
    exportButton.disabled = !(this.value === '' || availableProvinces.includes(this.value));
  });
});
</script>
@endpush
@endsection