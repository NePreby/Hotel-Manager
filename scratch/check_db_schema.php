<?php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use Core\DB;

$tables = ['rooms', 'room_types', 'bookings', 'booking_details'];
foreach ($tables as $table) {
    echo "=== TABLE: {$table} ===" . PHP_EOL;
    $cols = DB::fetchAll("SHOW COLUMNS FROM {$table}");
    foreach ($cols as $c) {
        echo "  - {$c['Field']} ({$c['Type']}) " . ($c['Null'] === 'YES' ? 'NULL' : 'NOT NULL') . " Default: " . var_export($c['Default'], true) . PHP_EOL;
    }
}
