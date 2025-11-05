<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengunjung - Event Balikpapan</title>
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

        input {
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

    <!-- Form Edit Pengunjung -->
    <main class="container">
        <div class="form-container">
            <h1 class="form-title">Edit Pengunjung #<?= htmlspecialchars($pengunjung['id_pengunjung']) ?></h1>

            <form method="POST" action="?page=pengunjung&action=update&id=<?= $pengunjung['id_pengunjung'] ?>">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($pengunjung['nama']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= htmlspecialchars($pengunjung['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">No. HP</label>
                    <input type="text" name="no_hp" id="no_hp" value="<?= htmlspecialchars($pengunjung['no_hp']) ?>" placeholder="081234567890" required>
                </div>

                <div class="form-group">
                    <label for="id_event">Event</label>
                    <select name="id_event" id="id_event" required>
                        <option value="">-- Pilih Event --</option>
                        <?php foreach ($events as $e): ?>
                            <option value="<?= $e['id_event'] ?>" <?= $e['id_event'] == $pengunjung['id_event'] ? 'selected' : '' ?> >
                                <?= htmlspecialchars($e['nama_event']) ?> (ID: <?= $e['id_event'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="?page=pengunjung" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 CRUD MVC - Event Balikpapan</p>
    </footer>
</body>
</html>