<?php
require_once '../koneksi.php';

// Update status pesanan
if (isset($_POST['update_status'])) {
    $id     = (int)$_POST['pesanan_id'];
    $status = $_POST['status'];
    $allowed = ['pending', 'dikonfirmasi', 'dikirim', 'selesai'];
    if (in_array($status, $allowed)) {
        $pdo->prepare("UPDATE pesanan SET status = ? WHERE id = ?")->execute([$status, $id]);
    }
    header('Location: pesanan.php?pesan=update');
    exit;
}

$pesan        = $_GET['pesan'] ?? '';
$pesanan_list = $pdo->query("SELECT * FROM pesanan ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .font-display { font-family: 'Playfair Display', serif; }</style>
</head>
<body class="bg-stone-100 min-h-screen">

    <?php include 'sidebar.php'; ?>

    <div class="lg:ml-56">
        <header class="bg-white border-b border-stone-200 px-4 sm:px-6 py-4 flex items-center gap-3">
            <button onclick="toggleSidebar()" class="lg:hidden text-stone-500 p-1">☰</button>
            <h1 class="font-display text-lg sm:text-xl font-bold text-stone-800">Pesanan Masuk</h1>
        </header>

        <div class="p-4 sm:p-6">
            <?php if ($pesan === 'update'): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm">✓ Status pesanan diperbarui.</div>
            <?php endif; ?>

            <?php if (empty($pesanan_list)): ?>
                <div class="bg-white rounded-xl border border-stone-200 p-12 text-center">
                    <p class="text-4xl mb-2">📋</p>
                    <p class="text-stone-400 text-sm">Belum ada pesanan masuk.</p>
                </div>
            <?php else: ?>

            <!-- Desktop table -->
            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden hidden sm:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-stone-100 bg-stone-50">
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase">Kode</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase">Pembeli</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase">Total</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase">Tanggal</th>
                                <th class="text-left px-5 py-3 text-xs font-semibold text-stone-400 uppercase">Status</th>
                                <th class="text-center px-5 py-3 text-xs font-semibold text-stone-400 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-50">
                            <?php foreach ($pesanan_list as $o): ?>
                            <?php
                            $status_color = [
                                'pending'      => 'bg-yellow-100 text-yellow-700',
                                'dikonfirmasi' => 'bg-blue-100 text-blue-700',
                                'dikirim'      => 'bg-purple-100 text-purple-700',
                                'selesai'      => 'bg-green-100 text-green-700',
                            ][$o['status']] ?? 'bg-stone-100 text-stone-600';
                            ?>
                            <tr class="hover:bg-stone-50">
                                <td class="px-5 py-4 font-mono text-xs font-bold text-amber-700"><?= htmlspecialchars($o['kode_pesanan']) ?></td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-stone-800"><?= htmlspecialchars($o['nama_pembeli']) ?></p>
                                    <p class="text-xs text-stone-400"><?= htmlspecialchars($o['email']) ?></p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-stone-800"><?= formatRupiah($o['total_harga']) ?></td>
                                <td class="px-5 py-4 text-stone-400 text-xs"><?= date('d M Y H:i', strtotime($o['created_at'])) ?></td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= $status_color ?>">
                                        <?= ucfirst($o['status']) ?>
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <div class="flex gap-2 justify-center">
                                        <form method="POST" class="inline">
                                            <input type="hidden" name="pesanan_id" value="<?= $o['id'] ?>">
                                            <select name="status" onchange="this.form.submit()" class="border border-stone-200 rounded-lg text-xs px-2 py-1.5 text-stone-600 bg-white focus:outline-none focus:border-amber-400">
                                                <option value="pending"      <?= $o['status']==='pending'?'selected':'' ?>>Pending</option>
                                                <option value="dikonfirmasi" <?= $o['status']==='dikonfirmasi'?'selected':'' ?>>Dikonfirmasi</option>
                                                <option value="dikirim"      <?= $o['status']==='dikirim'?'selected':'' ?>>Dikirim</option>
                                                <option value="selesai"      <?= $o['status']==='selesai'?'selected':'' ?>>Selesai</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile cards -->
            <div class="sm:hidden flex flex-col gap-3">
                <?php foreach ($pesanan_list as $o): ?>
                <?php
                $status_color = [
                    'pending'      => 'bg-yellow-100 text-yellow-700',
                    'dikonfirmasi' => 'bg-blue-100 text-blue-700',
                    'dikirim'      => 'bg-purple-100 text-purple-700',
                    'selesai'      => 'bg-green-100 text-green-700',
                ][$o['status']] ?? 'bg-stone-100 text-stone-600';
                ?>
                <div class="bg-white rounded-xl border border-stone-200 p-4">
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <div>
                            <p class="font-mono text-xs font-bold text-amber-700"><?= htmlspecialchars($o['kode_pesanan']) ?></p>
                            <p class="font-semibold text-stone-800 text-sm mt-0.5"><?= htmlspecialchars($o['nama_pembeli']) ?></p>
                            <p class="text-xs text-stone-400"><?= htmlspecialchars($o['email']) ?></p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0 <?= $status_color ?>">
                            <?= ucfirst($o['status']) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-bold text-stone-800 text-sm"><?= formatRupiah($o['total_harga']) ?></p>
                            <p class="text-xs text-stone-400"><?= date('d M Y', strtotime($o['created_at'])) ?></p>
                        </div>
                        <div class="flex gap-2">
                            <a href="detail_pesanan.php?id=<?= $o['id'] ?>" class="bg-stone-50 text-stone-600 border border-stone-200 px-3 py-1.5 rounded-lg text-xs font-medium">Detail</a>
                            <form method="POST">
                                <input type="hidden" name="pesanan_id" value="<?= $o['id'] ?>">
                                <input type="hidden" name="update_status" value="1">
                                <select name="status" onchange="this.form.submit()" class="border border-stone-200 rounded-lg text-xs px-2 py-1.5 text-stone-600 bg-white focus:outline-none">
                                    <option value="pending"      <?= $o['status']==='pending'?'selected':'' ?>>Pending</option>
                                    <option value="dikonfirmasi" <?= $o['status']==='dikonfirmasi'?'selected':'' ?>>Konfirmasi</option>
                                    <option value="dikirim"      <?= $o['status']==='dikirim'?'selected':'' ?>>Dikirim</option>
                                    <option value="selesai"      <?= $o['status']==='selesai'?'selected':'' ?>>Selesai</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php endif; ?>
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