<?php
class Validator {
    private $errors = [];
    private $data = [];

    public function setData($data) {
        $this->data = $data;
        return $this;
    }

    // 1. numeric() - Validasi angka (int/float)
    public function numeric($field) {
        if (isset($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field][] = "Field $field harus berupa angka.";
        }
        return $this;
    }

    // 2. between($min, $max) - Nilai antara min-max
    public function between($field, $min, $max) {
        if (isset($this->data[$field])) {
            $value = $this->data[$field];
            if (!is_numeric($value) || $value < $min || $value > $max) {
                $this->errors[$field][] = "Field $field harus antara $min dan $max.";
            }
        }
        return $this;
    }

    // 3. in($array) - Nilai dalam whitelist array
    public function in($field, array $whitelist) {
        if (isset($this->data[$field]) && !in_array($this->data[$field], $whitelist)) {
            $this->errors[$field][] = "Field $field tidak valid.";
        }
        return $this;
    }

    // 4. unique($table, $column, $exceptId) - Unique check
    public function unique($field, $table, $column, $exceptId = null) {
        global $conn;
        if (isset($this->data[$field])) {
            $value = $conn->real_escape_string($this->data[$field]);
            $primaryKey = $this->getPrimaryKey($table);
            $sql = "SELECT COUNT(*) as count FROM $table WHERE $column = '$value'";
            if ($exceptId) {
                $sql .= " AND $primaryKey != " . (int)$exceptId;
            }
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            if ($row['count'] > 0) {
                $this->errors[$field][] = "Field $field sudah digunakan.";
            }
        }
        return $this;
    }

    // 5. confirmed($field) - Field sama dengan {field}_confirmation
    public function confirmed($field) {
        $confirmField = $field . '_confirmation';
        if (isset($this->data[$field]) && isset($this->data[$confirmField])) {
            if ($this->data[$field] !== $this->data[$confirmField]) {
                $this->errors[$field][] = "Field $field tidak sama dengan konfirmasi.";
            }
        }
        return $this;
    }

    // 6. dateFormat($format) - Validasi format tanggal
    public function dateFormat($field, $format = 'Y-m-d') {
        if (isset($this->data[$field])) {
            $d = DateTime::createFromFormat($format, $this->data[$field]);
            if (!$d || $d->format($format) !== $this->data[$field]) {
                $this->errors[$field][] = "Format tanggal $field tidak valid.";
            }
        }
        return $this;
    }

    public function required($field) {
        if (!isset($this->data[$field]) || empty($this->data[$field])) {
            $this->errors[$field][] = "Field $field wajib diisi.";
        }
        return $this;
    }

    public function fails() {
        return !empty($this->errors);
    }

    public function errors() {
        return $this->errors;
    }

    public function reset() {
        $this->errors = [];
        $this->data = [];
        return $this;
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