<?php
// Hitung total item di keranjang session
$jumlah_keranjang = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $jumlah_keranjang += $item['qty'];
    }
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="bg-white border-b border-stone-200 sticky top-0 z-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-2 flex-shrink-0">
            <span class="text-xl">🏺</span>
            <span class="font-display text-base sm:text-lg font-bold text-stone-800">Toko Antik</span>
        </a>

        <!-- Kanan: keranjang + admin -->
        <div class="flex items-center gap-2 sm:gap-3">
            <!-- Keranjang -->
            <a href="keranjang.php" class="relative flex items-center gap-1.5 bg-amber-50 border border-amber-200 text-amber-800 px-3 py-2 rounded-lg hover:bg-amber-100 transition-colors">
                <span class="text-base">🛒</span>
                <span class="text-xs font-semibold hidden sm:inline">Keranjang</span>
                <?php if ($jumlah_keranjang > 0): ?>
                <span class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                    <?= $jumlah_keranjang > 9 ? '9+' : $jumlah_keranjang ?>
                </span>
                <?php endif; ?>
            </a>
            <!-- Admin -->
            <a href="admin/index.php" class="text-xs sm:text-sm bg-stone-800 text-white px-3 py-2 rounded-lg hover:bg-stone-700 transition-colors font-medium">
                Admin
            </a>
        </div>
    </div>
</nav>