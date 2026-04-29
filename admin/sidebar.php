<?php $current = basename($_SERVER['PHP_SELF']); ?>

<!-- Overlay mobile -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed top-0 left-0 h-full w-56 bg-stone-800 text-white z-40 flex flex-col
    transform -translate-x-full lg:translate-x-0 transition-transform duration-200">

    <div class="p-5 border-b border-stone-700">
        <div class="flex items-center gap-2">
            <span class="text-xl">🏺</span>
            <span class="font-display text-base font-bold">Toko Antik</span>
        </div>
        <p class="text-stone-400 text-xs mt-0.5">Admin Panel</p>
    </div>

    <nav class="flex-1 p-3 flex flex-col gap-1 overflow-y-auto">
        <a href="index.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                  <?= in_array($current, ['index.php']) ? 'bg-stone-700 text-white font-medium' : 'text-stone-400 hover:bg-stone-700 hover:text-white' ?>">
            📦 Produk
        </a>
        <a href="pesanan.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                  <?= $current === 'pesanan.php' ? 'bg-stone-700 text-white font-medium' : 'text-stone-400 hover:bg-stone-700 hover:text-white' ?>">
            📋 Pesanan
        </a>
        <div class="my-2 border-t border-stone-700"></div>
        <a href="../index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-stone-400 hover:bg-stone-700 hover:text-white transition-colors">
            🌐 Lihat Toko
        </a>
    </nav>
</aside>