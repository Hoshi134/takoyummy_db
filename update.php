<?php
include 'dbconfig.php';

$id = 1;
$newName = "James Robles";

// Securely updating the customer name 
$sql = "UPDATE customers SET first_name = :name WHERE id = :id";
$stmt = $pdo->prepare($sql);

if($stmt->execute([':name' => $newName, ':id' => $id])) {
    echo "<h3>Update Successful!</h3>";
    echo "<p>Customer ID $id is now updated to: <strong>$newName</strong></p>";
}
?>