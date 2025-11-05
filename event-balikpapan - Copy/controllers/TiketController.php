<?php
require_once "models/Tiket.php";

class TiketController {
    private $conn;
    private $model;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new Tiket($conn);
    }

    // =============================
    // Tampilkan semua tiket
    // =============================
    public function index() {
        $tiket = $this->model->getAll();
        include "views/tiket/index.php";
    }

    // =============================
    // Form tambah tiket
    // =============================
    public function create() {
        require_once "models/Event.php";
        require_once "models/Pengunjung.php";

        $eventModel = new Event($this->conn);
        $pengunjungModel = new Pengunjung($this->conn);

        $events = $eventModel->getAll();
        $pengunjung = $pengunjungModel->getAll();

        // buat token CSRF
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        include "views/tiket/create.php";
    }

    // =============================
    // Simpan tiket baru
    // =============================
    public function store() {
        if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token'])) {
            die("No CSRF token in session or POST data");
        }
        if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("Akses tidak sah! Token CSRF tidak valid");
        }

        $data = [
            'kode_tiket' => $_POST['kode_tiket'] ?? '',
            'id_event' => (int)($_POST['id_event'] ?? 0),
            'id_pengunjung' => (int)($_POST['id_pengunjung'] ?? 0),
            'tanggal_pembelian' => $_POST['tanggal_pembelian'] ?? date('Y-m-d'),
            'harga' => $_POST['harga'] ?? 0,
            'metode_pembayaran' => $_POST['metode_pembayaran'] ?? 'Cash',
            'status_tiket' => $_POST['status_tiket'] ?? 'Aktif'
        ];

        // Validasi event dan pengunjung
        $eventExists = $this->conn->prepare("SELECT 1 FROM event WHERE id_event = ?");
        $eventExists->bind_param("i", $data['id_event']);
        $eventExists->execute();
        if ($eventExists->get_result()->num_rows === 0) {
            die("Event tidak ditemukan.");
        }

        $pengunjungExists = $this->conn->prepare("SELECT 1 FROM pengunjung WHERE id_pengunjung = ?");
        $pengunjungExists->bind_param("i", $data['id_pengunjung']);
        $pengunjungExists->execute();
        if ($pengunjungExists->get_result()->num_rows === 0) {
            die("Pengunjung tidak ditemukan.");
        }

        // Simpan data tiket
        if ($this->model->create($data)) {
            header("Location: index.php?page=tiket");
            exit;
        } else {
            die("Gagal menyimpan tiket.");
        }
    }

    // =============================
    // Hapus tiket (soft delete)
    // =============================
    public function delete($id) {
        $this->model->softDelete($id);
        header("Location: index.php?page=tiket");
        exit;
    }
}
?>
