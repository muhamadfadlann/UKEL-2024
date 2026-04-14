@extends('templates.app')
@section('content')

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      {{-- Header info --}}
      <div class="d-flex align-items-center gap-3 mb-4">
        <div class="border rounded-2 d-flex align-items-center justify-content-center bg-light"
             style="width:44px; height:44px; flex-shrink:0;">
          <i class="bi bi-person text-dark" style="font-size:1.1rem;"></i>
        </div>
        <div>
          <p class="mb-0 fw-medium text-dark" style="font-size:0.9rem;">
            {{ old('user', $report->user->email) ?? 'Penulis tidak tersedia' }}
          </p>
          <p class="mb-0 text-secondary" style="font-size:0.8rem;">
            {{ old('date', $report->created_at->format('d M Y')) ?? '-' }}
          </p>
        </div>
        {{-- Status badge --}}
        @if($report->response?->response_status === 'DONE')
          <span class="ms-auto badge border text-success fw-normal px-3 py-2 rounded-pill" style="font-size:0.7rem;">Selesai</span>
        @elseif($report->response?->response_status === 'ON_PROGRESS')
          <span class="ms-auto badge border text-warning fw-normal px-3 py-2 rounded-pill" style="font-size:0.7rem;">Sedang diproses</span>
        @elseif($report->response?->response_status === 'REJECTED')
          <span class="ms-auto badge border text-danger fw-normal px-3 py-2 rounded-pill" style="font-size:0.7rem;">Ditolak</span>
        @else
          <span class="ms-auto badge border text-secondary fw-normal px-3 py-2 rounded-pill" style="font-size:0.7rem;">Menunggu</span>
        @endif
      </div>

      {{-- Gambar --}}
      <div class="rounded-3 overflow-hidden border mb-4" style="height:360px;">
        <img src="{{ asset('assets/images/' . (old('image', $report->image) ?? 'default.jpg')) }}"
             class="w-100 h-100"
             alt="{{ old('name', $report->name) ?? 'Gambar laporan' }}"
             style="object-fit:cover;">
      </div>

      {{-- Deskripsi --}}
      <div class="border rounded-3 p-4 bg-white mb-4">
        <p class="text-secondary mb-2" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Deskripsi laporan</p>
        <p class="text-dark mb-0" style="font-size:0.9rem; line-height:1.7;">
          {{ old('name', $report->description) ?? 'Deskripsi tidak tersedia' }}
        </p>
      </div>

      {{-- Action panel --}}
      @if(is_null($report->response?->response_status))

        <div class="border rounded-3 p-4 bg-white">
          <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Tindakan</p>
          <div class="d-flex gap-2">
            <form action="{{ route('response.status', $report->id) }}" method="POST">
              @csrf
              <input type="hidden" name="response_status" value="ON_PROGRESS">
              <button class="btn btn-dark px-4" type="submit" style="font-size:0.825rem;">Berikan progres</button>
            </form>
            <form action="{{ route('response.status', $report->id) }}" method="POST">
              @csrf
              <input type="hidden" name="response_status" value="REJECTED">
              <button class="btn btn-outline-dark px-4" type="submit" style="font-size:0.825rem;">Tolak laporan</button>
            </form>
          </div>
        </div>

      @elseif($report->response?->response_status === 'ON_PROGRESS')

        <div class="border rounded-3 p-4 bg-white mb-4">
          <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Ubah status</p>
          <div class="d-flex gap-2">
            <form action="{{ route('response.status', $report->id) }}" method="POST">
              @csrf
              <input type="hidden" name="response_status" value="ON_PROGRESS">
              <button class="btn btn-dark px-4" type="submit" style="font-size:0.825rem;">Berikan progres</button>
            </form>
            <form action="{{ route('response.update.status', $report->id) }}" method="POST">
              @csrf
              @method('PATCH')
              <input type="hidden" name="response_status" value="DONE">
              <button class="btn btn-outline-dark px-4" type="submit" style="font-size:0.825rem;">Nyatakan selesai</button>
            </form>
          </div>
        </div>

        <div class="border rounded-3 p-4 bg-white">
          <p class="text-secondary mb-3" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Kirim response progress</p>
          <form action="{{ route('response.progress', $report->id) }}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="response_progress" class="form-label text-secondary" style="font-size:0.825rem;">Isi response</label>
              <textarea name="response_progress" id="response_progress"
                        class="form-control"
                        rows="5"
                        placeholder="Tulis response progress..."
                        style="font-size:0.85rem; resize:vertical;"></textarea>
            </div>
            <button type="submit" class="btn btn-dark px-4" style="font-size:0.825rem;">Kirim response</button>
          </form>
        </div>

      @else

        <div class="border rounded-3 p-4 bg-white">
          <p class="text-secondary mb-1" style="font-size:0.75rem; letter-spacing:0.05em; text-transform:uppercase; font-weight:500;">Status laporan</p>
          <p class="mb-0 text-dark fw-medium" style="font-size:0.9rem;">{{ $report->response?->response_status }}</p>
        </div>

      @endif

    </div>
  </div>
</div>

@endsection