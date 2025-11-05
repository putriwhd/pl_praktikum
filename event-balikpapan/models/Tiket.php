<?php
class Tiket {
    private $conn;
    private $table = "tiket";
    private $lastError = '';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        // Tampilkan hanya tiket yang belum dihapus jika kolom deleted ada
        $join = "FROM $this->table t
                  JOIN event e ON t.id_event = e.id_event
                  JOIN pengunjung p ON t.id_pengunjung = p.id_pengunjung";
        if ($this->hasDeletedColumn()) {
            $query = "SELECT t.*, e.nama_event, p.nama AS nama_pengunjung " . $join . " WHERE COALESCE(t.deleted,0)=0";
        } else {
            $query = "SELECT t.*, e.nama_event, p.nama AS nama_pengunjung " . $join;
        }
        $result = $this->conn->query($query);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE id_tiket = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getLastError() {
        return $this->lastError;
    }

    public function create($data) {
        $this->lastError = '';
        $kode_tiket = "TIK" . date("YmdHis"); // 🔹 generate otomatis unik

        $query = "INSERT INTO tiket (kode_tiket, id_event, id_pengunjung, tanggal_pembelian, harga, metode_pembayaran, status_tiket)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            $this->lastError = $this->conn->error;
            return false;
        }

        $id_event = (int)$data['id_event'];
        $id_pengunjung = (int)$data['id_pengunjung'];
        $tanggal = $data['tanggal_pembelian'] ?? date('Y-m-d');
        $harga = (float)($data['harga'] ?? 0);
        $metode = $data['metode_pembayaran'] ?? 'transfer';
        $status = $data['status_tiket'] ?? 'aktif';

        $stmt->bind_param(
            "siisdss",
            $kode_tiket,
            $id_event,
            $id_pengunjung,
            $tanggal,
            $harga,
            $metode,
            $status
        );
        $ok = $stmt->execute();
        if (!$ok) {
            $this->lastError = $stmt->error;
        }
        return $ok;
    }

    public function update($id, $data) {
        $this->lastError = '';

        // Jangan ubah kode_tiket pada update — ambil fields yang boleh diubah
        $stmt = $this->conn->prepare("UPDATE $this->table SET 
            id_event = ?, id_pengunjung = ?, tanggal_pembelian = ?, harga = ?, metode_pembayaran = ?, status_tiket = ?
            WHERE id_tiket = ?");
        if (!$stmt) {
            $this->lastError = $this->conn->error;
            return false;
        }

        $id_event = (int)$data['id_event'];
        $id_pengunjung = (int)$data['id_pengunjung'];
        $tanggal = $data['tanggal_pembelian'] ?? date('Y-m-d');
        $harga = (float)($data['harga'] ?? 0);
        $metode = $data['metode_pembayaran'] ?? 'transfer';
        $status = $data['status_tiket'] ?? 'aktif';

        $stmt->bind_param('iisdssi', $id_event, $id_pengunjung, $tanggal, $harga, $metode, $status, $id);
        $ok = $stmt->execute();
        if (!$ok) {
            $this->lastError = $stmt->error;
        }
        return $ok;
    }

    public function delete($id) {
        $id = (int)$id;
        if ($this->hasDeletedColumn()) {
            $stmt = $this->conn->prepare("UPDATE $this->table SET deleted = 1 WHERE id_tiket = ?");
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        } else {
            $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id_tiket=?");
            $stmt->bind_param("i", $id);
            return $stmt->execute();
        }
    }

    public function getDeleted() {
        if (!$this->hasDeletedColumn()) return [];
        $query = "SELECT t.*, e.nama_event, p.nama AS nama_pengunjung
                  FROM $this->table t
                  JOIN event e ON t.id_event = e.id_event
                  JOIN pengunjung p ON t.id_pengunjung = p.id_pengunjung
                  WHERE COALESCE(t.deleted,0)=1";
        $result = $this->conn->query($query);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function restore($id) {
        if (!$this->hasDeletedColumn()) return false;
        $id = (int)$id;
        $stmt = $this->conn->prepare("UPDATE $this->table SET deleted = 0 WHERE id_tiket = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function forceDelete($id) {
        $id = (int)$id;
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id_tiket=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    private function hasDeletedColumn() {
        $res = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted'");
        return ($res && $res->num_rows > 0);
    }
}
?>
