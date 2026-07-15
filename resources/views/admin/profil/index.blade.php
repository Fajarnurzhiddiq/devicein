@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
@endpush

@section('content')
<div class="page-header mb-20">
    <h1>Profil Saya</h1>
    <p class="text-muted">Kelola informasi akun dan pengaturan keamanan Anda.</p>
</div>

@if(session('success'))
<div class="alert alert-success mb-20">
    <span class="icon">✅</span> {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger mb-20">
    <strong style="display:block; margin-bottom:10px;">Gagal menyimpan perubahan:</strong>
    <ul style="margin:0; padding-left:20px;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="profile-container">

    <div class="profile-sidebar">
        <div class="profile-card text-center">
            <div class="profile-img-preview" id="previewContainer">
                <img src="{{ asset('images/users/' . ($user->profil_picture ?? 'default.jpg')) }}" alt="Profil"
                    id="imgPreview">
            </div>

            <h3 class="profile-name">{{ $user->name }}</h3>
            <span class="profile-role badge-role">{{ $user->role->role_name ?? 'Administrator' }}</span>

            <div class="divider mt-20 mb-20"></div>

            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-label">Alamat Email</span>
                    <span class="stat-value">{{ $user->email }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Bergabung Pada</span>
                    <span class="stat-value">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-content">
        <div class="profile-card">
            <div class="card-header">
                <h2 class="card-title">Informasi Dasar</h2>
            </div>

            <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data"
                class="profile-form">
                @csrf
                @method('PUT')

                <div class="form-group mb-25">
                    <label>Ubah Foto Profil <span class="label-optional">(Opsional)</span></label>
                    <input type="file" name="profil_picture" id="profilPictureInput" accept="image/*"
                        class="form-control file-input">
                    <small class="text-help mt-5">Format: JPG, PNG, JPEG. Maksimal ukuran 2MB.</small>
                </div>

                <div class="form-grid mb-30">
                    <div class="form-group">
                        <label>Nama Lengkap <span class="text-red">*</span></label>
                        <input type="text" name="name" class="form-control input-modern"
                            value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Email <span class="text-red">*</span></label>
                        <input type="email" name="email" class="form-control input-modern"
                            value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <div class="card-header mt-10">
                    <h2 class="card-title">Ganti Password <span class="label-optional">(Kosongkan jika tidak
                            diubah)</span></h2>
                </div>

                <div class="form-grid mb-10">
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control input-modern"
                            placeholder="Minimal 8 karakter">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control input-modern"
                            placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="form-actions mt-30 pt-20">
                    <button type="submit" class="btn-save-modern">
                        <span class="icon">💾</span> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('profilPictureInput');
        const imgPreview = document.getElementById('imgPreview');

        if (fileInput && imgPreview) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        imgPreview.src = event.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush