<?php
require_once "validators/Validator.php";
require_once "helpers/Sanitizer.php";
require_once "helpers/DateHelper.php";
require_once "security/Csrf.php";
require_once "repositories/EventRepository.php";

class EventsController {
    private $conn;
    private $repository;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->repository = new EventRepository($conn);
    }

    public function index() {
        $search = $_GET['q'] ?? '';
        $events = $this->repository->getAll($search);
        
        $message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);
        
        include "views/layouts/header.php";
        include "views/events/index.php";
        include "views/layouts/footer.php";
    }

    public function create() {
        // Fetch active penyelenggara and kategori using whichever soft-delete column exists
        $penyelenggaras = [];
        $kategoris = [];

        $res = $this->conn->query("SHOW COLUMNS FROM penyelenggara LIKE 'deleted_at'");
        if ($res && $res->num_rows > 0) {
            $penyelenggaras = $this->conn->query("SELECT * FROM penyelenggara WHERE deleted_at IS NULL")->fetch_all(MYSQLI_ASSOC);
        } else {
            $res2 = $this->conn->query("SHOW COLUMNS FROM penyelenggara LIKE 'deleted'");
            if ($res2 && $res2->num_rows > 0) {
                $penyelenggaras = $this->conn->query("SELECT * FROM penyelenggara WHERE COALESCE(deleted,0)=0")->fetch_all(MYSQLI_ASSOC);
            } else {
                $penyelenggaras = $this->conn->query("SELECT * FROM penyelenggara")->fetch_all(MYSQLI_ASSOC);
            }
        }

        $res = $this->conn->query("SHOW COLUMNS FROM kategori_event LIKE 'deleted_at'");
        if ($res && $res->num_rows > 0) {
            $kategoris = $this->conn->query("SELECT * FROM kategori_event WHERE deleted_at IS NULL")->fetch_all(MYSQLI_ASSOC);
        } else {
            $res2 = $this->conn->query("SHOW COLUMNS FROM kategori_event LIKE 'deleted'");
            if ($res2 && $res2->num_rows > 0) {
                $kategoris = $this->conn->query("SELECT * FROM kategori_event WHERE COALESCE(deleted,0)=0")->fetch_all(MYSQLI_ASSOC);
            } else {
                $kategoris = $this->conn->query("SELECT * FROM kategori_event")->fetch_all(MYSQLI_ASSOC);
            }
        }
        
        include "views/layouts/header.php";
        include "views/events/create.php";
        include "views/layouts/footer.php";
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') die("Invalid method");

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Csrf::validateToken($csrfToken)) {
            die("❌ CSRF token tidak valid! <a href='?page=event&action=create'>← Kembali</a>");
        }

        $data = [
            'nama_event' => Sanitizer::text($_POST['nama_event'] ?? ''),
            'lokasi' => Sanitizer::text($_POST['lokasi'] ?? ''),
            'tanggal' => $_POST['tanggal'] ?? '',
            'waktu' => $_POST['waktu'] ?? '',
            'harga_tiket' => (float)($_POST['harga_tiket'] ?? 0),
            'kategori_id' => (int)($_POST['kategori_id'] ?? 0),
            'penyelenggara_id' => (int)($_POST['penyelenggara_id'] ?? 0)
        ];

        // Validasi menggunakan Builder Pattern
        $validator = new Validator();
        $validator->setData($data)
                  ->required('nama_event')
                  ->required('lokasi')
                  ->required('tanggal')
                  ->dateFormat('tanggal')
                  ->numeric('harga_tiket')
                  ->between('harga_tiket', 0, 10000000);

        if ($validator->fails()) {
            echo "<h4>❌ Validasi gagal:</h4><ul>";
            foreach ($validator->errors() as $field => $errors) {
                foreach ($errors as $error) {
                    echo "<li>$error</li>";
                }
            }
            echo "</ul>";
            echo '<a href="?page=event&action=create">← Kembali</a>';
            return;
        }

        // Insert ke database
        $stmt = $this->conn->prepare(
            "INSERT INTO event (nama_event, lokasi, tanggal, waktu, harga_tiket, kategori_id, penyelenggara_id) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssdii",
            $data['nama_event'],
            $data['lokasi'],
            $data['tanggal'],
            $data['waktu'],
            $data['harga_tiket'],
            $data['kategori_id'],
            $data['penyelenggara_id']
        );

        if ($stmt->execute()) {
            // regenerate session CSRF token
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['flash_message'] = "✅ Event berhasil ditambahkan!";
            header("Location: ?page=event");
            exit;
        } else {
            die("❌ Gagal menyimpan event.");
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: ?page=event");
            exit;
        }

        $event = $this->repository->getById($id);
        if (!$event) {
            die("❌ Event tidak ditemukan! <a href='?page=event'>← Kembali</a>");
        }

        // Fetch active penyelenggara and kategori using whichever soft-delete column exists (same logic as create)
        $res = $this->conn->query("SHOW COLUMNS FROM penyelenggara LIKE 'deleted_at'");
        if ($res && $res->num_rows > 0) {
            $penyelenggaras = $this->conn->query("SELECT * FROM penyelenggara WHERE deleted_at IS NULL")->fetch_all(MYSQLI_ASSOC);
        } else {
            $res2 = $this->conn->query("SHOW COLUMNS FROM penyelenggara LIKE 'deleted'");
            if ($res2 && $res2->num_rows > 0) {
                $penyelenggaras = $this->conn->query("SELECT * FROM penyelenggara WHERE COALESCE(deleted,0)=0")->fetch_all(MYSQLI_ASSOC);
            } else {
                $penyelenggaras = $this->conn->query("SELECT * FROM penyelenggara")->fetch_all(MYSQLI_ASSOC);
            }
        }

        $res = $this->conn->query("SHOW COLUMNS FROM kategori_event LIKE 'deleted_at'");
        if ($res && $res->num_rows > 0) {
            $kategoris = $this->conn->query("SELECT * FROM kategori_event WHERE deleted_at IS NULL")->fetch_all(MYSQLI_ASSOC);
        } else {
            $res2 = $this->conn->query("SHOW COLUMNS FROM kategori_event LIKE 'deleted'");
            if ($res2 && $res2->num_rows > 0) {
                $kategoris = $this->conn->query("SELECT * FROM kategori_event WHERE COALESCE(deleted,0)=0")->fetch_all(MYSQLI_ASSOC);
            } else {
                $kategoris = $this->conn->query("SELECT * FROM kategori_event")->fetch_all(MYSQLI_ASSOC);
            }
        }

        include "views/layouts/header.php";
        include "views/events/edit.php";
        include "views/layouts/footer.php";
    }

    public function update() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: ?page=event");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') die("Invalid method");

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Csrf::validateToken($csrfToken)) {
            die("❌ CSRF token tidak valid! <a href='?page=event&action=edit&id=$id'>← Kembali</a>");
        }

        $data = [
            'nama_event' => Sanitizer::text($_POST['nama_event'] ?? ''),
            'lokasi' => Sanitizer::text($_POST['lokasi'] ?? ''),
            'tanggal' => $_POST['tanggal'] ?? '',
            'waktu' => $_POST['waktu'] ?? '',
            'harga_tiket' => (float)($_POST['harga_tiket'] ?? 0),
            'kategori_id' => (int)($_POST['kategori_id'] ?? 0),
            'penyelenggara_id' => (int)($_POST['penyelenggara_id'] ?? 0)
        ];

        // Validasi
        $validator = new Validator();
        $validator->setData($data)
                  ->required('nama_event')
                  ->required('lokasi')
                  ->numeric('harga_tiket');

        if ($validator->fails()) {
            echo "<h4>❌ Validasi gagal:</h4><ul>";
            foreach ($validator->errors() as $errors) {
                foreach ($errors as $error) echo "<li>$error</li>";
            }
            echo "</ul>";
            echo "<a href='?page=event&action=edit&id=$id'>← Kembali</a>";
            return;
        }

        // Update database
        $stmt = $this->conn->prepare(
            "UPDATE event SET nama_event=?, lokasi=?, tanggal=?, waktu=?, harga_tiket=?, kategori_id=?, penyelenggara_id=? 
             WHERE id_event=?"
        );
        // types: s s s s d i i i
        $stmt->bind_param("ssssdiii",
            $data['nama_event'],
            $data['lokasi'],
            $data['tanggal'],
            $data['waktu'],
            $data['harga_tiket'],
            $data['kategori_id'],
            $data['penyelenggara_id'],
            $id
        );

        if ($stmt->execute()) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['flash_message'] = "✅ Event berhasil diperbarui!";
            header("Location: ?page=event");
            exit;
        } else {
            die("❌ Gagal memperbarui event.");
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if (!$id) die("❌ ID tidak ditemukan!");
        
        $this->repository->softDelete($id);
        
        $_SESSION['flash_message'] = "🗑️ Event dipindahkan ke recycle bin.";
        header("Location: ?page=event");
        exit;
    }
}