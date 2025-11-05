<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Buat token CSRF jika belum ada
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Event - Event Balikpapan</title>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, var(--primary), #2c4a6d);
            color: white;
            padding: 20px 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 1px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        nav a:hover,
        nav a:focus {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        main {
            padding: 30px 0;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--primary);
        }

        .page-title {
            font-size: 1.8rem;
            color: var(--primary);
        }

        .btn {
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #2c4a6d;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            background-color: var(--light);
            font-weight: 600;
            color: var(--dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .action-links a {
            margin-right: 8px;
            text-decoration: none;
            font-weight: 500;
        }

        .action-links .edit {
            color: #007bff;
        }

        .action-links .edit:hover {
            text-decoration: underline;
        }

        .action-links .delete {
            color: #dc3545;
        }

        .action-links .delete:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: var(--gray);
            font-style: italic;
        }

        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            border-top: 1px solid var(--border);
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }

            .page-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }
        }
    </style>
</head>
<body>
    <!-- Header Modern (TETAP ADA) -->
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

    <!-- Konten Utama -->
    <main class="container">
        <div class="page-header">
            <h1 class="page-title">Daftar Event</h1>
            <div style="display:flex;gap:12px;align-items:center;">
                <form method="get" action="" style="display:flex;gap:8px;align-items:center;">
                    <input type="hidden" name="page" value="event">
                    <input type="text" name="q" placeholder="Cari nama, lokasi, kategori, penyelenggara..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" style="padding:8px;border-radius:6px;border:1px solid var(--border);">
                    <button type="submit" class="btn btn-secondary">Cari</button>
                </form>
                <a href="?page=event&action=create" class="btn btn-primary">+ Tambah Event</a>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($events)): ?>
                <div class="no-data">
                    Belum ada event yang terdaftar.<br>
                    <a href="?page=event&action=create" class="btn btn-primary" style="margin-top: 10px;">Tambah Event Pertama</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Event</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Penyelenggara</th>
                            <th>Harga Tiket</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $index => $event): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($event['nama_event']) ?></td>
                                <td><?= htmlspecialchars($event['lokasi']) ?></td>
                                <td><?= htmlspecialchars($event['tanggal']) ?></td>
                                <td><?= htmlspecialchars($event['waktu']) ?></td>
                                <td><?= htmlspecialchars($event['nama_penyelenggara'] ?? 'Tidak diketahui') ?></td>
                                <td>Rp <?= number_format($event['harga_tiket'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($event['nama_kategori'] ?? 'Tidak diketahui') ?></td>
                                <td class="action-links">
                                    <a href="?page=event&action=edit&id=<?= $event['id_event'] ?>" class="edit">Edit</a> |
                                    <a href="?page=event&action=delete&id=<?= $event['id_event'] ?>" class="delete" onclick="return confirm('Yakin ingin menghapus event ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</html>