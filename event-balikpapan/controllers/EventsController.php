<?php
require_once "models/Event.php";

class EventsController {
    private $conn;
    private $model;

    // Konstruktor menerima koneksi dari index.php
    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new Event($this->conn);
    }

    // ====================================================
    // INDEX — Menampilkan semua event
    // ====================================================
    public function index() {
        $q = trim($_GET['q'] ?? '');
        $events = $this->model->getAll($q === '' ? null : $q);
        include "views/events/index.php";
    }

    // ====================================================
    // CREATE — Halaman tambah event
    // ====================================================
    public function create() {
        include "views/events/create.php"; 
    }

    // ====================================================
    // STORE — Proses simpan data event baru
    // ====================================================
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 🔧 Ganti id_penyelenggara → penyelenggara_id, id_kategori → kategori_id
            $data = [
                'nama_event'       => $_POST['nama_event'],
                'lokasi'           => $_POST['lokasi'],
                'tanggal'          => $_POST['tanggal'],
                'waktu'            => $_POST['waktu'],
                'penyelenggara_id' => $_POST['penyelenggara_id'],
                'harga_tiket'      => $_POST['harga_tiket'],
                'kategori_id'      => $_POST['kategori_id']
            ];
            // Validasi: pastikan penyelenggara_id dan kategori_id ada di DB
            require_once "models/Penyelenggara.php";
            require_once "models/KategoriEvent.php";
            $penyelenggara_model = new Penyelenggara($this->conn);
            $kategori_model = new KategoriEvent($this->conn);

            $penyelenggaraExists = $penyelenggara_model->getById((int)$data['penyelenggara_id']);
            $kategoriExists = $kategori_model->getById((int)$data['kategori_id']);

            if (!$penyelenggaraExists) {
                echo "Penyelenggara dengan ID tersebut tidak ditemukan.";
                return;
            }
            if (!$kategoriExists) {
                echo "Kategori dengan ID tersebut tidak ditemukan.";
                return;
            }

            $ok = $this->model->create($data);
            if ($ok) {
                header("Location: ?page=event");
                exit;
            } else {
                echo "Gagal menyimpan event. Periksa input atau log database.";
            }
        } else {
            echo "Metode tidak valid!";
        }
    }

    // ====================================================
    // EDIT — Halaman ubah event
    // ====================================================
    public function edit($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }
        if (!$id) {
            header("Location: ?page=event");
            exit;
        }

        $event = $this->model->getById($id);
        if (!$event) {
            header("Location: ?page=event");
            exit;
        }

        // Ambil data untuk dropdown
    require_once "models/Penyelenggara.php";
    require_once "models/KategoriEvent.php";

    $penyelenggara_model = new Penyelenggara($this->conn);
    $kategori_model = new KategoriEvent($this->conn);
        
        $penyelenggaras = $penyelenggara_model->getAll();
        $kategoris = $kategori_model->getAll();

        // 🔧 Ganti render() jadi include
        include "views/events/edit.php";
    }

    // ====================================================
    // UPDATE — Proses update data event
    // ====================================================
    public function update($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }
        if (!$id) {
            header("Location: ?page=event");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama_event'       => $_POST['nama_event'],
                'lokasi'           => $_POST['lokasi'],
                'tanggal'          => $_POST['tanggal'],
                'waktu'            => $_POST['waktu'],
                'penyelenggara_id' => (int)$_POST['penyelenggara_id'],
                'harga_tiket'      => (int)$_POST['harga_tiket'],
                'kategori_id'      => (int)$_POST['kategori_id']
            ];
            // Validasi hubungan FK sebelum update
            require_once "models/Penyelenggara.php";
            require_once "models/KategoriEvent.php";
            $penyelenggara_model = new Penyelenggara($this->conn);
            $kategori_model = new KategoriEvent($this->conn);

            $penyelenggaraExists = $penyelenggara_model->getById((int)$data['penyelenggara_id']);
            $kategoriExists = $kategori_model->getById((int)$data['kategori_id']);

            if (!$penyelenggaraExists) {
                echo "Penyelenggara dengan ID tersebut tidak ditemukan.";
                return;
            }
            if (!$kategoriExists) {
                echo "Kategori dengan ID tersebut tidak ditemukan.";
                return;
            }

            $this->model->update($id, $data);
            header("Location: ?page=event");
            exit;
        } else {
            header("Location: ?page=event");
            exit;
        }
    }

    // ====================================================
    // DELETE — Hapus event
    // ====================================================
    public function delete() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("ID event tidak ditemukan!");
        }
        $this->model->delete($id);
        header("Location: ?page=event");
        exit;
    }
}
?>
