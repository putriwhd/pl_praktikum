<?php
// 1️⃣ Inisialisasi koneksi database
require_once "config/database.php";
require_once "controllers/EventsController.php"; // ✅ sudah cukup, tidak perlu dipanggil ulang di bawah

$db = new Database();
$conn = $db->getConnection(); // pastikan Database.php punya fungsi getConnection()

// 2️⃣ Ambil parameter dari URL
// Contoh URL: index.php?page=event&action=create
$page   = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$id     = $_GET['id'] ?? null; // ✅ Ambil ID dari URL

// 3️⃣ Routing ke controller yang sesuai
switch ($page) {
    // -------------------------------
    // Modul EVENT
    // -------------------------------
    case 'event':
        $controller = new EventsController($conn);
        if (method_exists($controller, $action)) {
            // Cek apakah method butuh ID
            if (in_array($action, ['edit', 'update', 'delete']) && $id !== null) {
                $controller->$action((int)$id);
            } else {
                $controller->$action();
            }
        } else {
            echo "Halaman tidak ditemukan.";
        }
        break;

    // -------------------------------
    // Modul KATEGORI EVENT
    // -------------------------------
    case 'kategori':
        require_once "controllers/KategoriController.php";
        $controller = new KategoriController($conn);
        if (method_exists($controller, $action)) {
            if (in_array($action, ['edit', 'update', 'delete']) && $id !== null) {
                $controller->$action((int)$id);
            } else {
                $controller->$action();
            }
        } else {
            echo "Halaman tidak ditemukan.";
        }
        break;

    // -------------------------------
    // Modul PENYELENGGARA
    // -------------------------------
    case 'penyelenggara':
        require_once "controllers/PenyelenggaraController.php";
        $controller = new PenyelenggaraController($conn);
        if (method_exists($controller, $action)) {
            if (in_array($action, ['edit', 'update', 'delete']) && $id !== null) {
                $controller->$action((int)$id);
            } else {
                $controller->$action();
            }
        } else {
            echo "Halaman tidak ditemukan.";
        }
        break;

    // -------------------------------
    // Modul PENGUNJUNG
    // -------------------------------
    case 'pengunjung':
        require_once "controllers/PengunjungController.php";
        $controller = new PengunjungController($conn);
        if (method_exists($controller, $action)) {
            if (in_array($action, ['edit', 'update', 'delete']) && $id !== null) {
                $controller->$action((int)$id); // ✅ Kirim $id
            } else {
                $controller->$action();
            }
        } else {
            echo "Halaman tidak ditemukan.";
        }
        break;

    // -------------------------------
    // Modul TIKET
    // -------------------------------
    case 'tiket':
        require_once "controllers/TiketController.php";
        $controller = new TiketController($conn);
        if (method_exists($controller, $action)) {
            if (in_array($action, ['edit', 'update', 'delete']) && $id !== null) {
                $controller->$action((int)$id); // ✅ Kirim $id
            } else {
                $controller->$action();
            }
        } else {
            echo "Halaman tidak ditemukan.";
        }
        break;

    // -------------------------------
    // Recycle bin
    // -------------------------------
    case 'recycle':
        require_once "controllers/RecycleController.php";
        $controller = new RecycleController($conn);
        if (method_exists($controller, $action)) {
            // methods here may include restore_kategori, force_kategori, restore_penyelenggara, force_penyelenggara
            if ($id !== null) {
                $controller->$action((int)$id);
            } else {
                $controller->$action();
            }
        } else {
            echo "Halaman tidak ditemukan.";
        }
        break;

    // -------------------------------
    // Halaman statis
    // -------------------------------
    case 'about':
        include "views/pages/about.php";
        break;

    case 'contact':
        include "views/pages/contact.php";
        break;

    case 'home':
    default:
        include "views/pages/home.php";
        break;
}
?>
