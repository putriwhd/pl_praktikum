<?php
require_once "models/Tiket.php";

class RecycleController {
    private $conn;
    private $tiketModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->tiketModel = new Tiket($this->conn);
    }

    // Tampilkan daftar tiket yang sudah dihapus
    public function index() {
        $deletedTikets = $this->tiketModel->getDeleted();
        include "views/recycle/index.php";
    }

    // Restore tiket dari recycle
    public function restore($id = null) {
        if ($id === null) $id = $_GET['id'] ?? null;
        if ($id) {
            $this->tiketModel->restore((int)$id);
        }
        header("Location: ?page=recycle");
        exit;
    }

    // Hapus permanen tiket
    public function force($id = null) {
        if ($id === null) $id = $_GET['id'] ?? null;
        if ($id) {
            $this->tiketModel->forceDelete((int)$id);
        }
        header("Location: ?page=recycle");
        exit;
    }
}

?>
