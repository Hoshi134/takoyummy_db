<?php
$host = "localhost";
$dbname = "takoyummy_db";
$username = "root";
$password = ""; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully to TakoYummy Database";
    
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>