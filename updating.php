<?php
// Include connection
require_once 'dbConfig.php';

// SQL Update command
$sql = "UPDATE concert_attendances SET concert_name = :name, ticket_price = :price WHERE id = :id";

// Prepare statement
$stmt = $pdo->prepare($sql);

// Execute with data
$executeUpdate = $stmt->execute([
    ':name'  => 'Rock Revolution Remastered',
    ':price' => 3500.00,
    ':id'    => 1
]);

// Check success
if ($executeUpdate) {
    echo "Update successful!";
}
?>