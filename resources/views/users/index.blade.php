@extends('templates.app')

@section('content')
<div class="container py-5">

    {{-- Alerts --}}
    @if(Session::get('success'))
        <div class="d-flex align-items-center gap-2 mb-4 px-3 py-2" style="background: #f0faf4; border: 0.5px solid #a8d9b8; border-radius: 8px; font-size: 0.8rem; color: #0f6e56;">
            <i class="bi bi-check-circle"></i>
            {{ Session::get('success') }}
        </div>
    @endif
    @if(Session::get('deleted'))
        <div class="d-flex align-items-center gap-2 mb-4 px-3 py-2" style="background: #f0faf4; border: 0.5px solid #a8d9b8; border-radius: 8px; font-size: 0.8rem; color: #0f6e56;">
            <i class="bi bi-check-circle"></i>
            {{ Session::get('deleted') }}
        </div>
    @endif

    {{-- Header row --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <p class="fw-medium mb-0" style="font-size: 0.9rem;">Daftar Akun</p>
            <p class="text-secondary mb-0" style="font-size: 0.775rem;">Kelola seluruh akun pengguna</p>
        </div>
        <a href="{{ route('user.create') }}" class="btn-ukel-primary d-flex align-items-center gap-2 text-decoration-none">
            <i class="bi bi-person-plus" style="font-size: 0.8rem;"></i>
            Tambah Akun
        </a>
    </div>

    {{-- Card --}}
    <div style="background: #fff; border: 0.5px solid rgba(0,0,0,0.1); border-radius: 12px; overflow: hidden;">

        {{-- Search bar --}}
        <div class="px-4 py-3" style="border-bottom: 0.5px solid rgba(0,0,0,0.08);">
            <form action="{{ route('home.akun') }}" method="GET">
                <div class="d-flex align-items-center gap-2 px-3 py-2 ukel-input" style="max-width: 320px;">
                    <i class="bi bi-search text-secondary" style="font-size: 0.8rem;"></i>
                    <input type="search" name="search" placeholder="Cari pengguna..."
                        value="{{ request('search') }}"
                        class="border-0 bg-transparent w-100" style="outline: none; font-size: 0.825rem; color: inherit;">
                    <button type="submit" class="border-0 bg-transparent p-0" style="font-size: 0.75rem; color: #6c757d; cursor: pointer; white-space: nowrap;">Cari</button>
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table mb-0" style="font-size: 0.825rem;">
                <thead>
                    <tr style="border-bottom: 0.5px solid rgba(0,0,0,0.08);">
                        <th class="px-4 py-3 fw-medium text-secondary" style="font-size: 0.7rem; letter-spacing: 0.04em; white-space: nowrap;">#</th>
                        <th class="px-4 py-3 fw-medium text-secondary" style="font-size: 0.7rem; letter-spacing: 0.04em;">EMAIL</th>
                        <th class="px-4 py-3 fw-medium text-secondary" style="font-size: 0.7rem; letter-spacing: 0.04em;">PASSWORD</th>
                        <th class="px-4 py-3 fw-medium text-secondary" style="font-size: 0.7rem; letter-spacing: 0.04em;">ROLE</th>
                        <th class="px-4 py-3 fw-medium text-secondary text-center" style="font-size: 0.7rem; letter-spacing: 0.04em;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                    <tr style="border-bottom: 0.5px solid rgba(0,0,0,0.06);">
                        <td class="px-4 py-3 text-secondary">
                            {{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}
                        </td>
                        <td class="px-4 py-3">{{ $user['email'] }}</td>
                        <td class="px-4 py-3 text-secondary" style="font-family: var(--bs-font-monospace); font-size: 0.775rem;">
                            {{ $user['password'] }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="role-badge role-{{ strtolower($user['role']) }}">{{ $user['role'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <form action="{{ route('user.reset', $user['id']) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-ukel-sm btn-ukel-sm-outline">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </button>
                                </form>
                                <button class="btn-ukel-sm btn-ukel-sm-danger"
                                    onclick="showModalDelete({{ $user['id'] }}, '{{ $user['name'] }}')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-end px-4 py-3" style="border-top: 0.5px solid rgba(0,0,0,0.08);">
            {{ $users->links() }}
        </div>

    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal fade" id="ModalDeleteUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <form id="form-delete-user" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content" style="border: 0.5px solid rgba(0,0,0,0.1); border-radius: 12px; overflow: hidden;">
                <div class="modal-header px-4 py-3" style="border-bottom: 0.5px solid rgba(0,0,0,0.08);">
                    <p class="fw-medium mb-0" style="font-size: 0.875rem;">Hapus Akun</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
                </div>
                <div class="modal-body px-4 py-3 text-secondary" style="font-size: 0.825rem;">
                    Apakah Anda yakin ingin menghapus akun <span id="nama-user" class="fw-medium text-dark"></span>? Tindakan ini tidak dapat dibatalkan.
                </div>
                <div class="modal-footer px-4 py-3 gap-2" style="border-top: 0.5px solid rgba(0,0,0,0.08);">
                    <button type="button" class="btn-ukel-sm btn-ukel-sm-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-ukel-sm btn-ukel-sm-danger">Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('style')
<style>
.ukel-input {
    background: #f8f9fa;
    border: 0.5px solid rgba(0,0,0,0.12);
    border-radius: 8px;
    transition: border-color 0.15s;
}
.ukel-input:focus-within {
    border-color: rgba(0,0,0,0.35);
    background: #fff;
}
.ukel-input input::placeholder { color: #adb5bd; }

.btn-ukel-primary {
    padding: 8px 14px;
    font-size: 0.8rem;
    font-weight: 500;
    background: #212529;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: opacity 0.15s;
}
.btn-ukel-primary:hover { opacity: 0.85; color: #fff; }

.btn-ukel-sm {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 10px;
    font-size: 0.775rem;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.15s, opacity 0.15s;
    white-space: nowrap;
}
.btn-ukel-sm-outline {
    background: transparent;
    color: #495057;
    border: 0.5px solid rgba(0,0,0,0.18);
}
.btn-ukel-sm-outline:hover { background: #f8f9fa; }
.btn-ukel-sm-danger {
    background: transparent;
    color: #a32d2d;
    border: 0.5px solid rgba(163,45,45,0.3);
}
.btn-ukel-sm-danger:hover { background: #fff0f0; }

.role-badge {
    display: inline-block;
    padding: 3px 10px;
    font-size: 0.7rem;
    letter-spacing: 0.03em;
    border-radius: 20px;
}
.role-guest       { background: #f1efe8; color: #5f5e5a; border: 0.5px solid #d3d1c7; }
.role-staff       { background: #e6f1fb; color: #185fa5; border: 0.5px solid #b5d4f4; }
.role-head_staff  { background: #eeedfe; color: #534ab7; border: 0.5px solid #cecbf6; }

table thead tr { background: #f8f9fa; }
table tbody tr:last-child { border-bottom: none !important; }
table tbody tr:hover { background: #fafafa; }
</style>
@endpush

@push('script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script>
function showModalDelete(id, name) {
    let action = '{{ route('user.delete', ':id') }}';
    action = action.replace(':id', id);
    $('#form-delete-user').attr('action', action);
    $('#nama-user').text(name);
    $('#ModalDeleteUser').modal('show');
}
</script>
@endpush