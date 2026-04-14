@extends('templates.app')
@section('content')

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      {{-- Gambar --}}
      <div class="rounded-3 overflow-hidden border mb-4" style="height:360px;">
        <img src="{{ asset('assets/images/' . (old('image', $report->image) ?? 'default.jpg')) }}"
             class="w-100 h-100"
             alt="{{ old('name', $report->name) ?? 'Gambar laporan' }}"
             style="object-fit:cover;">
      </div>

      {{-- Meta info --}}
      <div class="border rounded-3 p-4 bg-white mb-4">
        <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
          <div>
            <p class="mb-1 fw-medium text-dark" style="font-size:0.95rem;">
              {{ old('name', $report->description) ?? 'Deskripsi tidak tersedia' }}
            </p>
            <p class="mb-0 text-secondary" style="font-size:0.8rem;">
              {{ old('type', $report->type) ?? 'Tidak diketahui' }}
            </p>
          </div>
          {{-- Status badge --}}
          @php
            $status = $report->response?->response_status;
            $badgeClass = match($status) {
              'DONE'        => 'text-success',
              'REJECTED'    => 'text-danger',
              'ON_PROGRESS' => 'text-warning',
              default       => 'text-secondary',
            };
            $badgeLabel = match($status) {
              'DONE'        => 'Selesai',
              'REJECTED'    => 'Ditolak',
              'ON_PROGRESS' => 'Sedang diproses',
              default       => 'Menunggu',
            };
          @endphp
          <span class="badge border fw-normal px-3 py-2 rounded-pill {{ $badgeClass }}" style="font-size:0.7rem; flex-shrink:0;">
            {{ $badgeLabel }}
          </span>
        </div>

        <div style="border-top:0.5px solid #f0f0f0; padding-top:12px;">
          <table style="width:100%; font-size:0.825rem;">
            <tr>
              <td class="text-secondary py-1" style="width:90px;">Penulis</td>
              <td class="text-dark py-1">{{ old('user', $report->user->email) ?? 'Tidak tersedia' }}</td>
            </tr>
            <tr>
              <td class="text-secondary py-1">Tanggal</td>
              <td class="text-dark py-1">{{ old('date', $report->created_at->format('d M Y')) ?? '-' }}</td>
            </tr>
          </table>
        </div>
      </div>

      {{-- Komentar --}}
      <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">
        Komentar
      </p>

      @forelse ($comments as $comment)
      <div class="border rounded-3 p-4 bg-white mb-2">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="text-dark fw-medium" style="font-size:0.825rem;">{{ $comment['user']['email'] }}</span>
          <span class="text-secondary" style="font-size:0.775rem;">{{ $comment->created_at->diffForHumans() }}</span>
        </div>
        <p class="mb-0 text-dark" style="font-size:0.85rem; line-height:1.6;">{{ $comment->comment }}</p>
      </div>
      @empty
      <div class="border rounded-3 p-4 bg-white mb-4 text-center">
        <p class="text-secondary mb-0" style="font-size:0.875rem;">Belum ada komentar.</p>
      </div>
      @endforelse

      {{-- Form komentar --}}
      <div class="border rounded-3 p-4 bg-white mt-4">
        <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">
          Tambah komentar
        </p>
        <form action="{{ route('report.comment', $report->id) }}" method="POST">
          @csrf
          <div class="mb-3">
            <textarea
              class="form-control @error('comment') is-invalid @enderror"
              id="comment"
              name="comment"
              rows="4"
              placeholder="Tulis komentar Anda..."
              style="font-size:0.85rem; resize:vertical;"
              required
            ></textarea>
            @error('comment')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <button type="submit" class="btn btn-dark px-4" style="font-size:0.825rem;">
            Kirim komentar
          </button>
        </form>
      </div>

    </div>
  </div>
</div>

@endsection