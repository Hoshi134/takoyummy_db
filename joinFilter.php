<?php
include 'dbconfig.php';

// Joining Customers, Orders, Details, and Menu Items with a WHERE condition
$sql = "SELECT customers.first_name, menu_items.name AS product, categories.category_name 
        FROM order_details
        JOIN orders ON order_details.order_id = orders.id
        JOIN customers ON orders.customer_id = customers.id
        JOIN menu_items ON order_details.menu_item_id = menu_items.id
        JOIN categories ON menu_items.category_id = categories.id
        WHERE categories.category_name = 'Classic Takoyaki'";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Filtered Join: Classic Takoyaki Orders</h3>";
echo "<pre>";
print_r($result);
echo "</pre>";
?>