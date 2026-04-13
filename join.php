<?php
include 'dbconfig.php';
$sql = "SELECT customers.first_name, menu_items.name AS product, order_details.quantity 
        FROM order_details
        JOIN orders ON order_details.order_id = orders.id
        JOIN customers ON orders.customer_id = customers.id
        JOIN menu_items ON order_details.menu_item_id = menu_items.id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($result); // Joining customers, orders, and items
echo "</pre>";
?>