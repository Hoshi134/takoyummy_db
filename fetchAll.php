<?php
include 'dbconfig.php';
$stmt = $pdo->prepare("SELECT * FROM categories");
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($result); // Demonstrating fetch_all() with pre tags
echo "</pre>";
?>