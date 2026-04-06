<?php
require_once 'dbConfig.php';

// SQL Delete command
$sql = "DELETE FROM concert_attendances WHERE id = :id";

// Prepare statement
$stmt = $pdo->prepare($sql);

// Execute with ID
$executeDelete = $stmt->execute([
    ':id' => 4
]);

// Check success
if ($executeDelete) {
    echo "Delete successful!";
}
?>