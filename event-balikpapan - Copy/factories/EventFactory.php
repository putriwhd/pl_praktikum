<?php
class EventFactory {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // 1. create() - Buat event baru
    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO event (nama_event, lokasi, tanggal, waktu, harga_tiket, kategori_id, penyelenggara_id) 
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssdii",
            $data['nama_event'],
            $data['lokasi'],
            $data['tanggal'],
            $data['waktu'],
            $data['harga_tiket'],
            $data['kategori_id'],
            $data['penyelenggara_id']
        );
        $stmt->execute();
        return $this->conn->insert_id;
    }

    // 2. createMany() - Buat banyak event
    public function createMany($count) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->create($this->generateFakeData());
        }
        return $ids;
    }

    // 3. createByKategori() - Buat event berdasarkan kategori
    public function createByKategori($kategoriId, $count = 5) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $data = $this->generateFakeData();
            $data['kategori_id'] = $kategoriId;
            $ids[] = $this->create($data);
        }
        return $ids;
    }

    // 4. createWithDateRange() - Buat event dalam range tanggal (weekday only)
    public function createWithDateRange($penyelenggaraId, $startDate, $endDate) {
        $events = [];
        $current = strtotime($startDate);
        $end = strtotime($endDate);

        while ($current <= $end) {
            $dayOfWeek = date('N', $current); // 1=Senin, 7=Minggu
            
            // Hanya weekday (08:00-17:00), duration 30-60 menit
            if ($dayOfWeek < 6) {
                $data = $this->generateFakeData();
                $data['penyelenggara_id'] = $penyelenggaraId;
                $data['tanggal'] = date('Y-m-d', $current);
                $data['waktu'] = $this->randomTime('08:00', '17:00');
                $events[] = $this->create($data);
            }
            $current = strtotime('+1 day', $current);
        }
        return $events;
    }

    private function generateFakeData() {
        $eventNames = [
            'Festival Budaya Balikpapan',
            'Konser Musik Nusantara',
            'Pameran Seni Rupa',
            'Bazaar UMKM Kaltim',
            'Seminar Bisnis Digital',
            'Workshop Fotografi',
            'Lomba Lari Marathon',
            'Festival Kuliner Balikpapan',
            'Bpn GO',
            'Tech Conference 2025'
        ];

        $locations = [
            'Gedung Serba Guna Kelurahan Graha Indah',
            'Planet City',
            'Balikpapan Sport Center',
            'Ocean Ecopark',
            'Plaza Balikpapan',
            'Hotel Grand Jatra',
            'Stadion Persiba'
        ];

        // Get random kategori & penyelenggara
    $kategoriResult = $this->conn->query("SELECT id_kategori FROM kategori_event WHERE COALESCE(deleted,0)=0 ORDER BY RAND() LIMIT 1");
        $kategori = $kategoriResult->fetch_assoc();
        
    $penyelenggaraResult = $this->conn->query("SELECT id_penyelenggara FROM penyelenggara WHERE COALESCE(deleted,0)=0 ORDER BY RAND() LIMIT 1");
        $penyelenggara = $penyelenggaraResult->fetch_assoc();

        return [
            'nama_event' => $eventNames[array_rand($eventNames)],
            'lokasi' => $locations[array_rand($locations)],
            'tanggal' => date('Y-m-d', strtotime('+' . rand(1, 60) . ' days')),
            'waktu' => sprintf('%02d:%02d:00', rand(8, 20), rand(0, 59)),
            'harga_tiket' => rand(0, 200000),
            'kategori_id' => $kategori['id_kategori'] ?? 2,
            'penyelenggara_id' => $penyelenggara['id_penyelenggara'] ?? 1
        ];
    }

    private function randomTime($start, $end) {
        $startTime = strtotime($start);
        $endTime = strtotime($end);
        $randomTime = rand($startTime, $endTime);
        return date('H:i:s', $randomTime);
    }
}
?>