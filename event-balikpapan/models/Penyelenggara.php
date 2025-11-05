<?php
class Penyelenggara {
    private $conn;
    private $table = "penyelenggara";

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        // Jika kolom deleted ada, tampilkan hanya yang belum dihapus. Jika tidak, tampilkan semua.
        if ($this->hasDeletedColumn()) {
            $query = "SELECT * FROM {$this->table} WHERE COALESCE(deleted,0)=0";
        } else {
            $query = "SELECT * FROM {$this->table}";
        }
        $result = $this->conn->query($query);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id_penyelenggara = $id";
        return $this->conn->query($query)->fetch_assoc();
    }

    public function create($data) {
        $nama   = $this->conn->real_escape_string($data['nama_penyelenggara']);
        $kontak = $this->conn->real_escape_string($data['kontak']);
        $email  = $this->conn->real_escape_string($data['email']);
        $query  = "INSERT INTO {$this->table} (nama_penyelenggara, kontak, email)
                   VALUES ('$nama', '$kontak', '$email')";
        return $this->conn->query($query);
    }

    public function update($id, $data) {
        $nama   = $this->conn->real_escape_string($data['nama_penyelenggara']);
        $kontak = $this->conn->real_escape_string($data['kontak']);
        $email  = $this->conn->real_escape_string($data['email']);
        $query  = "UPDATE {$this->table}
                   SET nama_penyelenggara='$nama', kontak='$kontak', email='$email'
                   WHERE id_penyelenggara=$id";
        return $this->conn->query($query);
    }

    public function delete($id) {
        $id = (int)$id;
        // Jika kolom deleted ada, lakukan soft delete. Jika tidak, hapus permanen.
        if ($this->hasDeletedColumn()) {
            $query = "UPDATE {$this->table} SET deleted = 1 WHERE id_penyelenggara={$id}";
            return $this->conn->query($query);
        }
        $query = "DELETE FROM {$this->table} WHERE id_penyelenggara={$id}";
        return $this->conn->query($query);
    }

    // Ambil penyelenggara yang sudah dihapus
    public function getDeleted() {
        if (!$this->hasDeletedColumn()) return [];
        $query = "SELECT * FROM {$this->table} WHERE COALESCE(deleted,0)=1";
        $result = $this->conn->query($query);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function restore($id) {
        if (!$this->hasDeletedColumn()) return false;
        $id = (int)$id;
        $query = "UPDATE {$this->table} SET deleted = 0 WHERE id_penyelenggara={$id}";
        return $this->conn->query($query);
    }

    public function forceDelete($id) {
        $id = (int)$id;
        $query = "DELETE FROM {$this->table} WHERE id_penyelenggara={$id}";
        return $this->conn->query($query);
    }
    
    private function hasDeletedColumn() {
        $res = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted'");
        return ($res && $res->num_rows > 0);
    }
}
?>
