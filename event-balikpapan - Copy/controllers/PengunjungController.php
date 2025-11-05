<?php
require_once "models/Pengunjung.php";
require_once "models/Event.php";

class PengunjungController {
    private $conn;
    private $model;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new Pengunjung($this->conn);
    }

    // ====================================================
    // INDEX — Menampilkan semua pengunjung
    // ====================================================
    public function index() {
        $q = trim($_GET['q'] ?? '');
        $pengunjung = $this->model->getAll($q === '' ? null : $q);
        include "views/pengunjung/index.php";
    }

    // ====================================================
    // CREATE — Halaman tambah pengunjung
    // ====================================================
    public function create() {
        // Sediakan daftar event untuk dropdown
        require_once "models/Event.php";
        $eventModel = new Event($this->conn);
        $events = $eventModel->getAll();
        include "views/pengunjung/create.php";
    }

    // ====================================================
    // STORE — Proses simpan data baru
    // ====================================================
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama'   => $_POST['nama'] ?? '',
                'no_hp'  => $_POST['no_hp'] ?? '',
                'email'  => $_POST['email'] ?? '',
                'id_event' => $_POST['id_event'] ?? 0
            ];

            // Validasi sederhana
            if (!empty($data['nama']) && !empty($data['no_hp']) && !empty($data['email'])) {
                // Pastikan event dengan id_event yang diberikan ada
                $eventModel = new Event($this->conn);
                $eventExists = $eventModel->getById((int)$data['id_event']);
                if (!$eventExists) {
                    echo "Event dengan ID tersebut tidak ditemukan. Pastikan ID Event valid.";
                    return;
                }

                $ok = $this->model->create($data);
                if ($ok) {
                    header("Location: ?page=pengunjung");
                    exit;
                } else {
                    echo "Gagal menyimpan pengunjung. Periksa input atau log database.";
                }
            } else {
                echo "Semua kolom harus diisi!";
            }
        }
    }

    // ====================================================
    // EDIT — Halaman edit pengunjung
    // ====================================================
    public function edit($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }

        if (!$id) {
            header("Location: ?page=pengunjung");
            exit;
        }

        $pengunjung = $this->model->getById($id);
        if (!$pengunjung) {
            echo "Data tidak ditemukan!";
            exit;
        }

        // Sediakan daftar event untuk dropdown
        require_once "models/Event.php";
        $eventModel = new Event($this->conn);
        $events = $eventModel->getAll();

        include "views/pengunjung/edit.php";
    }

    // ====================================================
    // UPDATE — Simpan perubahan data
    // ====================================================
    public function update($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $data = [
                'nama'   => $_POST['nama'] ?? '',
                'no_hp'  => $_POST['no_hp'] ?? '',
                'email'  => $_POST['email'] ?? '',
                'id_event' => $_POST['id_event'] ?? 0
            ];

            if (!empty($data['nama']) && !empty($data['no_hp']) && !empty($data['email'])) {
                // cek id_event valid
                $eventModel = new Event($this->conn);
                $eventExists = $eventModel->getById((int)$data['id_event']);
                if (!$eventExists) {
                    echo "Event dengan ID tersebut tidak ditemukan. Pastikan ID Event valid.";
                    return;
                }

                $this->model->update($id, $data);
                header("Location: ?page=pengunjung");
                exit;
            } else {
                echo "Semua kolom harus diisi!";
            }
        }
    }

    // ====================================================
    // DELETE — Hapus pengunjung
    // ====================================================
    public function delete($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }

        if ($id) {
            $this->model->delete($id);
        }

        header("Location: ?page=pengunjung");
        exit;
    }
}
?>
