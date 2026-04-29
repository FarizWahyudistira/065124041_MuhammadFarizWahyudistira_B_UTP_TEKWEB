<?php
session_start();
require_once 'koneksi.php';

// Redirect jika keranjang kosong
$keranjang = $_SESSION['keranjang'] ?? [];
if (empty($keranjang)) {
    header('Location: keranjang.php');
    exit;
}

$error = '';
$total = 0;
foreach ($keranjang as $item) {
    $total += $item['harga'] * $item['qty'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat  = trim($_POST['alamat'] ?? '');

    if (!$nama || !$email || !$alamat) {
        $error = 'Nama, email, dan alamat wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        // Validasi stok sebelum proses
        foreach ($keranjang as $item) {
            $stmt = $pdo->prepare("SELECT stok FROM produk WHERE id = ?");
            $stmt->execute([$item['id']]);
            $prod = $stmt->fetch();
            if (!$prod || $prod['stok'] < $item['qty']) {
                $error = "Stok tidak cukup untuk produk: {$item['nama']}. Silakan perbarui keranjang.";
                break;
            }
        }

        if (!$error) {
            // Generate kode pesanan
            $kode = 'ANT-' . strtoupper(substr(md5(uniqid()), 0, 8));

            $pdo->beginTransaction();
            try {
                // Simpan pesanan
                $stmt = $pdo->prepare("INSERT INTO pesanan (kode_pesanan, nama_pembeli, email, telepon, alamat, total_harga) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$kode, $nama, $email, $telepon, $alamat, $total]);
                $pesanan_id = $pdo->lastInsertId();

                // Simpan detail dan kurangi stok
                foreach ($keranjang as $item) {
                    $stmt = $pdo->prepare("INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk, harga, qty) VALUES (?,?,?,?,?)");
                    $stmt->execute([$pesanan_id, $item['id'], $item['nama'], $item['harga'], $item['qty']]);

                    // Kurangi stok
                    $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?")->execute([$item['qty'], $item['id']]);
                }

                $pdo->commit();

                // Bersihkan keranjang
                unset($_SESSION['keranjang']);
                $_SESSION['pesanan_sukses'] = [
                    'kode'  => $kode,
                    'nama'  => $nama,
                    'total' => $total,
                ];
                header('Location: pesanan_sukses.php');
                exit;

            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — Toko Antik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .font-display { font-family: 'Playfair Display', serif; }</style>
</head>
<body class="bg-stone-50 text-stone-800">

    <?php include 'navbar.php'; ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
        <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-800 mb-6">Checkout</h1>

        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
            ⚠️ <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Form data -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 sm:p-6 flex flex-col gap-5">
                    <h2 class="font-display font-bold text-stone-800 text-lg">Data Pemesan</h2>

                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                            placeholder="Nama lengkap kamu"
                            class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-stone-700 mb-1.5">Email <span class="text-red-400">*</span></label>
                            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                placeholder="email@kamu.com"
                                class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" required />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-stone-700 mb-1.5">No. Telepon</label>
                            <input type="tel" name="telepon" value="<?= htmlspecialchars($_POST['telepon'] ?? '') ?>"
                                placeholder="08xxxxxxxxxx"
                                class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Alamat Pengiriman <span class="text-red-400">*</span></label>
                        <textarea name="alamat" rows="4" placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan, Kota, Kode Pos"
                            class="w-full border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none" required><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Ringkasan pesanan -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-5 sm:p-6 sticky top-24">
                    <h2 class="font-display font-bold text-stone-800 text-lg mb-4">Pesanan Kamu</h2>

                    <div class="flex flex-col gap-3 mb-4 border-b border-stone-100 pb-4">
                        <?php foreach ($keranjang as $item): ?>
                        <div class="flex gap-3 items-center">
                            <div class="w-12 h-12 rounded-lg bg-amber-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                                <?php if ($item['gambar'] && file_exists('uploads/' . $item['gambar'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($item['gambar']) ?>" class="w-full h-full object-cover" />
                                <?php else: ?>
                                    <span class="text-xl opacity-30">🏺</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-stone-700 line-clamp-1"><?= htmlspecialchars($item['nama']) ?></p>
                                <p class="text-xs text-stone-400">×<?= $item['qty'] ?> — <?= formatRupiah($item['harga'] * $item['qty']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex justify-between items-center mb-5">
                        <span class="font-bold text-stone-800">Total Pembayaran</span>
                        <span class="font-bold text-amber-800 text-lg"><?= formatRupiah($total) ?></span>
                    </div>

                    <button type="submit"
                        class="block w-full text-center bg-amber-700 hover:bg-amber-600 text-white py-3 rounded-xl font-semibold transition-colors mb-3">
                        ✓ Buat Pesanan
                    </button>
                    <a href="keranjang.php" class="block w-full text-center border border-stone-200 text-stone-500 py-2.5 rounded-xl text-sm hover:bg-stone-50 transition-colors">
                        ← Kembali ke Keranjang
                    </a>
                </div>
            </div>

        </div>
        </form>
    </div>

    <footer class="mt-12 border-t border-stone-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-center">
            <p class="text-stone-400 text-xs">© 2024 Toko Antik — Website E-Commerce Barang Antik</p>
        </div>
    </footer>

</body>
</html>