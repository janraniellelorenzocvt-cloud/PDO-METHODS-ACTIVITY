<?php
// Kunin ang connection
require_once 'dbConfig.php';

$stmt = $pdo->prepare("SELECT * FROM concert_attendances WHERE id = 1");

// Run query
$stmt->execute();

// 1 row only
$result = $stmt->fetch();

// Fix format
echo "<pre>";
// Prints record
print_r($result);
// Close format
echo "</pre>";
?>