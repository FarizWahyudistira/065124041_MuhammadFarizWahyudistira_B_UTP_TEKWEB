<?php
session_start();
require_once 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header('Location: index.php'); exit; }

// Tambah ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    $produk_id = $p['id'];
    if ($p['stok'] > 0) {
        if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];
        if (isset($_SESSION['keranjang'][$produk_id])) {
            if ($_SESSION['keranjang'][$produk_id]['qty'] < $p['stok']) {
                $_SESSION['keranjang'][$produk_id]['qty']++;
            }
        } else {
            $_SESSION['keranjang'][$produk_id] = [
                'id'     => $p['id'],
                'nama'   => $p['nama'],
                'harga'  => $p['harga'],
                'gambar' => $p['gambar'],
                'qty'    => 1,
                'stok'   => $p['stok'],
            ];
        }
        $_SESSION['flash'] = ['type' => 'success', 'msg' => '✓ Produk ditambahkan ke keranjang.'];
    }
    header("Location: detail.php?id=$id");
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$qty_keranjang = $_SESSION['keranjang'][$p['id']]['qty'] ?? 0;

// Produk serupa
$stmt2 = $pdo->prepare("SELECT * FROM produk WHERE kategori = ? AND id != ? AND stok > 0 LIMIT 3");
$stmt2->execute([$p['kategori'], $p['id']]);
$related = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($p['nama']) ?> — Toko Antik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800">

    <?php include 'navbar.php'; ?>

    <?php if ($flash): ?>
    <div id="flash" class="fixed top-20 left-1/2 -translate-x-1/2 z-50 px-5 py-3 rounded-xl shadow-lg text-sm font-medium bg-green-600 text-white">
        <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <script>setTimeout(() => { const f = document.getElementById('flash'); f.style.opacity='0'; f.style.transition='opacity .4s'; setTimeout(()=>f.remove(),400); }, 2500);</script>
    <?php endif; ?>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-10">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs sm:text-sm text-stone-400 mb-6 flex-wrap">
            <a href="index.php" class="hover:text-stone-600">Beranda</a>
            <span>/</span>
            <a href="index.php?kategori=<?= urlencode($p['kategori']) ?>" class="hover:text-stone-600"><?= htmlspecialchars($p['kategori']) ?></a>
            <span>/</span>
            <span class="text-stone-600 line-clamp-1"><?= htmlspecialchars($p['nama']) ?></span>
        </div>

        <!-- Konten utama -->
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
            <div class="grid md:grid-cols-2">
                <!-- Gambar -->
                <div class="h-72 sm:h-96 md:h-auto min-h-64 bg-amber-50 flex items-center justify-center relative overflow-hidden">
                    <?php if ($p['gambar'] && file_exists('uploads/' . $p['gambar'])): ?>
                        <img src="uploads/<?= htmlspecialchars($p['gambar']) ?>"
                             alt="<?= htmlspecialchars($p['nama']) ?>"
                             class="w-full h-full object-cover" />
                    <?php else: ?>
                        <span class="text-8xl opacity-20">🏺</span>
                    <?php endif; ?>
                    <?php if ($p['stok'] <= 0): ?>
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                        <span class="bg-white text-stone-700 text-sm font-bold px-4 py-2 rounded-full">Stok Habis</span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Detail -->
                <div class="p-6 sm:p-8 flex flex-col justify-between">
                    <div>
                        <span class="inline-block bg-amber-100 text-amber-800 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                            <?= htmlspecialchars($p['kategori']) ?>
                        </span>
                        <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-800 mb-3 leading-tight">
                            <?= htmlspecialchars($p['nama']) ?>
                        </h1>
                        <p class="text-stone-500 text-sm leading-relaxed mb-6">
                            <?= nl2br(htmlspecialchars($p['deskripsi'])) ?>
                        </p>
                        <div class="bg-stone-50 rounded-xl p-4 mb-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-stone-400 mb-1">Harga</p>
                                    <p class="font-display text-2xl sm:text-3xl font-bold text-amber-800"><?= formatRupiah($p['harga']) ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-stone-400 mb-1">Stok Tersedia</p>
                                    <p class="font-bold text-lg <?= $p['stok'] > 0 ? 'text-green-600' : 'text-red-500' ?>">
                                        <?= $p['stok'] > 0 ? $p['stok'] . ' unit' : 'Habis' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <?php if ($p['stok'] > 0): ?>
                        <form method="POST">
                            <button type="submit" name="tambah_keranjang"
                                class="w-full bg-amber-700 hover:bg-amber-600 text-white py-3 rounded-xl font-semibold transition-colors flex items-center justify-center gap-2 text-sm sm:text-base">
                                🛒
                                <?php if ($qty_keranjang > 0): ?>
                                    Di Keranjang (<?= $qty_keranjang ?>) — Tambah Lagi
                                <?php else: ?>
                                    Tambah ke Keranjang
                                <?php endif; ?>
                            </button>
                        </form>
                        <?php if ($qty_keranjang > 0): ?>
                        <a href="keranjang.php" class="block text-center border border-amber-300 text-amber-700 py-3 rounded-xl font-semibold hover:bg-amber-50 transition-colors text-sm sm:text-base">
                            Lihat Keranjang →
                        </a>
                        <?php endif; ?>
                        <?php else: ?>
                        <div class="block text-center bg-stone-100 text-stone-400 py-3 rounded-xl font-semibold cursor-not-allowed">Stok Habis</div>
                        <?php endif; ?>

                        <a href="index.php" class="block text-center border border-stone-200 text-stone-500 py-2.5 rounded-xl font-medium hover:bg-stone-50 transition-colors text-sm">
                            ← Kembali ke Koleksi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produk serupa -->
        <?php if (!empty($related)): ?>
        <div class="mt-10">
            <h2 class="font-display text-xl sm:text-2xl font-semibold mb-5">Produk Serupa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?php foreach ($related as $r): ?>
                <a href="detail.php?id=<?= $r['id'] ?>" class="bg-white rounded-2xl border border-stone-100 shadow-sm hover:shadow-md transition-shadow overflow-hidden flex gap-3 sm:block p-3 sm:p-0">
                    <div class="w-20 h-20 sm:w-full sm:h-36 bg-amber-50 flex items-center justify-center overflow-hidden flex-shrink-0 rounded-xl sm:rounded-none">
                        <?php if ($r['gambar'] && file_exists('uploads/' . $r['gambar'])): ?>
                            <img src="uploads/<?= htmlspecialchars($r['gambar']) ?>" class="w-full h-full object-cover" />
                        <?php else: ?>
                            <span class="text-3xl sm:text-4xl opacity-30">🏺</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 sm:p-4">
                        <p class="font-semibold text-stone-800 text-sm leading-snug mb-1"><?= htmlspecialchars($r['nama']) ?></p>
                        <p class="text-amber-700 font-bold text-sm"><?= formatRupiah($r['harga']) ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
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