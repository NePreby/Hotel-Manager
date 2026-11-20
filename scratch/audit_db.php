<?php
require_once __DIR__ . '/../Core/Config.php';
require_once __DIR__ . '/../Core/DB.php';
$pdo = Core\DB::getConnection();

echo "=== DATABASE TABLES & ROW COUNTS ===\n";
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $t) {
    $count = $pdo->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    echo str_pad($t, 25) . ": {$count} rows\n";
}

echo "\n=== HOTELS TABLE ===\n";
$hotels = $pdo->query("SELECT id, name, city, address, phone FROM hotels")->fetchAll(PDO::FETCH_ASSOC);
print_r($hotels);

echo "\n=== ROOM_TYPES TABLE ===\n";
$roomTypes = $pdo->query("SELECT id, hotel_id, name, base_price, bed_type, size_m2, status FROM room_types")->fetchAll(PDO::FETCH_ASSOC);
print_r($roomTypes);

echo "\n=== ROOMS COUNT BY TYPE ===\n";
$roomsCount = $pdo->query("SELECT room_type_id, COUNT(*) as cnt FROM rooms GROUP BY room_type_id")->fetchAll(PDO::FETCH_ASSOC);
print_r($roomsCount);
