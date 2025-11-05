<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tiket - Event Balikpapan</title>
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

        header {
            background: linear-gradient(135deg, var(--primary), #2c4a6d);
            color: white;
            padding: 20px 0;
            box-shadow: var(--shadow);
        }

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

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #2c4a6d;
        }

        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="form-title">Tambah Tiket</h2>

    <div class="form-container">
        <form method="POST" action="index.php?page=tiket&action=store">
            <!-- ✅ CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="form-group">
                <label>Kode Tiket:</label>
                <input type="text" name="kode_tiket" required>
            </div>

            <div class="form-group">
                <label>Pilih Event:</label>
                <select name="id_event" required>
                    <option value="">-- Pilih Event --</option>
                    <?php foreach ($events as $e): ?>
                        <option value="<?= $e['id_event'] ?>">
                            <?= htmlspecialchars($e['nama_event']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Pengunjung:</label>
                <select name="id_pengunjung" required>
                    <option value="">-- Pilih Pengunjung --</option>
                    <?php foreach ($pengunjung as $p): ?>
                        <option value="<?= $p['id_pengunjung'] ?>">
                            <?= htmlspecialchars($p['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Pembelian:</label>
                <input type="date" name="tanggal_pembelian" required>
            </div>

            <div class="form-group">
                <label>Harga:</label>
                <input type="number" name="harga" required>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran:</label>
                <select name="metode_pembayaran" required>
                    <option value="Cash">Cash</option>
                    <option value="Transfer">Transfer</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status Tiket:</label>
                <select name="status_tiket" required>
                    <option value="Aktif">Aktif</option>
                    <option value="Batal">Batal</option>
                </select>
            </div>

            <button type="submit" class="btn-primary">Simpan Tiket</button>
        </form>
    </div>
</div>

<footer>
    <p>&copy; 2025 CRUD MVC - Event Balikpapan</p>
</footer>
</body>
</html>
