<?php
require_once '../koneksi.php';

if (isset($_GET['hapus'])) {
    $id   = (int)$_GET['hapus'];
    $stmt = $pdo->prepare("SELECT gambar FROM produk WHERE id = ?");
    $stmt->execute([$id]);
    $prod = $stmt->fetch();
    if ($prod && $prod['gambar'] && file_exists('../uploads/' . $prod['gambar'])) {
        unlink('../uploads/' . $prod['gambar']);
    }
    $pdo->prepare("DELETE FROM produk WHERE id = ?")->execute([$id]);
    header('Location: index.php?pesan=hapus');
    exit;
}

$pesan       = $_GET['pesan'] ?? '';
$produk_list = $pdo->query("SELECT * FROM produk ORDER BY created_at DESC")->fetchAll();
$stats = [
    'total'   => $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn(),
    'stok0'   => $pdo->query("SELECT COUNT(*) FROM produk WHERE stok = 0")->fetchColumn(),
    'pesanan' => $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .font-display { font-family: 'Playfair Display', serif; }</style>
</head>
<body class="bg-stone-100 min-h-screen">

    <?php include 'sidebar.php'; ?>

    <div class="lg:ml-56">
        <header class="bg-white border-b border-stone-200 px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden text-stone-500 p-1">☰</button>
                <h1 class="font-display text-lg sm:text-xl font-bold text-stone-800">Produk</h1>
            </div>
            <a href="form.php" class="bg-amber-700 hover:bg-amber-600 text-white text-xs sm:text-sm px-3 sm:px-4 py-2 rounded-lg font-medium transition-colors">
                + Tambah
            </a>
        </header>

        <div class="p-4 sm:p-6">
            <?php if ($pesan === 'hapus'): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">✓ Produk berhasil dihapus.</div>
            <?php elseif ($pesan === 'tambah'): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm">✓ Produk berhasil ditambahkan.</div>
            <?php elseif ($pesan === 'edit'): ?>
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl mb-4 text-sm">✓ Produk berhasil diperbarui.</div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-3 sm:gap-4 mb-5">
                <div class="bg-white rounded-xl border border-stone-200 p-4 sm:p-5 text-center">
                    <p class="text-stone-400 text-xs font-medium mb-1">Total Produk</p>
                    <p class="text-2xl sm:text-3xl font-bold text-stone-800"><?= $stats['total'] ?></p>
                </div>
                <div class="bg-white rounded-xl border border-stone-200 p-4 sm:p-5 text-center">
                    <p class="text-stone-400 text-xs font-medium mb-1">Stok Habis</p>
                    <p class="text-2xl sm:text-3xl font-bold text-red-500"><?= $stats['stok0'] ?></p>
                </div>
                <div class="bg-white rounded-xl border border-stone-200 p-4 sm:p-5 text-center">
                    <a href="pesanan.php" class="block">
                        <p class="text-stone-400 text-xs font-medium mb-1">Pesanan</p>
                        <p class="text-2xl sm:text-3xl font-bold text-amber-600"><?= $stats['pesanan'] ?></p>
                    </a>
                </div>
            </div>

            <!-- Tabel desktop -->
            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
                <div class="px-4 sm:px-5 py-4 border-b border-stone-100 flex items-center justify-between">
                    <p class="font-semibold text-stone-700 text-sm">Daftar Produk</p>
                    <p class="text-xs text-stone-400"><?= count($produk_list) ?> produk</p>
                </div>

                <?php if (empty($produk_list)): ?>
                    <div class="text-center py-12 text-stone-400">
                        <p class="text-4xl mb-2">📦</p>
                        <p class="text-sm">Belum ada produk.</p>
                        <a href="form.php" class="mt-2 inline-block text-amber-700 text-sm underline">Tambah sekarang</a>
                    </div>
                <?php else: ?>

                <!-- Desktop table -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-stone-100 bg-stone-50">
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase tracking-wide">Produk</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase tracking-wide">Kategori</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase tracking-wide">Harga</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase tracking-wide">Stok</th>
                                <th class="text-center px-5 py-3 text-xs font-semibold text-stone-400 uppercase tracking-wide">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-50">
                            <?php foreach ($produk_list as $p): ?>
                            <tr class="hover:bg-stone-50 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                                            <?php if ($p['gambar'] && file_exists('../uploads/' . $p['gambar'])): ?>
                                                <img src="../uploads/<?= htmlspecialchars($p['gambar']) ?>" class="w-full h-full object-cover" />
                                            <?php else: ?>
                                                <span class="text-xl">🏺</span>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <p class="font-medium text-stone-800"><?= htmlspecialchars($p['nama']) ?></p>
                                            <p class="text-xs text-stone-400 mt-0.5 max-w-xs truncate"><?= htmlspecialchars($p['deskripsi']) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="bg-stone-100 text-stone-600 text-xs px-2.5 py-1 rounded-full font-medium"><?= htmlspecialchars($p['kategori']) ?></span>
                                </td>
                                <td class="px-5 py-4 font-semibold text-amber-700"><?= formatRupiah($p['harga']) ?></td>
                                <td class="px-5 py-4">
                                    <span class="font-medium <?= $p['stok'] > 0 ? 'text-green-600' : 'text-red-500' ?>">
                                        <?= $p['stok'] > 0 ? $p['stok'] . ' unit' : 'Habis' ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex gap-2 justify-center">
                                        <a href="form.php?id=<?= $p['id'] ?>" class="bg-blue-50 text-blue-700 border border-blue-100 hover:bg-blue-100 px-3 py-1.5 rounded-lg text-xs font-medium">Edit</a>
                                        <a href="?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-medium">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile cards -->
                <div class="sm:hidden divide-y divide-stone-100">
                    <?php foreach ($produk_list as $p): ?>
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-14 h-14 rounded-xl bg-amber-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <?php if ($p['gambar'] && file_exists('../uploads/' . $p['gambar'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($p['gambar']) ?>" class="w-full h-full object-cover" />
                            <?php else: ?>
                                <span class="text-2xl">🏺</span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-stone-800 text-sm truncate"><?= htmlspecialchars($p['nama']) ?></p>
                            <p class="text-amber-700 font-medium text-sm"><?= formatRupiah($p['harga']) ?></p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs bg-stone-100 text-stone-500 px-2 py-0.5 rounded-full"><?= htmlspecialchars($p['kategori']) ?></span>
                                <span class="text-xs <?= $p['stok'] > 0 ? 'text-green-600' : 'text-red-500' ?>">
                                    Stok: <?= $p['stok'] ?>
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1.5 flex-shrink-0">
                            <a href="form.php?id=<?= $p['id'] ?>" class="bg-blue-50 text-blue-700 border border-blue-100 px-3 py-1.5 rounded-lg text-xs font-medium text-center">Edit</a>
                            <a href="?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus?')" class="bg-red-50 text-red-600 border border-red-100 px-3 py-1.5 rounded-lg text-xs font-medium text-center">Hapus</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.toggle('hidden');
    }
    </script>

</body>
</html>