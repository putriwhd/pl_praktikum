<?php
require_once "security/Csrf.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Event - Event Balikpapan</title>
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

        .btn-secondary {
            background: var(--secondary);
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }

        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            border-top: 1px solid var(--border);
        }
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
        <div class="form-container">
           <h1>Tambah Event</h1>

<form method="POST" action="index.php?page=event&action=store">
    <!-- ✅ Token CSRF -->
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">

    <label>Nama Event:</label><br>
    <input type="text" name="nama_event" required><br><br>

    <label>Lokasi:</label><br>
    <input type="text" name="lokasi" required><br><br>

    <label>Tanggal:</label><br>
    <input type="date" name="tanggal" required><br><br>

    <label>Waktu:</label><br>
    <input type="time" name="waktu" required><br><br>

    <label>Penyelenggara:</label><br>
    <select name="penyelenggara_id" required>
        <?php foreach ($penyelenggaras as $p): ?>
            <option value="<?= $p['id_penyelenggara']; ?>"><?= $p['nama_penyelenggara']; ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Kategori Event:</label><br>
    <select name="kategori_id" required>
        <?php foreach ($kategoris as $k): ?>
            <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Harga Tiket:</label><br>
    <input type="number" name="harga_tiket" required><br><br>

    <button type="submit">Simpan</button>
</form>
            <!-- DEBUG: show current session token and log formData on submit -->
            <div style="margin-top:12px;padding:8px;border:1px solid #eee;background:#fafafa">
                <strong>Debug token (server session):</strong>
                <div id="debug-token"><?php echo htmlspecialchars($_SESSION['csrf_token'] ?? 'NO SESSION TOKEN'); ?></div>
            </div>
            <script>
                (function(){
                    var form = document.querySelector('form[method="POST"][action*="event&action=store"]');
                    if (!form) return;

                    form.addEventListener('submit', function(e){
                        try {
                            var fd = new FormData(form);
                            var entries = [];
                            fd.forEach(function(v,k){ entries.push(k+"="+v); });
                            console.log('FormData before submit:', entries.join(', '));

                            // Ensure csrf_token exists; if missing, try to inject it from debug-token element
                            var token = fd.get('csrf_token');
                            if (token === null || token === '') {
                                var debugTokenEl = document.getElementById('debug-token');
                                var sessToken = debugTokenEl ? debugTokenEl.innerText : '';
                                if (sessToken) {
                                    console.warn('CSRF token missing in form — injecting token from page debug element.');
                                    var hidden = document.createElement('input');
                                    hidden.type = 'hidden';
                                    hidden.name = 'csrf_token';
                                    hidden.value = sessToken.trim();
                                    form.appendChild(hidden);
                                    // update fd for logging
                                    fd = new FormData(form);
                                    entries = [];
                                    fd.forEach(function(v,k){ entries.push(k+"="+v); });
                                    console.log('FormData after injecting token:', entries.join(', '));
                                    // allow submit to continue
                                } else {
                                    e.preventDefault();
                                    alert('CSRF token is missing from the form and could not be recovered. Please reload the page and ensure cookies are enabled (PHPSESSID).');
                                    console.error('CSRF token missing in FormData and no page token available.');
                                    return false;
                                }
                            }

                        } catch(err){ console.log('FormData debug error', err); }
                    });
                })();
            </script>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 CRUD MVC - Event Balikpapan</p>
    </footer>
</body>
</html>