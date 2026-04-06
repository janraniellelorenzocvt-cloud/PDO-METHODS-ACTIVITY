<?php
// Include connection
require_once 'dbConfig.php';

// Prepare query
$stmt = $pdo->prepare("SELECT * FROM concert_attendances");

// Run query
$stmt->execute();

// Get all data
$results = $stmt->fetchAll();

// Display results in readable format
echo "<pre>";
print_r($results);
// Close format
echo "</pre>";
?>