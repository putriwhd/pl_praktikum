<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tiket - Event Balikpapan</title>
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
            max-width: 800px;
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

        /* Form */
        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 30px;
            margin-top: 30px;
        }

        .form-title {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 5px;
            font-size: 1rem;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            width: 100%;
            font-size: 1.1rem;
        }

        .btn-primary:hover {
            background: #2c4a6d;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }

        .btn-secondary:hover {
            background: #5a6268;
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

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }

            .container {
                padding: 15px;
            }

            .form-container {
                padding: 20px;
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
                    <li><a href="?page=penyelenggara">Penyelenggara</a></li>
                    <li><a href="?page=pengunjung">Pengunjung</a></li>
                    <li><a href="?page=tiket">Tiket</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Form Edit Tiket -->
    <main class="container">
        <div class="form-container">
            <h1 class="form-title">Edit Tiket #<?= htmlspecialchars($tiket['kode_tiket']) ?></h1>

            <form method="POST" action="?page=tiket&action=update&id=<?= $tiket['id_tiket'] ?>">
                <div class="form-group">
                    <label for="kode_tiket">Kode Tiket</label>
                    <input type="text" name="kode_tiket" id="kode_tiket" value="<?= htmlspecialchars($tiket['kode_tiket']) ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="id_event">Event</label>
                    <select name="id_event" id="id_event" required>
                        <option value="">-- Pilih Event --</option>
                        <?php foreach ($events as $e): ?>
                            <option value="<?= $e['id_event'] ?>" <?= $e['id_event'] == $tiket['id_event'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['nama_event']) ?> (ID: <?= $e['id_event'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_pengunjung">Pengunjung</label>
                    <select name="id_pengunjung" id="id_pengunjung" required>
                        <option value="">-- Pilih Pengunjung --</option>
                        <?php foreach ($pengunjung as $p): ?>
                            <option value="<?= $p['id_pengunjung'] ?>" <?= $p['id_pengunjung'] == $tiket['id_pengunjung'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nama']) ?> (ID: <?= $p['id_pengunjung'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_pembelian">Tanggal Pembelian</label>
                    <input type="date" name="tanggal_pembelian" id="tanggal_pembelian" value="<?= htmlspecialchars($tiket['tanggal_pembelian']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" value="<?= (float)$tiket['harga'] ?>" min="0" step="1000" required>
                </div>

                <div class="form-group">
                    <label for="metode_pembayaran">Metode Pembayaran</label>
                    <select name="metode_pembayaran" id="metode_pembayaran" required>
                        <option value="transfer" <?= $tiket['metode_pembayaran'] == 'transfer' ? 'selected' : '' ?>>Transfer Bank</option>
                        <option value="ewallet" <?= $tiket['metode_pembayaran'] == 'ewallet' ? 'selected' : '' ?>>E-Wallet</option>
                        <option value="cash" <?= $tiket['metode_pembayaran'] == 'cash' ? 'selected' : '' ?>>Tunai</option>
                        <option value="kartu" <?= $tiket['metode_pembayaran'] == 'kartu' ? 'selected' : '' ?>>Kartu Kredit/Debit</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status_tiket">Status Tiket</label>
                    <select name="status_tiket" id="status_tiket" required>
                        <option value="aktif" <?= $tiket['status_tiket'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="digunakan" <?= $tiket['status_tiket'] == 'digunakan' ? 'selected' : '' ?>>Digunakan</option>
                        <option value="batal" <?= $tiket['status_tiket'] == 'batal' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="?page=tiket" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 CRUD MVC - Event Balikpapan</p>
    </footer>
</body>
</html>