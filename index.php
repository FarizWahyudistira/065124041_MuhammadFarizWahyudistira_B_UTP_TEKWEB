<?php
session_start();
require_once 'koneksi.php';

// Tambah ke keranjang via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    $produk_id = (int)$_POST['produk_id'];
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ? AND stok > 0");
    $stmt->execute([$produk_id]);
    $produk = $stmt->fetch();

    if ($produk) {
        if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

        if (isset($_SESSION['keranjang'][$produk_id])) {
            // Jangan melebihi stok
            if ($_SESSION['keranjang'][$produk_id]['qty'] < $produk['stok']) {
                $_SESSION['keranjang'][$produk_id]['qty']++;
            }
            $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Jumlah produk di keranjang diperbarui.'];
        } else {
            $_SESSION['keranjang'][$produk_id] = [
                'id'     => $produk['id'],
                'nama'   => $produk['nama'],
                'harga'  => $produk['harga'],
                'gambar' => $produk['gambar'],
                'qty'    => 1,
                'stok'   => $produk['stok'],
            ];
            $_SESSION['flash'] = ['type' => 'success', 'msg' => '✓ "' . $produk['nama'] . '" ditambahkan ke keranjang.'];
        }
    }
    // Redirect biar tidak resubmit saat refresh
    header('Location: index.php' . ($_GET ? '?' . http_build_query($_GET) : ''));
    exit;
}

$kategori_filter = $_GET['kategori'] ?? '';
$search          = $_GET['search'] ?? '';

$sql    = "SELECT * FROM produk WHERE 1=1";
$params = [];
if ($kategori_filter) { $sql .= " AND kategori = ?"; $params[] = $kategori_filter; }
if ($search)          { $sql .= " AND (nama LIKE ? OR deskripsi LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produk_list = $stmt->fetchAll();

$kategori_list = $pdo->query("SELECT DISTINCT kategori FROM produk WHERE kategori IS NOT NULL ORDER BY kategori")->fetchAll();
$total_produk  = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();

// Flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Barang Antik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        .card-img { transition: transform 0.3s ease; }
        .product-card:hover .card-img { transform: scale(1.05); }
        .pills-scroll { display:flex; gap:.5rem; overflow-x:auto; -webkit-overflow-scrolling:touch; scrollbar-width:none; padding-bottom:2px; }
        .pills-scroll::-webkit-scrollbar { display:none; }
        .pills-scroll a { flex-shrink:0; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800">

    <?php include 'navbar.php'; ?>

    <!-- Flash message -->
    <?php if ($flash): ?>
    <div id="flash" class="fixed top-20 left-1/2 -translate-x-1/2 z-50 px-5 py-3 rounded-xl shadow-lg text-sm font-medium
        <?= $flash['type'] === 'success' ? 'bg-green-600 text-white' : 'bg-blue-600 text-white' ?>">
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <script>setTimeout(() => { const f = document.getElementById('flash'); if(f) f.style.opacity = '0'; f.style.transition='opacity .4s'; setTimeout(()=>f.remove(),400); }, 2500);</script>
    <?php endif; ?>

    <!-- Hero -->
    <div class="bg-gradient-to-br from-amber-800 to-stone-800 text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-16">
            <p class="text-amber-300 text-xs font-semibold tracking-wider uppercase mb-2">Galeri Barang Antik</p>
            <h1 class="font-display text-3xl sm:text-5xl font-bold mb-3 leading-tight">Koleksi Barang Antik Pilihan</h1>
            <p class="text-stone-300 text-sm sm:text-base max-w-xl mb-6">Barang antik berkualitas dari berbagai era dan penjuru dunia.</p>
            <form method="GET" class="flex gap-2 max-w-lg">
                <?php if ($kategori_filter): ?>
                    <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_filter) ?>">
                <?php endif; ?>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Cari barang antik..."
                    class="flex-1 min-w-0 px-4 py-2.5 rounded-lg text-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" />
                <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors whitespace-nowrap">Cari</button>
            </form>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10">

        <!-- Filter pills -->
        <div class="mb-5">
            <div class="pills-scroll mb-2">
                <a href="index.php<?= $search ? '?search='.urlencode($search) : '' ?>"
                   class="px-4 py-2 rounded-full text-sm font-medium border transition-colors <?= !$kategori_filter ? 'bg-stone-800 text-white border-stone-800' : 'bg-white border-stone-200 text-stone-600' ?>">
                    Semua
                </a>
                <?php foreach ($kategori_list as $k): ?>
                <a href="?kategori=<?= urlencode($k['kategori']) ?><?= $search ? '&search='.urlencode($search) : '' ?>"
                   class="px-4 py-2 rounded-full text-sm font-medium border transition-colors <?= $kategori_filter === $k['kategori'] ? 'bg-stone-800 text-white border-stone-800' : 'bg-white border-stone-200 text-stone-600' ?>">
                    <?= htmlspecialchars($k['kategori']) ?>
                </a>
                <?php endforeach; ?>
            </div>
            <p class="text-xs text-stone-400">
                <?php if ($search || $kategori_filter): ?>
                    <?= count($produk_list) ?> hasil — <a href="index.php" class="text-amber-700 underline">Reset</a>
                <?php else: ?>
                    <?= $total_produk ?> produk tersedia
                <?php endif; ?>
            </p>
        </div>

        <!-- Grid produk -->
        <?php if (empty($produk_list)): ?>
            <div class="text-center py-16">
                <div class="text-5xl mb-3">🔍</div>
                <p class="text-stone-500 font-medium">Produk tidak ditemukan</p>
                <a href="index.php" class="mt-2 inline-block text-amber-700 text-sm underline">Lihat semua produk</a>
            </div>
        <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            <?php foreach ($produk_list as $p): ?>
            <?php $qty_keranjang = $_SESSION['keranjang'][$p['id']]['qty'] ?? 0; ?>
            <div class="product-card bg-white rounded-2xl border border-stone-100 shadow-sm hover:shadow-md transition-shadow overflow-hidden flex flex-col">
                <!-- Gambar -->
                <a href="detail.php?id=<?= $p['id'] ?>" class="block h-44 sm:h-52 bg-amber-50 overflow-hidden relative">
                    <?php if ($p['gambar'] && file_exists('uploads/' . $p['gambar'])): ?>
                        <img src="uploads/<?= htmlspecialchars($p['gambar']) ?>"
                             alt="<?= htmlspecialchars($p['nama']) ?>"
                             class="card-img w-full h-full object-cover" />
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="text-6xl opacity-30">🏺</span>
                        </div>
                    <?php endif; ?>
                    <span class="absolute top-3 left-3 bg-white/90 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">
                        <?= htmlspecialchars($p['kategori']) ?>
                    </span>
                    <?php if ($p['stok'] <= 0): ?>
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                        <span class="bg-white text-stone-700 text-xs font-bold px-3 py-1 rounded-full">Stok Habis</span>
                    </div>
                    <?php endif; ?>
                </a>

                <!-- Info -->
                <div class="p-4 sm:p-5 flex flex-col flex-1">
                    <a href="detail.php?id=<?= $p['id'] ?>" class="font-display font-semibold text-stone-800 text-base sm:text-lg mb-1 leading-snug hover:text-amber-800 transition-colors">
                        <?= htmlspecialchars($p['nama']) ?>
                    </a>
                    <p class="text-stone-400 text-xs sm:text-sm leading-relaxed mb-4 line-clamp-2 flex-1">
                        <?= htmlspecialchars($p['deskripsi']) ?>
                    </p>
                    <div>
                        <div class="flex items-end justify-between gap-2 mb-3">
                            <div>
                                <p class="font-bold text-amber-800 text-base sm:text-lg leading-tight"><?= formatRupiah($p['harga']) ?></p>
                                <p class="text-xs mt-0.5 <?= $p['stok'] > 0 ? 'text-stone-400' : 'text-red-400' ?>">
                                    <?= $p['stok'] > 0 ? "Stok: {$p['stok']}" : 'Stok habis' ?>
                                </p>
                            </div>
                            <a href="detail.php?id=<?= $p['id'] ?>" class="flex-shrink-0 text-stone-500 hover:text-amber-700 text-xs underline">Detail</a>
                        </div>

                        <!-- Tombol keranjang -->
                        <?php if ($p['stok'] > 0): ?>
                        <form method="POST">
                            <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
                            <button type="submit" name="tambah_keranjang"
                                class="w-full bg-amber-700 hover:bg-amber-600 text-white py-2.5 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                                🛒
                                <?php if ($qty_keranjang > 0): ?>
                                    Di Keranjang (<?= $qty_keranjang ?>)
                                <?php else: ?>
                                    Tambah ke Keranjang
                                <?php endif; ?>
                            </button>
                        </form>
                        <?php else: ?>
                        <div class="w-full bg-stone-100 text-stone-400 py-2.5 rounded-xl text-sm font-semibold text-center">Stok Habis</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <footer class="mt-12 border-t border-stone-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span>🏺</span>
                <span class="font-display font-semibold text-stone-700 text-sm">Toko Antik</span>
            </div>
            <p class="text-stone-400 text-xs">© 2026 Toko Antik — Website E-Commerce Barang Antik</p>
        </div>
    </footer>

</body>
</html>