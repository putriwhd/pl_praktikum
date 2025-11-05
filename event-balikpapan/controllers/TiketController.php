<?php
require_once "models/Tiket.php";

class TiketController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // 🔹 Tampilkan semua data tiket
    public function index() {
        $model = new Tiket($this->conn);
        $tiket = $model->getAll();
        include "views/tiket/index.php";
    }

    // 🔹 Form tambah tiket
    public function create() {
        // Kirim list event dan pengunjung ke view supaya user dapat memilih dari dropdown
        require_once "models/Event.php";
        require_once "models/Pengunjung.php";

        $eventModel = new Event($this->conn);
        $pengunjungModel = new Pengunjung($this->conn);

    $events = $eventModel->getAll();
    // view expects $pengunjung (singular variable name) so provide that
    $pengunjung = $pengunjungModel->getAll();

        include "views/tiket/create.php";
    }

    // 🔹 Simpan data baru
    public function store() {
        $model = new Tiket($this->conn);

        // Validasi minimal: cek event & pengunjung ada
        require_once "models/Event.php";
        require_once "models/Pengunjung.php";
        $eventModel = new Event($this->conn);
        $pengunjungModel = new Pengunjung($this->conn);

        $id_event = (int)($_POST['id_event'] ?? 0);
        $id_pengunjung = (int)($_POST['id_pengunjung'] ?? 0);

        if (!$eventModel->getById($id_event)) {
            echo "Event dengan ID tersebut tidak ditemukan.";
            return;
        }
        if (!$pengunjungModel->getById($id_pengunjung)) {
            echo "Pengunjung dengan ID tersebut tidak ditemukan.";
            return;
        }

        $ok = $model->create($_POST);
        if ($ok) {
            header("Location: ?page=tiket");
            exit;
        } else {
            $err = $model->getLastError();
            echo "Gagal menyimpan tiket." . (!empty($err) ? " Error: " . htmlspecialchars($err) : " Periksa input dan relasi event/pengunjung.");
        }
    }

    // 🔹 Form edit tiket
    public function edit($id) {
        $model = new Tiket($this->conn);
        $tiket = $model->getById($id);
        if (!$tiket) {
            header("Location: ?page=tiket");
            exit;
        }

        // Sediakan daftar event dan pengunjung jika view ingin menampilkan dropdown
        require_once "models/Event.php";
        require_once "models/Pengunjung.php";
    $eventModel = new Event($this->conn);
    $pengunjungModel = new Pengunjung($this->conn);
    $events = $eventModel->getAll();
    $pengunjung = $pengunjungModel->getAll();

        include "views/tiket/edit.php";
    }

    // 🔹 Update data tiket
    public function update($id) {
        $model = new Tiket($this->conn);

        // Validasi minimal: cek event & pengunjung ada
        require_once "models/Event.php";
        require_once "models/Pengunjung.php";
        $eventModel = new Event($this->conn);
        $pengunjungModel = new Pengunjung($this->conn);

        $id_event = (int)($_POST['id_event'] ?? 0);
        $id_pengunjung = (int)($_POST['id_pengunjung'] ?? 0);

        if (!$eventModel->getById($id_event)) {
            echo "Event dengan ID tersebut tidak ditemukan.";
            return;
        }
        if (!$pengunjungModel->getById($id_pengunjung)) {
            echo "Pengunjung dengan ID tersebut tidak ditemukan.";
            return;
        }

        $ok = $model->update($id, $_POST);
        if ($ok) {
            header("Location: ?page=tiket");
            exit;
        } else {
            $err = $model->getLastError();
            echo "Gagal memperbarui tiket." . (!empty($err) ? " Error: " . htmlspecialchars($err) : " Periksa input dan relasi event/pengunjung.");
        }
    }

    // 🔹 Hapus (soft delete)
    public function delete($id) {
        $model = new Tiket($this->conn);
        $model->delete($id);
        header("Location: ?page=tiket");
        exit;
    }
}
?>
