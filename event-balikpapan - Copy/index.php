<?php
session_start();
require_once "config/database.php";
require_once "security/Csrf.php";

Csrf::generateToken();

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'event':
        require_once "controllers/EventsController.php";
        $controller = new EventsController($conn);
        break;
    
    case 'kategori':
        require_once "controllers/KategoriController.php";
        $controller = new KategoriController($conn);
        break;
    
    case 'penyelenggara':
        require_once "controllers/PenyelenggaraController.php";
        $controller = new PenyelenggaraController($conn);
        break;
    
    case 'pengunjung':
        require_once "controllers/PengunjungController.php";
        $controller = new PengunjungController($conn);
        break;
    
    case 'tiket':
        require_once "controllers/TiketController.php";
        $controller = new TiketController($conn);
        break;
    
    case 'recycle':
        require_once "controllers/RecycleController.php";
        $controller = new RecycleController($conn);
        break;
    
    default:
        require_once "views/layouts/header.php";
        echo '<div style="padding: 100px 20px; text-align: center;">
                <h1 style="color: #4A6FA5; font-size: 3em;">Event Balikpapan</h1>
                <p style="font-size: 1.2em; margin: 20px;">Platform Event Terbaik Kalimantan Timur</p>
                <a href="?page=event" style="display: inline-block; padding: 15px 30px; background: #4A6FA5; color: white; text-decoration: none; border-radius: 5px;">Lihat Event</a>
              </div>';
        require_once "views/layouts/footer.php";
        exit;
}

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    $controller->index();
}
?>