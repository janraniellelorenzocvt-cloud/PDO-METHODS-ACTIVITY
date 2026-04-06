<?php
require_once 'dbConfig.php';

// SQL Insert command
$sql = "INSERT INTO concert_attendances (concert_name, venue_id, attendees_count, ticket_price, concert_date, status) 
        VALUES (:name, :venue, :count, :price, :date, :status)";

// Prepare statement
$stmt = $pdo->prepare($sql);

// Execute with data
$executeQuery = $stmt->execute([
    ':name'   => 'Rock Revolution',
    ':venue'  => 1,
    ':count'  => 15000,
    ':price'  => 3000.00,
    ':date'   => '2026-09-12',
    ':status' => 'Scheduled'
]);

// Check success
if ($executeQuery) {
    echo "Insert successful!";
}
?>