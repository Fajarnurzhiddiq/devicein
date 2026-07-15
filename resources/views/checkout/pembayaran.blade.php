@extends('layouts.app')

@section('content')
<main style="max-width: 600px; margin: 80px auto; padding: 0 20px; text-align: center; font-family: inherit;">

    <div style="background: #f9f9f9; padding: 40px 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        <div style="font-size: 50px; margin-bottom: 20px;">💳</div>
        <h2 style="font-weight: bold; margin-bottom: 10px; color: #000;">Selesaikan Pembayaran</h2>
        <p style="color: #666; font-size: 15px; margin-bottom: 25px; line-height: 1.5;">
            Pesanan Anda dengan nomor urut <strong>#{{ $pesanan->id }}</strong> berhasil dibuat.<br>
            Total yang harus dibayar: <strong style="color: #ff0000; font-size: 18px;">IDR
                {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
        </p>

        <button id="pay-button" class="btn-merah-solid"
            style="width: 100%; padding: 15px; font-size: 16px; font-weight: bold;">
            Bayar Sekarang
        </button>

        <a href="{{ route('kategori.index') }}"
            style="display: block; margin-top: 20px; color: #777; text-decoration: none; font-size: 14px;">
            Kembali Belanja
        </a>
    </div>

</main>

<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const payButton = document.getElementById('pay-button');

        // Fungsi untuk memicu kemunculan modal Snap Midtrans
        function triggerSnapPayment() {
            window.snap.pay('{{ $snapToken }}', {
                // Jika pembayaran sukses berhasiil dilakukan
                onSuccess: function(result) {
                    alert("Pembayaran sukses! Terima kasih.");
                    window.location.href = "/profil"; // Arahkan ke profil untuk lihat status baru
                },
                // Jika user memilih metode m-banking dan menunggu transfer (Pending)
                onPending: function(result) {
                    alert("Menunggu pembayaran Anda. Silakan selesaikan transfer.");
                    window.location.href = "/profil";
                },
                // Jika terjadi error sistem pembayaran
                onError: function(result) {
                    alert("Pembayaran gagal! Silakan coba beberapa saat lagi.");
                    window.location.href = "/checkout";
                },
                // Jika user menutup popup secara sengaja sebelum bayar
                onClose: function() {
                    alert('Anda menutup halaman pembayaran sebelum selesai.');
                }
            });
        }

        // Picu otomatis saat halaman selesai dimuat agar user tidak perlu klik lagi
        //triggerSnapPayment();

        // Jadikan tombol sebagai cadangan pemicu jika popup tertutup
        payButton.addEventListener('click', function(e) {
            e.preventDefault();
            triggerSnapPayment();
        });
    });
</script>
@endsection