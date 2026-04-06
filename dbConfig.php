<?php
// Database credentials
$host = "localhost";
$user = "root";
$password = ""; 
$dbname = "activity_db";

$dsn = "mysql:host=$host;dbname=$dbname";

try {
    // New PDO instance
    $pdo = new PDO($dsn, $user, $password);
    
    // Set associative fetch
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Report errors 
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set Manila timezone
    $pdo->exec("SET time_zone = '+08:00'");

} catch (PDOException $e) {
    // Stop Process
    die("Connection failed: " . $e->getMessage());
}
?>