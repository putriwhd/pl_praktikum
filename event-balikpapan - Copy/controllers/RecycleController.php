<?php
require_once "models/Tiket.php";
require_once "security/Csrf.php";

class RecycleController {
    private $conn;
    private $tiketModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->tiketModel = new Tiket($this->conn);
    }

    // ===============================
    // TAMPILKAN SEMUA DATA TERHAPUS
    // ===============================
    public function index() {
        // 🔁 Auto hapus data yang sudah >30 hari
        $deletedCounts = [];

        require_once "repositories/BaseRepository.php";
        $tables = ['event', 'kategori_event', 'penyelenggara', 'pengunjung', 'tiket'];

        foreach ($tables as $table) {
            $repo = new BaseRepository($this->conn, $table);
            $count = $repo->autoDeleteOld(30);
            if ($count > 0) {
                $deletedCounts[$table] = $count;
            }
        }

        // ✅ Flash message jika ada data yang terhapus otomatis
        if (!empty($deletedCounts)) {
            $message = "🗑️ Auto-delete berhasil menghapus:\n";
            foreach ($deletedCounts as $table => $count) {
                $message .= "- $count record dari $table\n";
            }
            $_SESSION['flash_message'] = nl2br($message);
        }

        // ✅ Ambil semua tiket yang dihapus
        $deletedTikets = $this->tiketModel->getTrashed();
        include "views/recycle/index.php";
    }

    // ===============================
    // AUTO DELETE DATA LAMA
    // ===============================
    public function autoDelete() {
        $deletedCount = $this->tiketModel->autoDeleteOld(30); // 30 hari
        echo "<div style='padding:10px; background:#d4edda; color:#155724; border-radius:5px;'>
                ✅ $deletedCount tiket dihapus permanen karena sudah lebih dari 30 hari.
              </div>";
        echo "<a href='index.php?page=recycle' style='display:inline-block; margin-top:10px;'>⬅ Kembali ke Recycle Bin</a>";
    }

    // ===============================
    // BULK RESTORE / DELETE
    // ===============================
    public function bulkAction() {
        if (!isset($_POST['ids']) || !is_array($_POST['ids'])) {
            die("Tidak ada data yang dipilih.");
        }

        $ids = array_map('intval', $_POST['ids']);
        $action = $_POST['bulk_action'] ?? '';

        if ($action === 'restore') {
            $count = $this->tiketModel->restoreBulk($ids);
            echo "<div style='padding:10px; background:#d4edda; color:#155724;'>
                    ✅ $count tiket berhasil dipulihkan.
                  </div>";
        } elseif ($action === 'delete') {
            $count = $this->tiketModel->forceDeleteBulk($ids);
            echo "<div style='padding:10px; background:#f8d7da; color:#721c24;'>
                    ❌ $count tiket dihapus permanen.
                  </div>";
        } else {
            echo "Aksi tidak valid.";
        }

        echo "<a href='index.php?page=recycle'>⬅ Kembali</a>";
    }

    // ===============================
    // RESTORE 1 DATA
    // ===============================
    public function restore() {
        $id = $_GET['id'] ?? null;
        $token = $_GET['token'] ?? '';

        if (!Csrf::validateToken($token)) {
            die("Akses tidak sah! Token CSRF tidak valid.");
        }

        if (!$id) die("ID tiket tidak ditemukan!");
        $this->tiketModel->restore($id);
        header("Location: ?page=recycle");
        exit;
    }

    // ===============================
    // HAPUS PERMANEN 1 DATA
    // ===============================
    public function force() {
        $id = $_GET['id'] ?? null;
        $token = $_GET['token'] ?? '';

        if (!Csrf::validateToken($token)) {
            die("Akses tidak sah! Token CSRF tidak valid.");
        }

        if (!$id) die("ID tiket tidak ditemukan!");
        $this->tiketModel->forceDelete($id);
        header("Location: ?page=recycle");
        exit;
    }
}
?>
