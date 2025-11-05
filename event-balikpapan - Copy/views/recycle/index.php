<?php
// Amankan akses langsung ke file
if (!isset($deletedTikets)) {
    require_once "models/Tiket.php";
    require_once "app/security/Csrf.php";
$token = Csrf::generateToken();
    $tiketModel = new Tiket($conn);
    $deletedTikets = $tiketModel->getDeleted();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycle Bin — Tiket - Event Balikpapan</title>
    <style>
        :root {
            --primary: #4a6fa5;
            --secondary: #6c757d;
            --success: #28a745;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --white: #fff;
            --gray: #6c757d;
            --border: #dee2e6;
            --shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        * {margin:0;padding:0;box-sizing:border-box;}
        body {font-family:'Segoe UI',sans-serif;background-color:#f5f7fa;color:var(--dark);}
        .container {max-width:1200px;margin:0 auto;padding:20px;}
        header {background:linear-gradient(135deg,var(--primary),#2c4a6d);color:white;padding:20px 0;box-shadow:var(--shadow);}
        .header-content {display:flex;justify-content:space-between;align-items:center;padding:0 20px;}
        .logo {font-size:1.8rem;font-weight:bold;}
        nav ul {display:flex;list-style:none;gap:15px;}
        nav a {color:white;text-decoration:none;padding:8px 15px;border-radius:5px;}
        nav a:hover {background-color:rgba(255,255,255,0.2);}
        main {padding:30px 0;}
        .page-header {display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:10px;border-bottom:2px solid var(--primary);}
        .page-title {font-size:1.8rem;color:var(--primary);}
        .btn {padding:8px 16px;border-radius:5px;text-decoration:none;font-weight:500;transition:0.3s;}
        .btn-secondary {background:var(--secondary);color:white;}
        .btn-secondary:hover {background:#5a6268;}
        .btn-danger {background:var(--danger);color:white;}
        .btn-danger:hover {background:#c82333;}
        .table-container {background:white;border-radius:10px;box-shadow:var(--shadow);overflow:hidden;margin-top:20px;}
        table {width:100%;border-collapse:collapse;}
        th,td {padding:12px 15px;border-bottom:1px solid var(--border);}
        th {background-color:var(--light);}
        tr:hover {background-color:#f8f9fa;}
        .no-data {text-align:center;padding:40px;color:var(--gray);}
        footer {background:var(--dark);color:white;text-align:center;padding:20px;margin-top:40px;}
    </style>
</head>
<body>
<header>
    <div class="header-content container">
        <div class="logo">Event Balikpapan</div>
        <nav>
            <ul>
                <li><a href="?page=event">Event</a></li>
                <li><a href="?page=kategori">Kategori</a></li>
                <li><a href="?page=penyelenggara">Penyelenggara</a></li>
                <li><a href="?page=pengunjung">Pengunjung</a></li>
                <li><a href="?page=tiket">Tiket</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <div class="page-header">
        <h1 class="page-title">Recycle Bin — Tiket</h1>
        <a href="?page=tiket" class="btn btn-secondary">Kembali ke Tiket</a>
    </div>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert alert-info" style="margin:15px 0;padding:12px;background:#e3f2fd;border:1px solid #90caf9;border-radius:4px;white-space:pre-line;">
            <?= htmlspecialchars($_SESSION['flash_message']) ?>
            <?php unset($_SESSION['flash_message']); ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if (empty($deletedTikets)): ?>
            <div class="no-data">Tidak ada tiket yang dihapus.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tiket</th>
                    <th>Event</th>
                    <th>Pengunjung</th>
                    <th>Tanggal</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($deletedTikets as $i => $t): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($t['kode_tiket']) ?></td>
                        <td><?= htmlspecialchars($t['nama_event'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($t['nama_pengunjung'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($t['tanggal_pembelian']) ?></td>
                        <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                        <td>
                            <td>
    <a href="?page=recycle&action=restore&id=<?= $t['id_tiket'] ?>&token=<?= $token ?>">Restore</a> |
    <a href="?page=recycle&action=force&id=<?= $t['id_tiket'] ?>&token=<?= $token ?>" onclick="return confirm('Hapus permanen tiket ini?')">Hapus Permanen</a>
</td>
<form method="POST" action="index.php?page=recycle&action=autoDelete" style="margin-bottom:15px;">
    <button type="submit" style="background:#dc3545; color:white; border:none; padding:8px 16px; border-radius:5px; cursor:pointer;">
        🗑 Hapus Permanen Data > 30 Hari
    </button>
</form>
<form method="POST" action="index.php?page=recycle&action=bulkAction">
    <table border="1" width="100%" cellspacing="0" cellpadding="8">
        <thead>
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                <th>ID Tiket</th>
                <th>Kode Tiket</th>
                <th>Tanggal Hapus</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tiket_terhapus as $row): ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?= $row['id_tiket'] ?>"></td>
                    <td><?= $row['id_tiket'] ?></td>
                    <td><?= htmlspecialchars($row['kode_tiket']) ?></td>
                    <td><?= $row['deleted_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top:10px;">
        <select name="bulk_action" required>
            <option value="">-- Pilih Aksi --</option>
            <option value="restore">Pulihkan Data</option>
            <option value="delete">Hapus Permanen</option>
        </select>

        <button type="submit" style="background:#007bff; color:white; padding:6px 12px; border:none; border-radius:5px; cursor:pointer;">
            Jalankan Aksi
        </button>
    </div>
</form>

<script>
document.getElementById('select-all').addEventListener('change', function(e) {
    const checkboxes = document.querySelectorAll('input[name="ids[]"]');
    checkboxes.forEach(cb => cb.checked = e.target.checked);
});
</script>


                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>&copy; 2025 CRUD MVC - Event Balikpapan</p>
</footer>
</body>
</html>
