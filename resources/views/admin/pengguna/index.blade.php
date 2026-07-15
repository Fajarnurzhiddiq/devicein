@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/pengguna.css') }}">
@endpush

@section('content')
<div class="page-header flex-between">
    <div>
        <h1>Manajemen Pengguna</h1>
        <p>Kelola akses, status, dan data pengguna sistem.</p>
    </div>
    <button class="btn-black">
        <span class="icon">+</span> Tambah Pengguna
    </button>
</div>

<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-title">TOTAL PENGGUNA</span>
            <div class="metric-icon" style="background: #f0f2f5;">👥</div>
        </div>
        <div class="metric-body">
            <h2>{{ number_format($metrik['total'], 0, ',', '.') }}</h2>
            <span class="trend text-red">+12%</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-title">AKTIF</span>
            <div class="metric-icon" style="background: #e8f5e9; color: #2e7d32;">✓</div>
        </div>
        <div class="metric-body">
            <h2>{{ number_format($metrik['aktif'], 0, ',', '.') }}</h2>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-title">DIBLOKIR</span>
            <div class="metric-icon" style="background: #ffebee; color: #c62828;">🚫</div>
        </div>
        <div class="metric-body">
            <h2>{{ number_format($metrik['diblokir'], 0, ',', '.') }}</h2>
            <span class="trend text-gray">-2</span>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-title">BARU (MINGGU INI)</span>
            <div class="metric-icon" style="background: #e3f2fd; color: #1565c0;">👤+</div>
        </div>
        <div class="metric-body">
            <h2>{{ number_format($metrik['baru_minggu_ini'], 0, ',', '.') }}</h2>
            <span class="trend text-green">+8%</span>
        </div>
    </div>
</div>

<div class="table-container mt-20">
    <div class="filter-bar flex-between">
        <div class="filter-left">
            <button class="btn-outline-sm"><span class="icon">≡</span> Filter</button>
            <button class="btn-outline-sm"><span class="icon">📥</span> Export</button>
        </div>
        <div class="pagination-top">
            <span class="text-muted">Showing {{ $pengguna->firstItem() ?? 0 }}-{{ $pengguna->lastItem() ?? 0 }} of
                {{ number_format($pengguna->total(), 0, ',', '.') }}</span>
            <div class="mini-pager">
                <a href="{{ $pengguna->previousPageUrl() }}"
                    class="pager-btn {{ $pengguna->onFirstPage() ? 'disabled' : '' }}">‹</a>
                <a href="{{ $pengguna->nextPageUrl() }}"
                    class="pager-btn {{ !$pengguna->hasMorePages() ? 'disabled' : '' }}">›</a>
            </div>
        </div>
    </div>

    <table class="admin-table user-table">
        <thead>
            <tr>
                <th style="width: 40px;"><input type="checkbox" class="cb-custom"></th>
                <th>Pengguna</th>
                <th>Kontak</th>
                <th>Status</th>
                <th>Peran</th>
                <th>Tgl Daftar</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengguna as $user)
            <tr>
                <td><input type="checkbox" class="cb-custom"></td>
                <td>
                    <div class="user-cell">
                        @php
                        // Logika Inisial Nama
                        $words = explode(' ', $user->name);
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) :
                        ''));
                        @endphp

                        @if($user->profil_picture && $user->profil_picture !== 'default.jpg')
                        <img src="{{ asset('images/' . $user->profil_picture) }}" alt="Avatar" class="user-avatar">
                        @else
                        <div class="user-avatar-initial">{{ $initials }}</div>
                        @endif

                        <strong>{{ $user->name }}</strong>
                    </div>
                </td>
                <td>
                    <div class="contact-cell">
                        <span class="email-text">{{ $user->email }}</span>
                        <span class="phone-text">{{ $user->no_telp ?? '-' }}</span>
                    </div>
                </td>
                <td>
                    @php
                    $statusClass = 'badge-success-light';
                    if($user->status == 'Diblokir') $statusClass = 'badge-danger-solid';
                    if($user->status == 'Nonaktif') $statusClass = 'badge-warning-light';
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ $user->status ?? 'Aktif' }}</span>
                </td>
                <td>
                    @if($user->role && $user->role->role_name == 'Admin')
                    <span class="badge badge-black">Admin</span>
                    @else
                    <span class="text-role">{{ $user->role->role_name ?? 'Customer' }}</span>
                    @endif
                </td>
                <td class="text-muted">{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
                <td style="text-align: right;">
                    <button type="button" class="btn-action" data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}" data-phone="{{ $user->no_telp }}"
                        data-role="{{ $user->role_id }}" data-status="{{ $user->status }}"
                        onclick="bukaModalEditPengguna(this)" title="Edit & Ubah Status">✏️</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 30px;">Belum ada data pengguna.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="modalEditPengguna" class="modal-overlay">
    <div class="modal-box" style="max-width: 500px;">
        <div class="modal-header">
            <h2>Edit Data & Status Pengguna</h2>
            <button type="button" class="btn-close" onclick="tutupModalPengguna()">×</button>
        </div>
        <form id="formEditPengguna" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group mb-15">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_user_name" required class="form-control">
                </div>

                <div class="form-group-row mb-15" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_user_email" required class="form-control">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telp" id="edit_user_phone" class="form-control"
                            placeholder="Opsional">
                    </div>
                </div>

                <div class="form-group-row mb-15" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">Peran (Role)</label>
                        <select name="role_id" id="edit_user_role" class="form-control" required>
                            @foreach($rolesList as $role)
                            <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="flex: 1;">
                        <label class="form-label">Status Akun</label>
                        <select name="status" id="edit_user_status" class="form-control" style="font-weight: bold;">
                            <option value="Aktif" style="color: #27ae60;">✅ Aktif</option>
                            <option value="Nonaktif" style="color: #d35400;">⚠️ Nonaktif</option>
                            <option value="Diblokir" style="color: #c0392b;">🚫 Diblokir</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer"
                style="padding: 15px 20px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-outline-sm" onclick="tutupModalPengguna()">Batal</button>
                <button type="submit" class="btn-black">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin/pengguna.js') }}"></script>
@endpush