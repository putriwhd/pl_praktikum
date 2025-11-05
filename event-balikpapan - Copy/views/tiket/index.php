<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tiket - Event Balikpapan</title>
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

        /* Header */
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

        nav a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        /* Main */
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
            display: inline-block;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #2c4a6d;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        /* Table */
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
            color: var(--danger);
        }

        .action-links .delete:hover {
            text-decoration: underline;
        }

        /* Badge Status */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: bold;
            color: white;
        }
        .badge-success { background: var(--success); }
        .badge-primary { background: var(--primary); }
        .badge-danger { background: var(--danger); }
        .badge-secondary { background: var(--secondary); }

        /* No Data */
        .no-data {
            text-align: center;
            padding: 40px;
            color: var(--gray);
            font-style: italic;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            border-top: 1px solid var(--border);
        }

        /* Responsive */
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
    <!-- Header -->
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
            <h1 class="page-title">Daftar Tiket</h1>
            <a href="?page=tiket&action=create" class="btn btn-primary">+ Tambah Tiket</a>
        </div>

        <div class="table-container">
            <?php if (empty($tiket)): ?>
                <div class="no-data">
                    Belum ada tiket.<br>
                    <a href="?page=tiket&action=create" class="btn btn-primary">Buat Tiket Pertama</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Tiket</th>
                            <th>Event</th>
                            <th>Pengunjung</th>
                            <th>Tgl. Beli</th>
                            <th>Harga</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tiket as $i => $t): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($t['kode_tiket']) ?></td>
                                <td><?= htmlspecialchars($t['nama_event'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($t['nama_pengunjung'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($t['tanggal_pembelian']) ?></td>
                                <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($t['metode_pembayaran']) ?></td>
                                <td>
                                    <?php
                                    $status = $t['status_tiket'];
                                    if ($status === 'aktif') {
                                        echo '<span class="badge badge-success">Aktif</span>';
                                    } elseif ($status === 'digunakan') {
                                        echo '<span class="badge badge-primary">Digunakan</span>';
                                    } elseif ($status === 'batal') {
                                        echo '<span class="badge badge-danger">Dibatalkan</span>';
                                    } else {
                                        echo '<span class="badge badge-secondary">' . htmlspecialchars($status) . '</span>';
                                    }
                                    ?>
                                </td>
                                <td class="action-links">
                                    <a href="?page=tiket&action=edit&id=<?= $t['id_tiket'] ?>" class="edit">Edit</a> |
                                    <a href="?page=tiket&action=delete&id=<?= $t['id_tiket'] ?>" class="delete" onclick="return confirm('Hapus tiket ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</html>