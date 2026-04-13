<?php
// Include the database configuration
include 'dbconfig.php';

$message = "";

// FETCH MENU ITEMS FOR THE DROPDOWN
// This ensures the user can only select items that exist in your menu_items table
$menu_items = $pdo->query("SELECT * FROM menu_items")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['submit_order'])) {
    $f_name = $_POST['first_name'];
    $l_name = $_POST['last_name'];
    $email  = $_POST['email'];
    $item_id = $_POST['item_id'];
    $qty     = $_POST['quantity'];

    try {
        // Start a transaction to ensure both customer and order are saved together
        $pdo->beginTransaction();

        // 1. Insert the new Customer
        $stmt1 = $pdo->prepare("INSERT INTO customers (first_name, last_name, email) VALUES (?, ?, ?)");
        $stmt1->execute([$f_name, $l_name, $email]);
        $customer_id = $pdo->lastInsertId();

        // 2. Insert the Order for that Customer
        $stmt2 = $pdo->prepare("INSERT INTO orders (customer_id) VALUES (?)");
        $stmt2->execute([$customer_id]);
        $order_id = $pdo->lastInsertId();

        // 3. Insert the Order Details (Quantity and Product)
        $stmt3 = $pdo->prepare("INSERT INTO order_details (order_id, menu_item_id, quantity) VALUES (?, ?, ?)");
        $stmt3->execute([$order_id, $item_id, $qty]);

        // Commit all changes to the database
        $pdo->commit();
        $message = "<p style='color: green;'>✅ Order Placed Successfully!</p>";
    } catch (Exception $e) {
        // Rollback changes if any step fails
        $pdo->rollBack();
        $message = "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TakoYummy | Order Form</title>
</head>
<body>

    <h2>TakoYummy Ordering System</h2>
    
    <?= $message ?>

    <form method="POST" action="insert.php">
        <fieldset>
            <legend>Customer Information</legend>
            <label>First Name:</label>
            <input type="text" name="first_name" required><br><br>

            <label>Last Name:</label>
            <input type="text" name="last_name" required><br><br>

            <label>Email Address:</label>
            <input type="email" name="email" required>
        </fieldset>

        <br>

        <fieldset>
            <legend>Order Details</legend>
            <label>Select Takoyaki:</label>
            <select name="item_id" required>
                <option value="">-- Select Product --</option>
                <?php foreach ($menu_items as $item): ?>
                    <option value="<?= $item['id'] ?>">
                        <?= htmlspecialchars($item['name']) ?> - ₱<?= number_format($item['price'], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Quantity:</label>
            <input type="number" name="quantity" min="1" value="1" required>
        </fieldset>

        <br>
        <button type="submit" name="submit_order">Place Order</button>
    </form>

    <br>
    <a href="display.php">View All Sales Records</a>

</body>
</html>