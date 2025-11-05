<?php
class PengunjungFactory {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO pengunjung (nama, email, no_hp, id_event) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("sssi", $data['nama'], $data['email'], $data['no_hp'], $data['id_event']);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    public function createMany($count) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->create($this->generateFakeData());
        }
        return $ids;
    }

    private function generateFakeData() {
        $firstNames = ['Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gita', 'Hadi', 'Putri', 'Baihaqi'];
        $lastNames = ['Pratama', 'Santoso', 'Wijaya', 'Kusuma', 'Putra', 'Sari', 'Wati'];
        $name = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
        
    // Get random event
    $eventResult = $this->conn->query("SELECT id_event FROM event WHERE COALESCE(deleted,0)=0 ORDER BY RAND() LIMIT 1");
        $event = $eventResult->fetch_assoc();
        
        return [
            'nama' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)) . rand(1, 999) . '@gmail.com',
            'no_hp' => '08' . rand(1000000000, 9999999999),
            'id_event' => $event['id_event'] ?? 19
        ];
    }
}
?>