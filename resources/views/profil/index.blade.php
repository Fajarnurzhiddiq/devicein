@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profil.css') }}">
@endpush

@section('content')
<main class="profil-container">

    <h2 class="page-title">Profil</h2>

    <div class="profile-header-card">
        <div class="profile-user-info">
            <form action="{{ route('profil.updateFoto') }}" method="POST" enctype="multipart/form-data"
                id="form-foto-profil">
                @csrf
                <div class="foto-profil-container">
                    <img src="{{ asset('images/' . ($user->profil_picture ?? 'default.png')) }}" alt="Foto Profil"
                        class="profile-avatar" id="preview-foto">

                    <label for="input-foto" class="overlay-ubah-foto" title="Ubah Foto">
                        <img src="{{ asset('images/edit.png') }}" alt="Ubah" class="icon-camera">
                    </label>

                    <input type="file" name="foto_profil" id="input-foto" accept="image/*" class="hidden-input">
                </div>

                <button type="submit" class="btn-merah-sm hidden" id="btn-simpan-foto"
                    style="margin-top: 10px;">Simpan</button>
            </form>

            <h3 class="profile-name">{{ $user->name }}</h3>
        </div>


    </div>

    <h3 class="section-title text-red">Informasi akun</h3>
    <div class="account-info-wrapper">
        <div class="info-row">
            <span class="info-label">Nama</span>
            <span class="info-value">{{ $user->name }}</span>
            <button class="btn-merah-sm" onclick="openModal('modalEditNama')">Ubah</button>
        </div>

        <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value">{{ $user->email }}</span>
            @if($user->google_id)
            <button class="btn-merah-sm" style="background-color: #999;"
                onclick="showCustomAlert('Akun ini tertaut dengan Google. Email tidak dapat diubah.')">Terkunci</button>
            @else
            <button class="btn-merah-sm"
                onclick="showCustomAlert('Fitur ubah email membutuhkan verifikasi OTP dan sedang dalam tahap pengembangan.')">Ubah</button>
            @endif
        </div>

        <div class="info-row">
            <span class="info-label">No Telp</span>
            <span class="info-value">{{ $user->no_telp ?? 'Belum diatur' }}</span>
            <button class="btn-merah-sm" onclick="openModal('modalEditTelp')">Ubah</button>
        </div>

        <div class="info-row">
            <span class="info-label">Password</span>
            <span class="info-value">*********</span>
            @if($user->google_id)
            <button class="btn-merah-sm" style="background-color: #999;"
                onclick="showCustomAlert('Akun ini tertaut dengan Google. Anda tidak menggunakan password untuk login.')">Terkunci</button>
            @else
            <button class="btn-merah-sm" onclick="showCustomAlert('Fitur ubah password segera dibuat.')">Ubah</button>
            @endif
        </div>
    </div>

    <div id="modalEditNama" class="modal-overlay hidden">
        <div class="modal-box">
            <h3 class="modal-title">Ubah Nama</h3>
            <form action="{{ route('profil.updateInfo') }}" method="POST">
                @csrf
                <input type="text" name="name" value="{{ $user->name }}" class="input-form"
                    placeholder="Masukkan nama baru" required>

                <div class="modal-actions">
                    <button type="button" class="btn-batal" onclick="closeModal('modalEditNama')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditTelp" class="modal-overlay hidden">
        <div class="modal-box">
            <h3 class="modal-title">Ubah Nomor Telepon</h3>
            <form action="{{ route('profil.updateInfo') }}" method="POST">
                @csrf
                <input type="number" name="no_telp" value="{{ $user->no_telp }}" class="input-form"
                    placeholder="Contoh: 081234567890" required>

                <div class="modal-actions">
                    <button type="button" class="btn-batal" onclick="closeModal('modalEditTelp')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalCustomAlert" class="modal-overlay hidden">
        <div class="modal-box" style="max-width: 350px; text-align: center;">
            <div style="font-size: 40px; margin-bottom: 10px; color: #ff0000;">⚠️</div>
            <h3 class="modal-title" style="margin-bottom: 10px; font-size: 18px;">Informasi</h3>

            <p id="customAlertText" style="color: #555; font-size: 14px; margin-bottom: 25px; line-height: 1.5;"></p>

            <div class="modal-actions" style="justify-content: center;">
                <button type="button" class="btn-simpan" onclick="closeModal('modalCustomAlert')"
                    style="width: 100%;">Mengerti</button>
            </div>
        </div>
    </div>

    <div id="modalTambahAlamat" class="modal-overlay hidden">
        <div class="modal-box modal-wide">
            <h3 class="modal-title">Tambah Alamat Pengiriman</h3>

            <form action="{{ route('profil.tambahAlamat') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Label Alamat</label>
                    <input type="text" name="label" class="input-form" placeholder="Contoh: Rumah, Kantor, Kos"
                        required>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="penerima" class="input-form" placeholder="Nama lengkap penerima"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="number" name="telepon" class="input-form" placeholder="Contoh: 081234567890"
                            required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Kota / Kabupaten</label>
                        <input type="text" name="kota" class="input-form" placeholder="Contoh: Pemalang, Semarang"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kode Pos</label>
                        <input type="number" name="kode_pos" class="input-form" placeholder="Contoh: 53261" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat_lengkap" class="input-form" rows="3"
                        placeholder="Nama jalan, gedung, RT/RW, desa, kecamatan, dsb." required
                        style="resize: vertical;"></textarea>
                </div>

                <div class="modal-actions" style="margin-top: 25px;">
                    <button type="button" class="btn-batal" onclick="closeModal('modalTambahAlamat')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditAlamat" class="modal-overlay hidden">
        <div class="modal-box modal-wide">
            <h3 class="modal-title">Ubah Alamat Pengiriman</h3>

            <form id="formEditAlamat" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Label Alamat</label>
                    <input type="text" name="label" id="edit_label" class="input-form" required>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="penerima" id="edit_penerima" class="input-form" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="number" name="telepon" id="edit_telepon" class="input-form" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Kota / Kabupaten</label>
                    <input type="text" name="kota" id="edit_kota" class="input-form" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Kode Pos</label>
                    <input type="number" name="kode_pos" id="edit_kodepos" class="input-form" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat_lengkap" id="edit_lengkap" class="input-form" rows="3" required
                        style="resize: vertical;"></textarea>
                </div>

                <div class="modal-actions" style="margin-top: 25px;">
                    <button type="button" class="btn-batal" onclick="closeModal('modalEditAlamat')">Batal</button>
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalHapusAlamat" class="modal-overlay hidden">
        <div class="modal-box" style="text-align: center;">
            <h3 class="modal-title text-red">Hapus Alamat?</h3>
            <p style="margin-bottom: 25px; color: #555;">Apakah Anda yakin ingin menghapus alamat pengiriman ini?
                Tindakan ini tidak dapat dibatalkan.</p>

            <form id="formHapusAlamat" method="POST">
                @csrf
                <div class="modal-actions">
                    <button type="button" class="btn-batal" onclick="closeModal('modalHapusAlamat')">Batal</button>
                    <button type="submit" class="btn-simpan">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <h3 class="section-title text-red" style="margin-top: 40px;">Alamat Pengiriman</h3>

    @forelse($daftarAlamat as $alamat)
    <div class="address-card">

        <div class="address-details">
            <p class="address-label">{{ $alamat->label }} {!! $alamat->is_utama ? '<span
                    style="color:red; font-size:12px;">(Utama)</span>' : '' !!}</p>
            <p class="address-text" style="font-weight: 600; margin-bottom: 5px;">Penerima: {{ $alamat->penerima }}</p>
            <p class="address-text">{{ $alamat->alamat_lengkap }}, {{ $alamat->kota }} - {{ $alamat->kode_pos }}</p>
            <p class="address-phone">No Telp {{ $alamat->telepon }}</p>

            <div class="address-actions">
                <button class="btn-merah-sm btn-edit-alamat" data-id="{{ $alamat->id }}"
                    data-label="{{ $alamat->label }}" data-penerima="{{ $alamat->penerima }}"
                    data-telepon="{{ $alamat->telepon }}" data-kota="{{ $alamat->kota }}"
                    data-kodepos="{{ $alamat->kode_pos }}" data-lengkap="{{ $alamat->alamat_lengkap }}">
                    Ubah
                </button>

                <button class="btn-merah-sm btn-hapus-alamat" data-id="{{ $alamat->id }}">Hapus</button>
            </div>
        </div>
        <div class="address-checkbox">
            <form action="{{ route('profil.setUtama', $alamat->id) }}" method="POST">
                @csrf
                <input type="checkbox" onchange="this.form.submit()" {{ $alamat->is_utama ? 'checked' : '' }}
                    title="Jadikan Alamat Utama">
            </form>
        </div>
    </div> @empty
    <div class="address-card">
        <div class="address-details">
            <p class="address-label">Rumah</p>
            <p class="address-text" style="font-weight: 600; margin-bottom: 5px;">Penerima: {{ $user->name }}</p>
            <p class="address-text">Belum ada alamat pengiriman yang ditambahkan.</p>
        </div>
    </div>
    @endforelse

    <div class="action-bottom-wrapper"
        style="margin-top: 25px; display: flex; flex-direction: column; align-items: flex-start; gap: 20px;">
        <button class="btn-merah-solid" onclick="openModal('modalTambahAlamat')">Tambah Alamat</button>
        <a href="{{ route('transaksi.index') }}" class="btn-outline-black"
            style="display: inline-block; text-align: center; text-decoration: none;">
            Lihat Riwayat Transaksi
        </a>
    </div>

</main>
@endsection

@push('scripts')
<script src="{{ asset('js/profil.js') }}"></script>
@endpush