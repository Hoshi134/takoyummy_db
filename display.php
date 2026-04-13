<?php
include 'dbconfig.php';

// Complex query to fetch formatted sales records 
$sql = "SELECT customers.id, customers.first_name, menu_items.name AS product, order_details.quantity, orders.order_date
        FROM order_details
        JOIN orders ON order_details.order_id = orders.id
        JOIN customers ON orders.customer_id = customers.id
        JOIN menu_items ON order_details.menu_item_id = menu_items.id";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<body>
    <h2>TakoYummy Sales Records</h2>
    <table border="1" cellpadding="10">
        <tr><th>ID</th><th>Customer</th><th>Product</th><th>Qty</th><th>Order Date</th></tr>
        <?php foreach($rows as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['first_name'] ?></td>
            <td><?= $row['product'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['order_date'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>