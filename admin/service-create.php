<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        INSERT INTO services (name, description, duration_minutes, price)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['description'],
        $_POST['duration_minutes'],
        $_POST['price']
    ]);

    header("Location: services.php");
    exit;
}
?>

<div class="container">
<h2>Add New Service</h2>

<form method="post" class="card">
    <input name="name" placeholder="Service name" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="number" name="duration_minutes" placeholder="Duration (minutes)" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <button class="btn">Create Service</button>
</form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
