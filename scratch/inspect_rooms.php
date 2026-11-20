<?php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use Core\DB;

$rooms = DB::fetchAll("SELECT r.*, rt.name as type_name FROM rooms r JOIN room_types rt ON r.room_type_id = rt.id");
echo "Total rooms: " . count($rooms) . PHP_EOL;
foreach ($rooms as $r) {
    echo "ID: {$r['id']} | Room: {$r['room_number']} | Type: {$r['type_name']} | Status: {$r['status']} | Price: {$r['price']}" . PHP_EOL;
}
