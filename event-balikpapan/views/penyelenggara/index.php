<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penyelenggara - Event Balikpapan</title>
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

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f7fa; color: var(--dark); }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        header { background: linear-gradient(135deg, var(--primary), #2c4a6d); color: white; padding: 20px 0; box-shadow: var(--shadow); }
        .header-content { display:flex; justify-content:space-between; align-items:center; padding:0 20px; }
        .logo{ font-size:1.6rem; font-weight:700 }
        nav ul{ display:flex; list-style:none; gap:15px }
        nav a{ color:white; text-decoration:none }
        .page-header{ display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:15px; border-bottom:2px solid var(--primary); }
        .page-title{ font-size:1.8rem; color:var(--primary) }
        .btn{ padding:8px 16px; border-radius:5px; text-decoration:none; font-weight:500; cursor:pointer }
        .btn-primary{ background:var(--primary); color:white }
        .table-container{ background:white; border-radius:10px; box-shadow:var(--shadow); overflow:hidden; margin-top:20px }
        table{ width:100%; border-collapse:collapse; }
        th, td{ padding:12px 15px; text-align:left; border-bottom:1px solid var(--border) }
        th{ background:var(--light); text-transform:uppercase; font-weight:600 }
        .action-links a{ margin-right:8px }
        .no-data{ text-align:center; padding:40px; color:var(--gray); font-style:italic }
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
                    <li><a href="?page=recycle">Recycle</a></li>
                    <li><a href="?page=penyelenggara">Penyelenggara</a></li>
                    <li><a href="?page=pengunjung">Pengunjung</a></li>
                    <li><a href="?page=tiket">Tiket</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="page-header">
            <h1 class="page-title">Daftar Penyelenggara</h1>
            <a href="?page=penyelenggara&action=create" class="btn btn-primary">+ Tambah Penyelenggara</a>
        </div>

        <div class="table-container">
            <?php if (empty($penyelenggaras)): ?>
                <div class="no-data">
                    Belum ada penyelenggara yang terdaftar.<br>
                    <a href="?page=penyelenggara&action=create" class="btn btn-primary" style="margin-top:10px;">Tambah Penyelenggara Pertama</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Penyelenggara</th>
                            <th>Kontak</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($penyelenggaras as $index => $p): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($p['nama_penyelenggara']) ?></td>
                                <td><?= htmlspecialchars($p['kontak']) ?></td>
                                <td><?= htmlspecialchars($p['email']) ?></td>
                                <td class="action-links">
                                    <a href="?page=penyelenggara&action=edit&id=<?= $p['id_penyelenggara'] ?>" class="edit">Edit</a> |
                                    <a href="?page=penyelenggara&action=delete&id=<?= $p['id_penyelenggara'] ?>" class="delete" onclick="return confirm('Yakin ingin menghapus penyelenggara ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>