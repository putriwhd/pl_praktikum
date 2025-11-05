<?php
class KategoriEvent {
    private $conn;
    private $table = "kategori_event";

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        // Jika kolom deleted ada, tampilkan hanya yang belum dihapus.
        if ($this->hasDeletedColumn()) {
            $result = $this->conn->query("SELECT * FROM {$this->table} WHERE COALESCE(deleted,0)=0");
        } else {
            $result = $this->conn->query("SELECT * FROM {$this->table}");
        }
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    public function getById($id) {
        $id = (int)$id;
        $res = $this->conn->query("SELECT * FROM {$this->table} WHERE id_kategori=$id");
        if ($res) {
            return $res->fetch_assoc();
        }
        return false;
    }

    public function create($data) {
        $nama = $this->conn->real_escape_string($data['nama_kategori']);
        $deskripsi = isset($data['deskripsi']) ? $this->conn->real_escape_string($data['deskripsi']) : null;

        // store NULL when description is empty
        $deskripsi_sql = ($deskripsi === null || $deskripsi === '') ? "NULL" : "'{$deskripsi}'";

        return $this->conn->query("INSERT INTO {$this->table} (nama_kategori, deskripsi) VALUES ('{$nama}', {$deskripsi_sql})");
    }

    public function update($id, $data) {
        $id = (int)$id;
        $nama = $this->conn->real_escape_string($data['nama_kategori']);
        $deskripsi = isset($data['deskripsi']) ? $this->conn->real_escape_string($data['deskripsi']) : null;
        $deskripsi_sql = ($deskripsi === null || $deskripsi === '') ? "deskripsi = NULL" : "deskripsi = '{$deskripsi}'";

        return $this->conn->query("UPDATE {$this->table} SET nama_kategori='{$nama}', {$deskripsi_sql} WHERE id_kategori={$id}");
    }

    public function delete($id) {
        $id = (int)$id;
        // Jika kolom deleted tersedia, lakukan soft delete. Jika tidak, hapus permanen.
        if ($this->hasDeletedColumn()) {
            return $this->conn->query("UPDATE {$this->table} SET deleted = 1 WHERE id_kategori={$id}");
        }
        return $this->conn->query("DELETE FROM {$this->table} WHERE id_kategori={$id}");
    }

    // Ambil data yang sudah dihapus (recycle bin)
    public function getDeleted() {
        if (!$this->hasDeletedColumn()) return [];
        $result = $this->conn->query("SELECT * FROM {$this->table} WHERE COALESCE(deleted,0)=1");
        if ($result) return $result->fetch_all(MYSQLI_ASSOC);
        return [];
    }

    // Kembalikan (restore) dari recycle
    public function restore($id) {
        if (!$this->hasDeletedColumn()) return false;
        $id = (int)$id;
        return $this->conn->query("UPDATE {$this->table} SET deleted = 0 WHERE id_kategori={$id}");
    }

    // Hapus permanen dari database
    public function forceDelete($id) {
        $id = (int)$id;
        return $this->conn->query("DELETE FROM {$this->table} WHERE id_kategori={$id}");
    }

    // Periksa apakah tabel memiliki kolom 'deleted'
    private function hasDeletedColumn() {
        $res = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted'");
        return ($res && $res->num_rows > 0);
    }
}
?>
