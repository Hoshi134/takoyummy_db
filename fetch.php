<?php
include 'dbconfig.php';

$result = null;
$search_id = "";

// Check if ID was submitted 
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $search_id = $_GET['id'];
    
    // Fetch specific record using named parameter 
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = :id");
    $stmt->execute([':id' => $search_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Search TakoYummy Customer by ID</h2>
    <form method="GET">
        <input type="number" name="id" placeholder="Enter ID" value="<?= htmlspecialchars($search_id) ?>" required>
        <button type="submit">Fetch Record</button>
    </form>

    <?php if ($search_id !== "" && $result): ?>
        <h3>Result for ID: <?= htmlspecialchars($search_id) ?></h3>
        <table border="1" cellpadding="10">
            <tr><th>Field</th><th>Value</th></tr>
            <tr><td>ID</td><td><?= $result['id'] ?></td></tr>
            <tr><td>Name</td><td><?= $result['first_name'] ?></td></tr>
            <tr><td>Email</td><td><?= $result['email'] ?></td></tr>
        </table>
        <p>Raw Data Output (FETCH):</p>
        <pre><?php print_r($result); ?></pre>
    <?php elseif ($search_id !== ""): ?>
        <p style="color:red;">No record found for ID: <?= htmlspecialchars($search_id) ?></p>
    <?php endif; ?>
</body>
</html>