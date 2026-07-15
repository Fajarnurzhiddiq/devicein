@extends('admin.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/hasil_cari.css') }}">
@endpush

@section('content')
<div class="page-header mb-20">
    <a href="javascript:history.back()" class="link-back">← Kembali</a>
    <h1>Hasil Pencarian</h1>
    <p>Menampilkan hasil untuk kata kunci: <strong class="text-blue">"{{ $keyword }}"</strong></p>
</div>

@if($hasilProduk->isEmpty() && $hasilPengguna->isEmpty() && $hasilPesanan->isEmpty())
<div class="empty-state text-center py-20 mt-20"
    style="background:#fff; border-radius:12px; border:1px solid #eee; padding:50px;">
    <div style="font-size: 50px; margin-bottom: 15px;">🕵️‍♂️</div>
    <h3>Tidak ada hasil yang ditemukan</h3>
    <p class="text-muted">Coba gunakan kata kunci lain atau periksa ejaan Anda.</p>
</div>
@else

<div class="search-results-container">

    @if($hasilProduk->isNotEmpty())
    <div class="result-section">
        <h2 class="section-title">📦 Hasil Produk ({{ $hasilProduk->count() }})</h2>
        <div class="result-grid">
            @foreach($hasilProduk as $produk)
            <div class="result-card">
                <img src="{{ asset('images/products/' . ($produk->gambar_produk ?? 'default_product.jpg')) }}" alt="IMG"
                    class="result-img">
                <div class="result-info">
                    <strong>{{ $produk->nama }}</strong>
                    <span class="text-muted">{{ $produk->kategori }}</span>
                    <div class="mt-5 text-red font-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($hasilPengguna->isNotEmpty())
    <div class="result-section">
        <h2 class="section-title">👥 Hasil Pengguna ({{ $hasilPengguna->count() }})</h2>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasilPengguna as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @php
                            $bdg = $user->status == 'Aktif' ? 'badge-success' : 'badge-danger';
                            @endphp
                            <span class="badge {{ $bdg }}">{{ $user->status ?? 'Aktif' }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if($hasilPesanan->isNotEmpty())
    <div class="result-section">
        <h2 class="section-title">🧾 Hasil Pesanan ({{ $hasilPesanan->count() }})</h2>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No. Order</th>
                        <th>Pelanggan</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasilPesanan as $trx)
                    <tr>
                        <td><strong>INV-{{ \Carbon\Carbon::parse($trx->dibuat_pada)->format('Ym') }}-{{ str_pad($trx->id, 3, '0', STR_PAD_LEFT) }}</strong>
                        </td>
                        <td>{{ $trx->pengguna->name ?? 'Guest' }}</td>
                        <td><span class="badge badge-secondary">{{ $trx->status_pesanan }}</span></td>
                        <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.pesanan.show', $trx->id) }}" class="text-blue"
                                style="text-decoration:none; font-weight:bold;">Detail ➔</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endif
@endsection