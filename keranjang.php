<?php
session_start();
require_once 'koneksi.php';

// Update qty
if (isset($_POST['update_qty'])) {
    $id  = (int)$_POST['produk_id'];
    $qty = (int)$_POST['qty'];
    if (isset($_SESSION['keranjang'][$id])) {
        $stok = $_SESSION['keranjang'][$id]['stok'];
        if ($qty <= 0) {
            unset($_SESSION['keranjang'][$id]);
        } else {
            $_SESSION['keranjang'][$id]['qty'] = min($qty, $stok);
        }
    }
    header('Location: keranjang.php');
    exit;
}

// Hapus item
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    unset($_SESSION['keranjang'][$id]);
    header('Location: keranjang.php');
    exit;
}

// Kosongkan keranjang
if (isset($_GET['kosongkan'])) {
    unset($_SESSION['keranjang']);
    header('Location: keranjang.php');
    exit;
}

$keranjang = $_SESSION['keranjang'] ?? [];

// Hitung total
$total = 0;
foreach ($keranjang as $item) {
    $total += $item['harga'] * $item['qty'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang — Toko Antik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .font-display { font-family: 'Playfair Display', serif; }</style>
</head>
<body class="bg-stone-50 text-stone-800">

    <?php include 'navbar.php'; ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
        <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-800 mb-6">Keranjang Belanja</h1>

        <?php if (empty($keranjang)): ?>
        <!-- Keranjang kosong -->
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-12 text-center">
            <div class="text-6xl mb-4">🛒</div>
            <p class="text-stone-500 font-medium text-lg mb-2">Keranjang kamu kosong</p>
            <p class="text-stone-400 text-sm mb-6">Yuk, pilih barang antik yang kamu suka!</p>
            <a href="index.php" class="inline-block bg-amber-700 hover:bg-amber-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors">
                Lihat Koleksi
            </a>
        </div>

        <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Daftar item -->
            <div class="lg:col-span-2 flex flex-col gap-4">
                <?php foreach ($keranjang as $item): ?>
                <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-4 sm:p-5 flex gap-4">
                    <!-- Gambar -->
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl bg-amber-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                        <?php if ($item['gambar'] && file_exists('uploads/' . $item['gambar'])): ?>
                            <img src="uploads/<?= htmlspecialchars($item['gambar']) ?>" class="w-full h-full object-cover" />
                        <?php else: ?>
                            <span class="text-3xl opacity-30">🏺</span>
                        <?php endif; ?>
                    </div>

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <p class="font-display font-semibold text-stone-800 text-sm sm:text-base leading-snug mb-1 line-clamp-2">
                            <?= htmlspecialchars($item['nama']) ?>
                        </p>
                        <p class="text-amber-700 font-bold text-sm sm:text-base mb-3"><?= formatRupiah($item['harga']) ?></p>

                        <!-- Qty + hapus -->
                        <div class="flex items-center gap-3 flex-wrap">
                            <form method="POST" class="flex items-center gap-2">
                                <input type="hidden" name="produk_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="update_qty" onclick="this.form.qty.value=Math.max(0,parseInt(this.form.qty.value)-1)"
                                    class="w-8 h-8 rounded-lg border border-stone-200 hover:bg-stone-100 transition-colors flex items-center justify-center font-bold text-stone-600">−</button>
                                <input type="number" name="qty" value="<?= $item['qty'] ?>" min="0" max="<?= $item['stok'] ?>"
                                    class="w-12 text-center border border-stone-200 rounded-lg py-1 text-sm focus:outline-none focus:border-amber-400" />
                                <button type="submit" name="update_qty" onclick="this.form.qty.value=Math.min(<?= $item['stok'] ?>,parseInt(this.form.qty.value)+1)"
                                    class="w-8 h-8 rounded-lg border border-stone-200 hover:bg-stone-100 transition-colors flex items-center justify-center font-bold text-stone-600">+</button>
                                <button type="submit" name="update_qty" class="text-xs text-stone-400 hover:text-stone-600 underline ml-1">Update</button>
                            </form>

                            <a href="keranjang.php?hapus=<?= $item['id'] ?>"
                               onclick="return confirm('Hapus produk ini dari keranjang?')"
                               class="text-xs text-red-400 hover:text-red-600 underline">Hapus</a>
                        </div>
                    </div>

                    <!-- Subtotal -->
                    <div class="text-right flex-shrink-0 hidden sm:block">
                        <p class="text-xs text-stone-400 mb-1">Subtotal</p>
                        <p class="font-bold text-stone-800"><?= formatRupiah($item['harga'] * $item['qty']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Subtotal mobile -->
                <div class="sm:hidden bg-white rounded-2xl border border-stone-100 p-4">
                    <?php foreach ($keranjang as $item): ?>
                    <div class="flex justify-between text-sm py-1">
                        <span class="text-stone-500 line-clamp-1 flex-1 mr-3"><?= htmlspecialchars($item['nama']) ?> ×<?= $item['qty'] ?></span>
                        <span class="font-medium text-stone-800 flex-shrink-0"><?= formatRupiah($item['harga'] * $item['qty']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex items-center justify-between">
                    <a href="index.php" class="text-sm text-stone-400 hover:text-stone-600 underline">← Lanjut Belanja</a>
                    <a href="keranjang.php?kosongkan=1" onclick="return confirm('Kosongkan semua keranjang?')"
                       class="text-sm text-red-400 hover:text-red-600 underline">Kosongkan Keranjang</a>
                </div>
            </div>

            <!-- Ringkasan & Checkout -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 sm:p-6 sticky top-24">
                    <h2 class="font-display font-bold text-stone-800 text-lg mb-4">Ringkasan</h2>
                    <div class="flex flex-col gap-2 mb-4 border-b border-stone-100 pb-4">
                        <?php foreach ($keranjang as $item): ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-stone-500 line-clamp-1 flex-1 mr-2"><?= htmlspecialchars($item['nama']) ?> <span class="text-stone-400">×<?= $item['qty'] ?></span></span>
                            <span class="text-stone-700 flex-shrink-0"><?= formatRupiah($item['harga'] * $item['qty']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex justify-between items-center mb-5">
                        <span class="font-bold text-stone-800">Total</span>
                        <span class="font-bold text-amber-800 text-lg"><?= formatRupiah($total) ?></span>
                    </div>
                    <a href="checkout.php" class="block w-full text-center bg-amber-700 hover:bg-amber-600 text-white py-3 rounded-xl font-semibold transition-colors">
                        Lanjut ke Checkout →
                    </a>
                </div>
            </div>

        </div>
        <?php endif; ?>
    </div>

    <footer class="mt-12 border-t border-stone-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-center">
            <p class="text-stone-400 text-xs">© 2024 Toko Antik — Website E-Commerce Barang Antik</p>
        </div>
    </footer>

</body>
</html>