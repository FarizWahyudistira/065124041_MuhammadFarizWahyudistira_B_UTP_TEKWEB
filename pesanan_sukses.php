<?php
session_start();

if (empty($_SESSION['pesanan_sukses'])) {
    header('Location: index.php');
    exit;
}

$data = $_SESSION['pesanan_sukses'];
unset($_SESSION['pesanan_sukses']);

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil — Toko Antik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .font-display { font-family: 'Playfair Display', serif; }</style>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col">

    <nav class="bg-white border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2">
                <span class="text-xl">🏺</span>
                <span class="font-display text-lg font-bold text-stone-800">Toko Antik</span>
            </a>
        </div>
    </nav>

    <div class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-8 sm:p-12 max-w-md w-full text-center">
            <!-- Icon sukses -->
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-4xl">✅</span>
            </div>

            <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-800 mb-2">Pesanan Berhasil!</h1>
            <p class="text-stone-500 text-sm mb-6">Terima kasih, <strong><?= htmlspecialchars($data['nama']) ?></strong>! Pesananmu sudah kami terima.</p>

            <!-- Detail pesanan -->
            <div class="bg-stone-50 rounded-xl p-4 mb-6 text-left">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-stone-500 text-sm">Kode Pesanan</span>
                    <span class="font-bold text-amber-800 tracking-wider text-sm"><?= htmlspecialchars($data['kode']) ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-500 text-sm">Total Pembayaran</span>
                    <span class="font-bold text-stone-800"><?= formatRupiah($data['total']) ?></span>
                </div>
            </div>

            <p class="text-stone-400 text-xs mb-6 leading-relaxed">
                Simpan kode pesanan kamu. Tim kami akan menghubungi kamu melalui email atau telepon untuk konfirmasi dan proses pengiriman.
            </p>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="index.php" class="flex-1 bg-amber-700 hover:bg-amber-600 text-white py-3 rounded-xl font-semibold transition-colors text-sm">
                    Belanja Lagi
                </a>
                <a href="admin/pesanan.php" class="flex-1 border border-stone-200 text-stone-600 py-3 rounded-xl font-medium hover:bg-stone-50 transition-colors text-sm">
                    Lihat Pesanan
                </a>
            </div>
        </div>
    </div>

</body>
</html>