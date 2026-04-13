<?php
// Include the database configuration file
include 'dbconfig.php'; 

$message = "";

// Check if a Customer ID was submitted via the form
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];

    try {
        /**
         * We prepare the DELETE statement. 
         * Note: In our SQL schema, we used ON DELETE CASCADE for orders,
         * so deleting a customer will automatically remove their orders.
         */
        $sql = "DELETE FROM customers WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([':id' => $id])) {
            $message = "✅ Success: Customer ID $id and all related orders have been deleted.";
        } else {
            $message = "❌ Error: Could not delete the record.";
        }

    } catch (PDOException $e) {
        $message = "❌ Error deleting record: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete TakoYummy Record</title>
</head>
<body>

    <h2>Delete TakoYummy Record</h2>
    
    <?php if ($message != ""): ?>
        <p><strong><?= $message ?></strong></p>
    <?php endif; ?>

    <p>Enter the <strong>Customer ID</strong> you wish to remove from the database.</p>
    
    <form method="POST" action="delete.php">
        <label>Customer ID:</label>
        <input type="number" name="id" required placeholder="Enter ID here">
        <button type="submit" onclick="return confirm('Are you sure you want to delete this customer?')">
            Delete Record
        </button>
    </form>

    <br>
    <hr>
    <a href="display.php">⬅️ Back to All Records</a>

</body>
</html>