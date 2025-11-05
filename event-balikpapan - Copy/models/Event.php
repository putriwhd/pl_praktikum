<?php
require_once "config/database.php";

class Event {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Ambil semua data event + join kategori & penyelenggara
    // Jika $search diisi, lakukan filter LIKE pada beberapa kolom
    public function getAll($search = null) {
        $baseSql = "
            SELECT 
                e.id_event,
                e.nama_event,
                e.tanggal,
                e.waktu,
                e.lokasi,
                e.harga_tiket,
                k.nama_kategori AS nama_kategori,
                p.nama_penyelenggara AS nama_penyelenggara
            FROM event e
            LEFT JOIN kategori_event k ON e.kategori_id = k.id_kategori
            LEFT JOIN penyelenggara p ON e.penyelenggara_id = p.id_penyelenggara
        ";

        if ($search !== null && trim($search) !== '') {
            // gunakan prepared statement untuk keamanan
            $q = '%' . $this->conn->real_escape_string(trim($search)) . '%';
            $sql = $baseSql . " WHERE (e.nama_event LIKE ? OR e.lokasi LIKE ? OR k.nama_kategori LIKE ? OR p.nama_penyelenggara LIKE ?) ORDER BY e.id_event DESC";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                die("Prepare gagal: " . $this->conn->error);
            }
            $stmt->bind_param('ssss', $q, $q, $q, $q);
            $stmt->execute();
            $res = $stmt->get_result();
            return $res->fetch_all(MYSQLI_ASSOC);
        } else {
            $sql = $baseSql . " ORDER BY e.id_event DESC";
            $result = $this->conn->query($sql);
            if (!$result) {
                die("Query gagal: " . $this->conn->error);
            }
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    // Ambil satu event berdasarkan ID
    public function getById($id) {
        // jika id tidak valid (0) langsung kembalikan false
        $id = (int)$id;
        if ($id <= 0) return false;

        $sql = "
            SELECT 
                e.*,
                k.nama_kategori AS nama_kategori,
                p.nama_penyelenggara AS nama_penyelenggara
            FROM event e
            LEFT JOIN kategori_event k ON e.kategori_id = k.id_kategori
            LEFT JOIN penyelenggara p ON e.penyelenggara_id = p.id_penyelenggara
            WHERE e.id_event = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Tambah event baru
    public function create($data) {
        $sql = "
            INSERT INTO event 
                (nama_event, tanggal, waktu, lokasi, harga_tiket, penyelenggara_id, kategori_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssiii",
            $data['nama_event'],
            $data['tanggal'],
            $data['waktu'],
            $data['lokasi'],
            $data['harga_tiket'],
            $data['penyelenggara_id'],
            $data['kategori_id']
        );
        return $stmt->execute();
    }

    // Update event
    public function update($id, $data) {
        $sql = "
            UPDATE event 
            SET 
                nama_event = ?, 
                tanggal = ?, 
                waktu = ?, 
                lokasi = ?, 
                harga_tiket = ?, 
                penyelenggara_id = ?, 
                kategori_id = ?
            WHERE id_event = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssiiii",
            $data['nama_event'],
            $data['tanggal'],
            $data['waktu'],
            $data['lokasi'],
            $data['harga_tiket'],
            $data['penyelenggara_id'],
            $data['kategori_id'],
            $id
        );
        return $stmt->execute();
    }

    // Hapus event
    public function delete($id) {
        // Hapus tiket yang berelasi terlebih dahulu untuk menghindari foreign key constraint
        $this->conn->begin_transaction();
        try {
            $delTiketSql = "DELETE FROM tiket WHERE id_event = ?";
            $stmt1 = $this->conn->prepare($delTiketSql);
            $stmt1->bind_param("i", $id);
            $stmt1->execute();

            $delEventSql = "DELETE FROM event WHERE id_event = ?";
            $stmt2 = $this->conn->prepare($delEventSql);
            $stmt2->bind_param("i", $id);
            $stmt2->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
}
?>
