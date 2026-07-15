@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@section('content')
<main class="checkout-container">

    <form action="{{ route('checkout.bayar') }}" method="POST" id="formCheckoutBayar">
        @csrf

        @foreach($keranjang as $item)
        <input type="hidden" name="items[]" value="{{ $item->id }}">
        @endforeach

        <div class="checkout-grid">

            <div class="checkout-left">
                <h3 class="section-title">Pesanan</h3>
                <div class="checkout-card">
                    @foreach($keranjang as $item)
                    <div class="checkout-product-item">
                        <img src="{{ asset('images/products/' . $item->produk->gambar_produk) }}" alt="Produk"
                            class="product-img">
                        <div class="product-info">
                            <h4 class="product-name text-red">{{ strtoupper($item->produk->nama) }}</h4>
                            <p class="product-price">IDR {{ number_format($item->produk->harga, 0, ',', '.') }}</p>

                            <div class="product-specs" style="margin-top: 15px;">
                                <p style="font-weight: bold; color: #ff0000; margin-bottom: 5px;">Spesifikasi</p>
                                <p style="font-size: 12px; color: #555;">
                                    @if(!empty($item->produk->spesifikasi))
                                    {!! nl2br(e($item->produk->spesifikasi)) !!}
                                    @else
                                    Tidak ada spesifikasi.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="product-qty">
                            <p>Jumlah barang: {{ $item->jumlah }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <h3 class="section-title">Alamat Pengiriman</h3>
                <div class="checkout-card address-card">

                    <input type="hidden" name="id_alamat_terpilih" id="input_id_alamat"
                        value="{{ $alamatUtama ? $alamatUtama->id : '' }}">

                    @if($alamatUtama)
                    <p class="address-label" id="display_label">{{ $alamatUtama->label }} - {{ $alamatUtama->penerima }}
                    </p>
                    <p class="address-text" id="display_text">{{ $alamatUtama->alamat_lengkap }},
                        {{ $alamatUtama->kota }}
                        {{ $alamatUtama->kode_pos }}
                    </p>
                    <p class="address-phone" id="display_phone">No Telp {{ $alamatUtama->telepon }}</p>

                    <button type="button" class="btn-merah-solid btn-sm"
                        onclick="openModal('modalPilihAlamat')">Ganti</button>
                    @else
                    <p class="text-danger" id="display_label">Belum ada alamat utama.</p>
                    <p class="address-text" id="display_text">-</p>
                    <p class="address-phone" id="display_phone">-</p>
                    <button type="button" class="btn-merah-solid btn-sm" onclick="openModal('modalPilihAlamat')">Pilih
                        Alamat</button>
                    @endif
                </div>

                <h3 class="section-title">Metode Pengiriman</h3>
                <div class="checkout-card shipping-card">
                    <input type="hidden" name="metode_pengiriman" id="input_metode_pengiriman" value="Standard">
                    <input type="hidden" name="biaya_pengiriman" id="input_biaya_pengiriman" value="25000">

                    <p id="display_pengiriman" style="font-weight: bold; color: #333; font-size: 15px;">Standard -
                        Rp25.000
                    </p>

                    <button type="button" class="btn-merah-solid btn-sm"
                        onclick="openModal('modalPilihPengiriman')">Ganti</button>
                </div>
            </div>

            <div class="checkout-right">
                <div class="summary-card">
                    <h3 class="summary-title text-red">Ringkasan Belanja</h3>

                    <input type="hidden" id="raw_subtotal" value="{{ $subtotal }}">

                    <div class="summary-row">
                        <span>Harga barang</span>
                        <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Diskon</span>
                        <span>Rp0</span>
                    </div>
                    <div class="summary-row">
                        <span>Biaya pengiriman</span>
                        <span id="summary_pengiriman">Rp{{ number_format($biayaPengiriman, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Voucher/Promo</span>
                        <span>Rp0</span>
                    </div>

                    <hr class="summary-divider">

                    <div class="summary-row total-row">
                        <span>Total Harga</span>
                        <span class="text-red" id="summary_total">Rp{{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>

                    <button class="btn-bayar-sekarang">Bayar
                        Sekarang</button>
                </div>
            </div>

        </div>
    </form>



</main>

<div id="modalPilihAlamat" class="modal-overlay hidden">
    <div class="modal-box" style="max-width: 600px; width: 90%;">
        <h3 class="modal-title" style="margin-bottom: 20px;">Pilih Alamat Pengiriman</h3>

        <div class="address-list-container" style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
            @forelse($daftarAlamat as $alamat)
            <div class="address-item"
                style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 8px; transition: border-color 0.2s;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="flex: 1; padding-right: 15px;">
                        <p style="font-weight: bold; font-size: 15px; color: #333; margin-bottom: 5px;">
                            {{ $alamat->label }} {!! $alamat->is_utama ? '<span
                                style="color:#ff0000; font-size:12px;">[Utama]</span>' : '' !!}
                        </p>
                        <p style="font-size: 14px; font-weight: bold; margin-bottom: 5px;">{{ $alamat->penerima }}</p>
                        <p style="font-size: 13px; color: #666; margin-bottom: 5px;">{{ $alamat->alamat_lengkap }},
                            {{ $alamat->kota }} - {{ $alamat->kode_pos }}
                        </p>
                        <p style="font-size: 13px; color: #666;">No Telp: {{ $alamat->telepon }}</p>
                    </div>

                    <button type="button" class="btn-merah-solid btn-sm" onclick="pilihAlamat(
                                '{{ $alamat->id }}', 
                                '{{ addslashes($alamat->label) }}', 
                                '{{ addslashes($alamat->penerima) }}', 
                                '{{ addslashes($alamat->alamat_lengkap) }}', 
                                '{{ addslashes($alamat->kota) }}', 
                                '{{ addslashes($alamat->kode_pos) }}', 
                                '{{ addslashes($alamat->telepon) }}'
                            )">Pilih</button>
                </div>
            </div>
            @empty
            <p style="text-align: center; color: #777; margin: 20px 0;">Anda belum memiliki alamat yang tersimpan.</p>
            @endforelse
        </div>

        <div class="modal-actions"
            style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
            <a href="{{ route('profil.index') }}"
                style="color: #ff0000; text-decoration: none; font-weight: bold; font-size: 14px;">+ Tambah Alamat
                Baru</a>

            <button type="button" class="btn-batal" onclick="closeModal('modalPilihAlamat')">Tutup</button>
        </div>
    </div>
</div>

<div id="modalPilihPengiriman" class="modal-overlay hidden">
    <div class="modal-box" style="max-width: 500px; width: 90%;">
        <h3 class="modal-title" style="margin-bottom: 20px;">Pilih Metode Pengiriman</h3>

        <div class="shipping-list-container" style="display: flex; flex-direction: column; gap: 15px;">

            <div class="address-item"
                style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-weight: bold; font-size: 15px; color: #333; margin-bottom: 5px;">
                        Gratis Ongkir <span style="font-size: 12px; color: #ff0000; font-weight: normal;">(Butuh
                            Voucher)</span>
                    </p>
                    <p style="font-size: 13px; color: #666;">Estimasi 3-5 Hari</p>
                </div>
                <button type="button" class="btn-merah-solid btn-sm" onclick="pilihPengiriman('Gratis Ongkir', 0)">Pilih
                    Rp0</button>
            </div>

            <div class="address-item"
                style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-weight: bold; font-size: 15px; color: #333; margin-bottom: 5px;">Standard</p>
                    <p style="font-size: 13px; color: #666;">Estimasi 2-3 Hari</p>
                </div>
                <button type="button" class="btn-merah-solid btn-sm" onclick="pilihPengiriman('Standard', 25000)">Pilih
                    Rp25.000</button>
            </div>

            <div class="address-item"
                style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-weight: bold; font-size: 15px; color: #333; margin-bottom: 5px;">Express</p>
                    <p style="font-size: 13px; color: #666;">Estimasi 1 Hari Sampai</p>
                </div>
                <button type="button" class="btn-merah-solid btn-sm" onclick="pilihPengiriman('Express', 50000)">Pilih
                    Rp50.000</button>
            </div>

        </div>

        <div class="modal-actions" style="margin-top: 25px; text-align: center;">
            <button type="button" class="btn-batal" onclick="closeModal('modalPilihPengiriman')">Batal</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Fungsi untuk membuka modal
window.openModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('hidden');
};

// Fungsi untuk menutup modal
window.closeModal = function(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.add('hidden');
};

// Fungsi canggih untuk mengubah teks alamat tanpa reload halaman
window.pilihAlamat = function(id, label, penerima, lengkap, kota, kodepos, telepon) {
    // 1. Simpan ID ke hidden input
    document.getElementById('input_id_alamat').value = id;

    // 2. Ubah teks di layar
    document.getElementById('display_label').innerText = label + ' - ' + penerima;
    document.getElementById('display_text').innerText = lengkap + ', ' + kota + ' ' + kodepos;
    document.getElementById('display_phone').innerText = 'No Telp ' + telepon;

    // 3. Tutup Modal
    closeModal('modalPilihAlamat');
};

// Fungsi untuk mengubah pengiriman dan menghitung ulang total harga
window.pilihPengiriman = function(namaMetode, hargaOngkir) {
    // 1. Update value di input hidden untuk dikirim ke database
    document.getElementById('input_metode_pengiriman').value = namaMetode;
    document.getElementById('input_biaya_pengiriman').value = hargaOngkir;

    // 2. Format harga ke format Rupiah (tanpa desimal)
    const formatRupiah = hargaOngkir === 0 ? 'Rp0' : 'Rp' + new Intl.NumberFormat('id-ID').format(hargaOngkir);

    // 3. Update tampilan teks di dalam kotak pengiriman (Kolom Kiri)
    document.getElementById('display_pengiriman').innerText = namaMetode + ' - ' + formatRupiah;

    // 4. Update baris "Biaya pengiriman" di Ringkasan Belanja (Kolom Kanan)
    document.getElementById('summary_pengiriman').innerText = formatRupiah;

    // 5. Ambil nilai subtotal, tambahkan dengan ongkir baru, lalu update Total Harga
    const subtotal = parseInt(document.getElementById('raw_subtotal').value);
    const totalBaru = subtotal + hargaOngkir;

    document.getElementById('summary_total').innerText = 'Rp' + new Intl.NumberFormat('id-ID').format(totalBaru);

    // 6. Tutup modal setelah dipilih
    closeModal('modalPilihPengiriman');
};

// Fungsi untuk memilih metode pembayaran
window.pilihPembayaran = function(element) {
    // 1. Hapus class 'active' dari semua opsi pembayaran
    const allOptions = document.querySelectorAll('.pay-option');
    allOptions.forEach(opt => {
        opt.classList.remove('active');
    });

    // 2. Tambahkan class 'active' ke elemen yang baru saja diklik
    element.classList.add('active');

    // 3. Ambil nama metode dari atribut 'data-method' dan simpan ke hidden input
    const selectedMethod = element.getAttribute('data-method');
    document.getElementById('input_metode_pembayaran').value = selectedMethod;
};
</script>
@endpush