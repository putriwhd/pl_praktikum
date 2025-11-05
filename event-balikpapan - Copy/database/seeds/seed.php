<?php
require_once "../../config/database.php";
require_once "../../factories/EventFactory.php";
require_once "../../factories/PengunjungFactory.php";
require_once "../../factories/TiketFactory.php";

echo "<h2>🌱 Seeding Database Event Balikpapan...</h2>";

// Seed Events (20 events)
echo "<p>Seeding Events...</p>";
$eventFactory = new EventFactory($conn);
$eventIds = $eventFactory->createMany(20);
echo "<p>✅ " . count($eventIds) . " events created</p>";

// Seed Pengunjung (50 pengunjung)
echo "<p>Seeding Pengunjung...</p>";
$pengunjungFactory = new PengunjungFactory($conn);
$pengunjungIds = $pengunjungFactory->createMany(50);
echo "<p>✅ " . count($pengunjungIds) . " pengunjung created</p>";

// Seed Tiket (100 tiket)
echo "<p>Seeding Tiket...</p>";
$tiketFactory = new TiketFactory($conn);
$tiketIds = $tiketFactory->createMany(100);
echo "<p>✅ " . count($tiketIds) . " tiket created</p>";

echo "<h3>🎉 Seeding Complete!</h3>";
echo "<p><a href='../../index.php?page=event'>Lihat Event</a></p>";
?>