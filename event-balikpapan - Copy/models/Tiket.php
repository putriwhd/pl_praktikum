<?php
class Tiket {
    private $conn;
    private $table = "tiket";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua tiket (yang belum dihapus)
    public function getAll() {
        $query = "
            SELECT 
                t.id_tiket,
                t.kode_tiket,
                e.nama_event AS event,
                p.nama AS nama,  -- ✅ ganti dari nama_pengunjung ke nama
                t.tanggal_pembelian,
                t.harga,
                t.metode_pembayaran,
                t.status_tiket
            FROM {$this->table} t
            LEFT JOIN event e ON t.id_event = e.id_event
            LEFT JOIN pengunjung p ON t.id_pengunjung = p.id_pengunjung
            WHERE t.deleted_at IS NULL
            ORDER BY t.id_tiket DESC
        ";
        return $this->conn->query($query);
    }

    // Ambil tiket yang sudah dihapus (Recycle Bin)
    public function getDeleted() {
        $query = "
            SELECT 
                t.id_tiket,
                t.kode_tiket,
                e.nama_event AS event,
                p.nama AS nama,  -- ✅ ganti juga di sini
                t.tanggal_pembelian,
                t.harga,
                t.metode_pembayaran,
                t.status_tiket,
                t.deleted_at
            FROM {$this->table} t
            LEFT JOIN event e ON t.id_event = e.id_event
            LEFT JOIN pengunjung p ON t.id_pengunjung = p.id_pengunjung
            WHERE t.deleted_at IS NOT NULL
            ORDER BY t.deleted_at DESC
        ";
        return $this->conn->query($query);
    }

    // Ambil tiket berdasarkan ID
    public function getById($id) {
        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            WHERE id_tiket = ? AND deleted_at IS NULL
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Tambah tiket baru
    public function create($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO {$this->table} 
            (kode_tiket, id_event, id_pengunjung, tanggal_pembelian, harga, metode_pembayaran, status_tiket)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "siisdss",
            $data['kode_tiket'],
            $data['id_event'],
            $data['id_pengunjung'],
            $data['tanggal_pembelian'],
            $data['harga'],
            $data['metode_pembayaran'],
            $data['status_tiket']
        );
        return $stmt->execute();
    }

    // Update tiket
    public function update($id, $data) {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} 
            SET id_event=?, id_pengunjung=?, tanggal_pembelian=?, harga=?, metode_pembayaran=?, status_tiket=?
            WHERE id_tiket=?
        ");
        $stmt->bind_param(
            "iisdssi",
            $data['id_event'],
            $data['id_pengunjung'],
            $data['tanggal_pembelian'],
            $data['harga'],
            $data['metode_pembayaran'],
            $data['status_tiket'],
            $id
        );
        return $stmt->execute();
    }

    // Soft delete
    public function softDelete($id) {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET deleted_at = NOW() WHERE id_tiket = ?
        ");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Restore tiket
    public function restore($id) {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET deleted_at = NULL WHERE id_tiket = ?
        ");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Hapus permanen
    public function forceDelete($id) {
        $stmt = $this->conn->prepare("
            DELETE FROM {$this->table} WHERE id_tiket = ?
        ");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Auto delete data > X hari
    public function autoDeleteOld($days = 30) {
        $stmt = $this->conn->prepare("
            DELETE FROM {$this->table} 
            WHERE deleted_at IS NOT NULL AND deleted_at < (NOW() - INTERVAL ? DAY)
        ");
        $stmt->bind_param("i", $days);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    // Restore banyak sekaligus
    public function restoreBulk($ids) {
        $idList = implode(',', array_map('intval', $ids));
        $query = "UPDATE {$this->table} SET deleted_at = NULL WHERE id_tiket IN ($idList)";
        $this->conn->query($query);
        return $this->conn->affected_rows;
    }

    // Hapus banyak sekaligus
    public function forceDeleteBulk($ids) {
        $idList = implode(',', array_map('intval', $ids));
        $query = "DELETE FROM {$this->table} WHERE id_tiket IN ($idList)";
        $this->conn->query($query);
        return $this->conn->affected_rows;
    }
}
?>
