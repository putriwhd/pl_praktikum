<?php
require_once "BaseRepository.php";

class EventRepository extends BaseRepository {
    public function __construct($conn) {
        parent::__construct($conn, 'event');
    }

    public function getAll($search = null) {
        // Build base query and choose soft-delete column based on schema
        $sql = "SELECT e.*, p.nama_penyelenggara, k.nama_kategori 
                FROM event e 
                LEFT JOIN penyelenggara p ON e.penyelenggara_id = p.id_penyelenggara
                LEFT JOIN kategori_event k ON e.kategori_id = k.id_kategori";

        // Determine which deleted column exists (deleted_at timestamp or deleted flag)
        $whereParts = [];
        $res = $this->conn->query("SHOW COLUMNS FROM event LIKE 'deleted_at'");
        if ($res && $res->num_rows > 0) {
            $whereParts[] = "e.deleted_at IS NULL";
        } else {
            // fallback to boolean 'deleted' column if present
            $res2 = $this->conn->query("SHOW COLUMNS FROM event LIKE 'deleted'");
            if ($res2 && $res2->num_rows > 0) {
                $whereParts[] = "COALESCE(e.deleted,0)=0";
            }
        }

        if (!empty($whereParts)) {
            $sql .= " WHERE " . implode(' AND ', $whereParts);
        }
        
        if ($search) {
            $search = $this->conn->real_escape_string($search);
            $sql .= " AND (e.nama_event LIKE '%$search%' OR e.lokasi LIKE '%$search%' OR k.nama_kategori LIKE '%$search%')";
        }
        
        $sql .= " ORDER BY e.tanggal DESC";
        $result = $this->conn->query($sql);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM event WHERE id_event = $id";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }
}
?>