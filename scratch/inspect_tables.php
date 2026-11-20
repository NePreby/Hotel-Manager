<?php
require_once __DIR__ . '/../Core/Config.php';
require_once __DIR__ . '/../Core/DB.php';
$pdo = Core\DB::getConnection();
echo "=== ROOMS TABLE ===\n";
foreach ($pdo->query("DESCRIBE rooms")->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "{$row['Field']} - {$row['Type']} - {$row['Null']} - {$row['Default']}\n";
}
echo "\n=== ROOM_TYPES TABLE ===\n";
foreach ($pdo->query("DESCRIBE room_types")->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "{$row['Field']} - {$row['Type']} - {$row['Null']} - {$row['Default']}\n";
}
echo "\n=== ROOM_IMAGES TABLE ===\n";
foreach ($pdo->query("DESCRIBE room_images")->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "{$row['Field']} - {$row['Type']} - {$row['Null']} - {$row['Default']}\n";
}
