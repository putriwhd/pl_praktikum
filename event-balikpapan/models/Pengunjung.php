<?php
class Pengunjung {
    private $conn;
    private $table = "pengunjung";

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll($search = null) {
        // Join event to include event name and allow searching by event name
        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            // Use prepared statement to search across pengunjung and event
            $sql = "SELECT p.*, e.nama_event AS nama_event FROM {$this->table} p LEFT JOIN event e ON p.id_event = e.id_event WHERE p.nama LIKE ? OR p.email LIKE ? OR p.no_hp LIKE ? OR e.nama_event LIKE ? ORDER BY p.id_pengunjung DESC";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) return [];
            $q = '%' . $term . '%';
            $stmt->bind_param('ssss', $q, $q, $q, $q);
            $stmt->execute();
            $res = $stmt->get_result();
            if (!$res) return [];
            return $res->fetch_all(MYSQLI_ASSOC);
        }

        $sql = "SELECT p.*, e.nama_event AS nama_event FROM {$this->table} p LEFT JOIN event e ON p.id_event = e.id_event ORDER BY p.id_pengunjung DESC";
        $result = $this->conn->query($sql);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM {$this->table} WHERE id_pengunjung=$id")->fetch_assoc();
    }

    public function create($data) {
        $nama = $this->conn->real_escape_string($data['nama']);
        $email = $this->conn->real_escape_string($data['email']);
        $no_hp = $this->conn->real_escape_string($data['no_hp']);
        $id_event = (int) $data['id_event'];

        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (nama, email, no_hp, id_event) VALUES (?, ?, ?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param('sssi', $nama, $email, $no_hp, $id_event);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $nama = $this->conn->real_escape_string($data['nama']);
        $email = $this->conn->real_escape_string($data['email']);
        $no_hp = $this->conn->real_escape_string($data['no_hp']);
        $id_event = (int) $data['id_event'];

        $stmt = $this->conn->prepare("UPDATE {$this->table} SET nama = ?, email = ?, no_hp = ?, id_event = ? WHERE id_pengunjung = ?");
        if (!$stmt) return false;
        $stmt->bind_param('sssii', $nama, $email, $no_hp, $id_event, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM {$this->table} WHERE id_pengunjung=$id");
    }
}
?>