<?php
require_once "models/KategoriEvent.php";

class KategoriController {
    private $conn;
    private $model;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new KategoriEvent($this->conn);
    }

    // ====================================================
    // INDEX — Menampilkan daftar kategori
    // ====================================================
    public function index() {
        $kategori = $this->model->getAll();
        include "views/kategori/index.php";
    }

    // ====================================================
    // CREATE — Halaman tambah kategori
    // ====================================================
    public function create() {
        include "views/kategori/create.php";
    }

    // ====================================================
    // STORE — Simpan data kategori baru
    // ====================================================
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_kategori = trim($_POST['nama_kategori'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if (!empty($nama_kategori)) {
                $this->model->create([
                    'nama_kategori' => $nama_kategori,
                    'deskripsi' => $deskripsi
                ]);
                header("Location: ?page=kategori");
                exit;
            } else {
                echo "Nama kategori harus diisi!";
            }
        }
    }

    // ====================================================
    // EDIT — Tampilkan form edit
    // ====================================================
    public function edit($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }

        if (!$id) {
            header("Location: ?page=kategori");
            exit;
        }

        $kategori = $this->model->getById($id);
        if (!$kategori) {
            echo "Data tidak ditemukan!";
            exit;
        }

        include "views/kategori/edit.php";
    }

    // ====================================================
    // UPDATE — Simpan perubahan data
    // ====================================================
    public function update($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $nama_kategori = trim($_POST['nama_kategori'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if (!empty($nama_kategori)) {
                $this->model->update($id, ['nama_kategori' => $nama_kategori, 'deskripsi' => $deskripsi]);
                header("Location: ?page=kategori");
                exit;
            } else {
                echo "Nama kategori tidak boleh kosong!";
            }
        }
    }

    // ====================================================
    // DELETE — Hapus kategori
    // ====================================================
    public function delete($id = null) {
        if ($id === null) {
            $id = $_GET['id'] ?? null;
        }

        if ($id) {
            $this->model->delete($id);
        }

        header("Location: ?page=kategori");
        exit;
    }
}
?>
