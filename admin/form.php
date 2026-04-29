<?php
require_once '../koneksi.php';

$id    = (int)($_GET['id'] ?? 0);
$mode  = $id ? 'edit' : 'tambah';
$error = '';
$p     = ['nama' => '', 'deskripsi' => '', 'harga' => '', 'stok' => 1, 'kategori' => '', 'gambar' => null];

if ($mode === 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->execute([$id]);
    $fetched = $stmt->fetch();
    if (!$fetched) { header('Location: index.php'); exit; }
    $p = $fetched;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p['nama']      = trim($_POST['nama'] ?? '');
    $p['deskripsi'] = trim($_POST['deskripsi'] ?? '');
    $p['harga']     = (float)($_POST['harga'] ?? 0);
    $p['stok']      = (int)($_POST['stok'] ?? 0);
    $p['kategori']  = trim($_POST['kategori'] ?? '');

    if (!$p['nama'] || !$p['harga']) {
        $error = 'Nama dan harga wajib diisi.';
    } else {
        $gambar_simpan = $mode === 'edit' ? $p['gambar'] : null;

        // Proses upload gambar
        if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $ext_ok = ['jpg', 'jpeg', 'png', 'webp'];
            $ext    = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $ext_ok)) {
                $error = 'Format gambar harus JPG, PNG, atau WEBP.';
            } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran gambar maksimal 2MB.';
            } else {
                // Pastikan folder uploads ada
                $upload_dir = __DIR__ . '/../uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                // Hapus gambar lama kalau edit
                if ($mode === 'edit' && $p['gambar'] && file_exists($upload_dir . $p['gambar'])) {
                    unlink($upload_dir . $p['gambar']);
                }

                $nama_file = uniqid('img_') . '.' . $ext;
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $nama_file)) {
                    $gambar_simpan = $nama_file;
                } else {
                    $error = 'Gagal menyimpan gambar. Cek permission folder uploads/.';
                }
            }
        } elseif (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            // Ada error upload selain "tidak ada file"
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE   => 'File terlalu besar (melebihi batas server).',
                UPLOAD_ERR_FORM_SIZE  => 'File terlalu besar.',
                UPLOAD_ERR_PARTIAL    => 'Upload tidak lengkap, coba lagi.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder temp tidak ditemukan di server.',
                UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file.',
            ];
            $error = $upload_errors[$_FILES['gambar']['error']] ?? 'Upload gagal (error ' . $_FILES['gambar']['error'] . ').';
        }

        if (!$error) {
            if ($mode === 'tambah') {
                $stmt = $pdo->prepare("INSERT INTO produk (nama, deskripsi, harga, stok, kategori, gambar) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$p['nama'], $p['deskripsi'], $p['harga'], $p['stok'], $p['kategori'], $gambar_simpan]);
            } else {
                $stmt = $pdo->prepare("UPDATE produk SET nama=?, deskripsi=?, harga=?, stok=?, kategori=?, gambar=? WHERE id=?");
                $stmt->execute([$p['nama'], $p['deskripsi'], $p['harga'], $p['stok'], $p['kategori'], $gambar_simpan, $id]);
            }
            header('Location: index.php?pesan=' . $mode);
            exit;
        }
    }
}

$title = $mode === 'edit' ? 'Edit Produk' : 'Tambah Produk';
$upload_dir = __DIR__ . '/../uploads/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-stone-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar (desktop) -->
        <aside class="w-56 bg-stone-800 text-white flex-col fixed h-full hidden lg:flex">
            <div class="p-6 border-b border-stone-700">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">🏺</span>
                    <span class="font-display text-lg font-bold">Toko Antik</span>
                </div>
                <p class="text-stone-400 text-xs mt-1">Admin Panel</p>
            </div>
            <nav class="flex-1 p-4 flex flex-col gap-1">
                <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-stone-400 hover:bg-stone-700 hover:text-white text-sm transition-colors">
                    📦 Produk
                </a>
                <a href="../index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-stone-400 hover:bg-stone-700 hover:text-white text-sm transition-colors">
                    🌐 Lihat Toko
                </a>
            </nav>
        </aside>

        <!-- Main -->
        <div class="flex-1 lg:ml-56">

            <!-- Topbar -->
            <header class="bg-white border-b border-stone-200 px-4 sm:px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-xs text-stone-400 mb-0.5">Admin Panel</p>
                    <h1 class="font-display text-lg sm:text-xl font-bold text-stone-800"><?= $title ?></h1>
                </div>
                <a href="index.php" class="text-sm text-stone-500 hover:text-stone-800 transition-colors">← Kembali</a>
            </header>

            <div class="p-4 sm:p-6 max-w-2xl">

                <?php if ($error): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
                        ⚠️ <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- Cek folder uploads -->
                <?php if (!is_dir($upload_dir) || !is_writable($upload_dir)): ?>
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl mb-5 text-sm">
                        ⚠️ Folder <code>uploads/</code> tidak ditemukan atau tidak bisa ditulis.
                        Buat folder tersebut dan beri permission 755.
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data"
                      class="bg-white rounded-xl border border-stone-200 p-5 sm:p-6 flex flex-col gap-5">

                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Nama Produk <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($p['nama']) ?>"
                            placeholder="Contoh: Kursi Kayu Jati Antik"
                            class="w-full border border-stone-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" required />
                    </div>

                    <!-- Harga & Stok -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-stone-700 mb-1.5">
                                Harga (Rp) <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="harga" value="<?= htmlspecialchars($p['harga']) ?>"
                                placeholder="3500000" min="0"
                                class="w-full border border-stone-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" required />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-stone-700 mb-1.5">Stok</label>
                            <input type="number" name="stok" value="<?= htmlspecialchars($p['stok']) ?>"
                                min="0"
                                class="w-full border border-stone-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" />
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Kategori</label>
                        <input type="text" name="kategori" value="<?= htmlspecialchars($p['kategori']) ?>"
                            placeholder="Furnitur, Keramik, Jam, Lukisan..."
                            class="w-full border border-stone-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400" />
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="4"
                            placeholder="Deskripsi detail produk antik ini..."
                            class="w-full border border-stone-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none"><?= htmlspecialchars($p['deskripsi']) ?></textarea>
                    </div>

                    <!-- Upload Gambar -->
                    <div>
                        <label class="block text-sm font-semibold text-stone-700 mb-1.5">Gambar Produk</label>

                        <!-- Preview gambar saat ini (mode edit) -->
                        <?php if ($mode === 'edit' && $p['gambar'] && file_exists($upload_dir . $p['gambar'])): ?>
                            <div class="flex items-center gap-3 mb-3 p-3 bg-stone-50 rounded-lg border border-stone-200">
                                <img src="../uploads/<?= htmlspecialchars($p['gambar']) ?>"
                                     class="w-16 h-16 object-cover rounded-lg border border-stone-200 flex-shrink-0" />
                                <div>
                                    <p class="text-xs font-medium text-stone-600">Gambar saat ini</p>
                                    <p class="text-xs text-stone-400 mt-0.5">Upload gambar baru di bawah untuk menggantinya</p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Drop zone -->
                        <label for="file-input"
                               class="flex flex-col items-center justify-center gap-2 border-2 border-dashed border-stone-200 rounded-xl p-6 cursor-pointer hover:border-amber-400 hover:bg-amber-50 transition-colors"
                               id="drop-zone">
                            <span class="text-3xl" id="drop-icon">📷</span>
                            <div class="text-center">
                                <p class="text-sm font-medium text-stone-600">Klik untuk pilih gambar</p>
                                <p class="text-xs text-stone-400 mt-1">JPG, PNG, WEBP — Maks 2MB</p>
                            </div>
                            <!-- Preview gambar baru sebelum submit -->
                            <img id="img-preview" class="hidden max-h-40 rounded-lg mt-2 object-contain" />
                            <p id="file-name" class="hidden text-xs text-stone-500"></p>
                        </label>
                        <input type="file" name="gambar" id="file-input"
                               accept="image/jpeg,image/png,image/webp"
                               class="hidden"
                               onchange="previewGambar(this)" />
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <button type="submit"
                            class="<?= $mode === 'edit' ? 'bg-blue-600 hover:bg-blue-500' : 'bg-amber-700 hover:bg-amber-600' ?> text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors w-full sm:w-auto">
                            <?= $mode === 'edit' ? '💾 Simpan Perubahan' : '➕ Tambah Produk' ?>
                        </button>
                        <a href="index.php"
                           class="border border-stone-200 text-stone-600 px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-stone-50 transition-colors text-center w-full sm:w-auto">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
    function previewGambar(input) {
        const preview  = document.getElementById('img-preview');
        const fileName = document.getElementById('file-name');
        const icon     = document.getElementById('drop-icon');

        if (input.files && input.files[0]) {
            const file   = input.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                fileName.textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
                fileName.classList.remove('hidden');
                icon.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
    </script>

</body>
</html>
