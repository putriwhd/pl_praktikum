<?php
class BaseRepository {
    protected $conn;
    protected $table;
    protected $primaryKey;

    public function __construct($conn, $table) {
        $this->conn = $conn;
        $this->table = $table;
        $this->primaryKey = $this->getPrimaryKey($table);
    }

    // Soft Delete
    public function softDelete($id) {
        $id = (int)$id;
        // Prefer boolean `deleted` column if present, otherwise set deleted_at timestamp if available
        $res = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted'");
        if ($res && $res->num_rows > 0) {
            $sql = "UPDATE {$this->table} SET deleted = 1 WHERE {$this->primaryKey} = $id";
            return $this->conn->query($sql);
        }
        $deletedAt = date('Y-m-d H:i:s');
        $sql = "UPDATE {$this->table} SET deleted_at = '$deletedAt' WHERE {$this->primaryKey} = $id";
        return $this->conn->query($sql);
    }

    // Restore
    public function restore($id) {
        $id = (int)$id;
        $res = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted'");
        if ($res && $res->num_rows > 0) {
            $sql = "UPDATE {$this->table} SET deleted = 0 WHERE {$this->primaryKey} = $id";
            return $this->conn->query($sql);
        }
        $sql = "UPDATE {$this->table} SET deleted_at = NULL WHERE {$this->primaryKey} = $id";
        return $this->conn->query($sql);
    }

    // Force Delete (permanen)
    public function forceDelete($id) {
        $id = (int)$id;
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = $id";
        return $this->conn->query($sql);
    }

    // Get Deleted Records
    public function getDeleted() {
        $res = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted'");
        if ($res && $res->num_rows > 0) {
            $sql = "SELECT * FROM {$this->table} WHERE COALESCE(deleted,0)=1 ORDER BY {$this->primaryKey} DESC";
        } else {
            $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC";
        }
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Auto Delete Old (> 30 hari) - returns number of records deleted
    public function autoDeleteOld($days = 30) {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        // Only applicable if deleted_at timestamp exists
        $res = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted_at'");
        if (!($res && $res->num_rows > 0)) {
            // For tables with boolean deleted column, count and delete old ones
            $res2 = $this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'deleted'");
            if ($res2 && $res2->num_rows > 0) {
                // First count how many will be deleted
                $sql = "SELECT COUNT(*) as count FROM {$this->table} 
                       WHERE deleted = 1 AND updated_at < '$cutoffDate'";
                $result = $this->conn->query($sql);
                $count = $result ? $result->fetch_assoc()['count'] : 0;
                
                // Then delete them
                $sql = "DELETE FROM {$this->table} 
                       WHERE deleted = 1 AND updated_at < '$cutoffDate'";
                $this->conn->query($sql);
                return $count;
            }
            return 0;
        }
        
        // For tables with deleted_at timestamp
        $sql = "SELECT COUNT(*) as count FROM {$this->table} 
               WHERE deleted_at IS NOT NULL AND deleted_at < '$cutoffDate'";
        $result = $this->conn->query($sql);
        $count = $result ? $result->fetch_assoc()['count'] : 0;
        
        $sql = "DELETE FROM {$this->table} 
               WHERE deleted_at IS NOT NULL AND deleted_at < '$cutoffDate'";
        $this->conn->query($sql);
        
        return $count;
    }

    private function getPrimaryKey($table) {
        $keys = [
            'event' => 'id_event',
            'kategori_event' => 'id_kategori',
            'penyelenggara' => 'id_penyelenggara',
            'pengunjung' => 'id_pengunjung',
            'tiket' => 'id_tiket'
        ];
        return $keys[$table] ?? 'id';
    }
}
?>