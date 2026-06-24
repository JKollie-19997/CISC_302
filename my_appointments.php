<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . '/./includes/header.php';

requireLogin();



// cancel own appointment
if (isset($_GET['cancel'])) {
    $id = (int) $_GET['cancel'];

    $stmt = $pdo->prepare("
        UPDATE appointments 
        SET status = 'cancelled'
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$id, $_SESSION['user']['id']]);
}

// fetch user's appointments
$stmt = $pdo->prepare("
    SELECT a.*, s.name AS service_name
    FROM appointments a
    JOIN services s ON a.service_id = s.id
    WHERE a.user_id = ?
    ORDER BY appointment_date DESC, start_time DESC
");
$stmt->execute([$_SESSION['user']['id']]);
$appointments = $stmt->fetchAll();
?>

<div class="container">
  <h2 class="page-title">My Appointments</h2>

<?php if (empty($appointments)): ?>
    <div class="card empty-state">
        <p>No appointments yet.</p>
    </div>
<?php endif; ?>

<?php foreach ($appointments as $a): ?>
    <div class="card appointment-card">

        <h3 class="service-name">
            <?= htmlspecialchars($a['service_name']) ?>
        </h3>

        <p class="appointment-time">
            <?= $a['appointment_date'] ?> |
            <?= $a['start_time'] ?> - <?= $a['end_time'] ?>
        </p>

        <p class="appointment-status status-<?= strtolower($a['status']) ?>">
            Status: <?= htmlspecialchars($a['status']) ?>
        </p>

        <?php if ($a['status'] !== 'cancelled'): ?>
            <a href="?cancel=<?= $a['id'] ?>"
               class="btn outline cancel-btn"
               onclick="return confirm('Cancel this appointment?')">
                Cancel
            </a>
        <?php endif; ?>

    </div>
<?php endforeach; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
