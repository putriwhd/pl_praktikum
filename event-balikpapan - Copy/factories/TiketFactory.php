<?php
class TiketFactory {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function create($data) {
        $kodeTiket = 'TIK' . date('YmdHis');
        $stmt = $this->conn->prepare(
            "INSERT INTO tiket (kode_tiket, id_event, id_pengunjung, tanggal_pembelian, harga, metode_pembayaran, status_tiket) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("siisdss",
            $kodeTiket,
            $data['id_event'],
            $data['id_pengunjung'],
            $data['tanggal_pembelian'],
            $data['harga'],
            $data['metode_pembayaran'],
            $data['status_tiket']
        );
        $stmt->execute();
        return $this->conn->insert_id;
    }

    public function createMany($count) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->create($this->generateFakeData());
            usleep(10000); // Delay 0.01 detik agar kode_tiket unik
        }
        return $ids;
    }

    private function generateFakeData() {
        // Get random event
    $eventResult = $this->conn->query("SELECT id_event, harga_tiket FROM event WHERE COALESCE(deleted,0)=0 ORDER BY RAND() LIMIT 1");
        $event = $eventResult->fetch_assoc();
        
    // Get random pengunjung
    $pengunjungResult = $this->conn->query("SELECT id_pengunjung FROM pengunjung WHERE COALESCE(deleted,0)=0 ORDER BY RAND() LIMIT 1");
        $pengunjung = $pengunjungResult->fetch_assoc();
        
        $metodes = ['ewallet', 'transfer_bank', 'cash', 'credit_card'];
        
        return [
            'id_event' => $event['id_event'] ?? 19,
            'id_pengunjung' => $pengunjung['id_pengunjung'] ?? 10,
            'tanggal_pembelian' => date('Y-m-d'),
            'harga' => $event['harga_tiket'] ?? 50000,
            'metode_pembayaran' => $metodes[array_rand($metodes)],
            'status_tiket' => 'aktif'
        ];
    }
}
?>