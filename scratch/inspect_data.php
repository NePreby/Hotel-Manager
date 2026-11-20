<?php
require_once __DIR__ . '/../Core/Config.php';
require_once __DIR__ . '/../Core/DB.php';
$pdo = Core\DB::getConnection();

echo "=== BOOKING DETAILS ===\n";
print_r($pdo->query("SELECT bd.*, b.booking_status FROM booking_details bd JOIN bookings b ON bd.booking_id = b.id")->fetchAll(PDO::FETCH_ASSOC));

echo "=== REVIEWS ===\n";
print_r($pdo->query("SELECT * FROM reviews")->fetchAll(PDO::FETCH_ASSOC));

echo "=== USERS ===\n";
print_r($pdo->query("SELECT id, full_name, email, role, status FROM users")->fetchAll(PDO::FETCH_ASSOC));
