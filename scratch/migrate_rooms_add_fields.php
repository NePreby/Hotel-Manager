<?php
require_once __DIR__ . '/../Core/Config.php';
require_once __DIR__ . '/../Core/DB.php';

$pdo = Core\DB::getConnection();
if (!$pdo) {
    die("Database connection failed.\n");
}

echo "=== MIGRATING ROOMS TABLE ===\n";

$columnsToAdd = [
    'max_guests'     => "INT(11) NOT NULL DEFAULT 2 AFTER floor",
    'price'          => "DECIMAL(12,2) NULL DEFAULT NULL AFTER max_guests",
    'image_url'      => "VARCHAR(500) NULL DEFAULT NULL AFTER price",
    'bed_type'       => "VARCHAR(100) NULL DEFAULT NULL AFTER image_url",
    'size_m2'        => "INT(11) NULL DEFAULT NULL AFTER bed_type",
    'view_direction' => "VARCHAR(100) NULL DEFAULT NULL AFTER size_m2"
];

$existingCols = [];
foreach ($pdo->query("DESCRIBE rooms")->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $existingCols[] = $row['Field'];
}

foreach ($columnsToAdd as $col => $definition) {
    if (!in_array($col, $existingCols)) {
        $sql = "ALTER TABLE rooms ADD COLUMN {$col} {$definition}";
        $pdo->exec($sql);
        echo "Added column {$col} to rooms table.\n";
    } else {
        echo "Column {$col} already exists.\n";
    }
}

// Populate default values for existing 20 rooms based on room_type_id
$sqlBackfill = "
UPDATE rooms r
INNER JOIN room_types rt ON r.room_type_id = rt.id
SET 
    r.max_guests = CASE 
        WHEN r.max_guests IS NULL OR r.max_guests = 2 THEN (rt.capacity_adults + rt.capacity_children)
        ELSE r.max_guests 
    END,
    r.price = CASE 
        WHEN r.price IS NULL THEN rt.base_price 
        ELSE r.price 
    END,
    r.bed_type = CASE 
        WHEN r.bed_type IS NULL THEN rt.bed_type 
        ELSE r.bed_type 
    END,
    r.size_m2 = CASE 
        WHEN r.size_m2 IS NULL THEN rt.size_m2 
        ELSE r.size_m2 
    END,
    r.view_direction = CASE 
        WHEN r.view_direction IS NULL THEN rt.view_direction 
        ELSE r.view_direction 
    END,
    r.image_url = CASE 
        WHEN r.image_url IS NULL OR r.image_url = '' THEN (
            SELECT COALESCE(
                (SELECT ri.image_url FROM room_images ri WHERE ri.room_type_id = rt.id AND ri.is_primary = 1 LIMIT 1),
                (SELECT ri.image_url FROM room_images ri WHERE ri.room_type_id = rt.id LIMIT 1),
                'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80'
            )
        )
        ELSE r.image_url
    END
";
$pdo->exec($sqlBackfill);
echo "Successfully backfilled room default values from room_types.\n";

// Verification
$rows = $pdo->query("SELECT id, room_number, room_type_id, floor, max_guests, price, bed_type, view_direction, SUBSTRING(image_url, 1, 40) as img FROM rooms LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
