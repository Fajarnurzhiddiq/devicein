@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/produk.css') }}">
@endpush

@section('content')
<div class="page-header flex-between">
    <div>
        <h1>Produk</h1>
        <p>Kelola inventaris dan katalog produk Anda.</p>
    </div>
    <button type="button" class="btn-black" onclick="bukaModalTambah()">
        <span class="icon">+</span> Tambah Produk
    </button>
</div>

<div class="filter-card">
    <form action="{{ route('admin.produk.index') }}" method="GET" class="filter-form">
        <div class="search-box">
            <span class="icon-search">🔍</span>
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk, SKU...">
        </div>

        <select name="kategori" class="filter-select" onchange="this.form.submit()">
            <option value="semua">Semua Kategori</option>
            @foreach($kategoriList as $kat)
            <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                {{ $kat }}
            </option>
            @endforeach
        </select>

        <select name="stok_filter" class="filter-select">
            <option value="">Stok</option>
            <option value="tersedia">Tersedia</option>
            <option value="habis">Habis</option>
        </select>

        <button type="button" class="btn-outline-filter">
            <span class="icon-filter">≡</span> Filter Lainnya
        </button>
    </form>
</div>

<div class="table-container">
    <table class="admin-table produk-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produk as $item)
            <tr>
                <td>
                    <div class="product-cell">
                        <img src="{{ asset('images/products/' . $item->gambar_produk) }}" alt="{{ $item->nama }}"
                            class="product-img-sm">
                        <div class="product-info">
                            <strong>{{ $item->nama }}</strong>
                            <span>SKU: PRD-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </td>
                <td>{{ $item->kategori ?? 'Lainnya' }}</td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td>
                    @if($item->stok > 0)
                    {{ $item->stok }}
                    @else
                    <span class="badge badge-danger-light text-red">0 (Habis)</span>
                    @endif
                </td>
                <td>
                    @if($item->stok > 0)
                    <span class="badge badge-success-light text-green">AKTIF</span>
                    @else
                    <span class="badge badge-secondary-light text-gray">NONAKTIF</span>
                    @endif
                </td>
                <td style="text-align: right;">
                    <button type="button" class="btn-action" data-id="{{ $item->id }}" data-nama="{{ $item->nama }}"
                        data-harga="{{ $item->harga }}" data-stok="{{ $item->stok }}"
                        data-kategori="{{ $item->kategori }}" data-deskripsi="{{ $item->deskripsi }}"
                        data-spesifikasi="{{ $item->spesifikasi }}"
                        data-gambar="{{ asset('images/products/' . $item->gambar_produk) }}"
                        onclick="bukaModalEdit(this)">✏️</button>

                    <button type="button" class="btn-action text-red" data-id="{{ $item->id }}"
                        data-nama="{{ $item->nama }}" onclick="bukaModalHapus(this)">🗑️</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px 0; color: #888;">
                    Tidak ada produk ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrapper">
        <div class="pagination-info">
            Menampilkan {{ $produk->firstItem() ?? 0 }}-{{ $produk->lastItem() ?? 0 }} dari {{ $produk->total() }}
            produk
        </div>
        <div class="pagination-controls">
            {{ $produk->appends(request()->query())->links('pagination::simple-tailwind') }}
        </div>
    </div>
</div>

<div id="modalEdit" class="modal-overlay">
    <div class="modal-box" style="max-width: 600px;">
        <div class="modal-header">
            <h2>Edit Produk</h2>
            <button type="button" class="btn-close" onclick="tutupModal('modalEdit')">×</button>
        </div>
        <form id="formEditProduk" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                <div class="form-group" style="align-items: center; text-align: center;">
                    <img id="edit_preview_gambar" src="" alt="Preview Produk"
                        style="width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 1px solid #ddd; margin-bottom: 10px;">

                    <input type="file" name="gambar_produk" id="edit_gambar" class="form-control" accept="image/*"
                        style="width: 100%;" onchange="previewGambarEdit(this)">

                    <small style="color: #888;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>

                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" id="edit_nama" required class="form-control">
                </div>
                <div class="form-group-row">
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" id="edit_harga" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" id="edit_stok" required class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" id="edit_kategori" class="form-control">
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Spesifikasi</label>
                    <textarea name="spesifikasi" id="edit_spesifikasi" class="form-control" rows="3"></textarea>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="tutupModal('modalEdit')">Batal</button>
                <button type="submit" class="btn-black">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div id="modalHapus" class="modal-overlay">
    <div class="modal-box modal-sm">
        <div class="modal-header">
            <h2 class="text-red">Konfirmasi Hapus</h2>
            <button type="button" class="btn-close" onclick="tutupModal('modalHapus')">×</button>
        </div>
        <form id="formHapusProduk" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-body text-center">
                <p>Apakah Anda yakin ingin menghapus produk ini?</p>
                <strong id="hapus_nama_produk" style="display: block; margin-top: 10px; font-size: 16px;"></strong>
                <p style="color: #888; font-size: 13px; margin-top: 5px;">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer" style="justify-content: center;">
                <button type="button" class="btn-outline" onclick="tutupModal('modalHapus')">Batal</button>
                <button type="submit" class="btn-danger">Ya, Hapus Produk</button>
            </div>
        </form>
    </div>
</div>

<div id="modalTambah" class="modal-overlay">
    <div class="modal-box" style="max-width: 600px;">
        <div class="modal-header">
            <h2>Tambah Produk Baru</h2>
            <button type="button" class="btn-close" onclick="tutupModal('modalTambah')">×</button>
        </div>
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data"
            id="formTambahProduk">
            @csrf
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">

                <div class="form-group" style="align-items: center; text-align: center;">
                    <img id="tambah_preview_gambar" src="{{ asset('images/products/default_product.jpg') }}"
                        alt="Preview Produk"
                        style="width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 1px solid #ddd; margin-bottom: 10px;">
                    <input type="file" name="gambar_produk" id="tambah_gambar" class="form-control" accept="image/*"
                        style="width: 100%;" onchange="previewGambarTambah(this)">
                </div>

                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" required class="form-control" placeholder="Masukkan nama produk...">
                </div>
                <div class="form-group-row">
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" required class="form-control" placeholder="Contoh: 15000000">
                    </div>
                    <div class="form-group">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" required class="form-control" placeholder="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Contoh: Smartphone">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"
                        placeholder="Tuliskan deskripsi lengkap produk..."></textarea>
                </div>
                <div class="form-group">
                    <label>Spesifikasi</label>
                    <textarea name="spesifikasi" class="form-control" rows="3"
                        placeholder="Tuliskan spesifikasi teknis produk..."></textarea>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="tutupModal('modalTambah')">Batal</button>
                <button type="submit" class="btn-black">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin/produk.js') }}"></script>
@endpush