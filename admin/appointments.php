<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

requireAdmin();

/* ---- HANDLE ACTIONS ---- */
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($_GET['action'] === 'confirm') {
        $stmt = $pdo->prepare("UPDATE appointments SET status='confirmed' WHERE id=?");
        $stmt->execute([$id]);
    }

    if ($_GET['action'] === 'complete') {
        $stmt = $pdo->prepare("UPDATE appointments SET status='completed' WHERE id=?");
        $stmt->execute([$id]);
    }

    if ($_GET['action'] === 'cancel') {
        $stmt = $pdo->prepare("UPDATE appointments SET status='cancelled' WHERE id=?");
        $stmt->execute([$id]);
    }

if ($_GET['action'] === 'delete') {
    $stmt = $pdo->prepare("
        DELETE FROM appointments
        WHERE id = ?
        AND status IN ('cancelled', 'completed')
    ");
    $stmt->execute([$id]);
}




    header("Location: appointments.php");
    exit;
}

/* ---- FETCH ALL APPOINTMENTS ---- */
$stmt = $pdo->query("
    SELECT a.*, u.name AS user_name, s.name AS service_name
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    JOIN services s ON a.service_id = s.id
    ORDER BY appointment_date DESC, start_time DESC
");
$appointments = $stmt->fetchAll();
?>

<div class="container">
<h2>Manage Appointments</h2>

<?php foreach ($appointments as $a): ?>
    <div class="card" style="margin-bottom:1rem;">
        <strong><?= htmlspecialchars($a['service_name']) ?></strong><br>
        Student: <?= htmlspecialchars($a['user_name']) ?><br>
        <?= $a['appointment_date'] ?> |
        <?= $a['start_time'] ?> - <?= $a['end_time'] ?><br>
      <p class="appointment-status status-<?= htmlspecialchars($a['status']) ?>">
    Status: <?= htmlspecialchars(ucfirst($a['status'])) ?>
</p>


        <?php if ($a['status'] === 'pending'): ?>
            <a class="btn" href="?action=confirm&id=<?= $a['id'] ?>">Confirm</a>
        <?php endif; ?>

        <?php if ($a['status'] === 'confirmed'): ?>
            <a class="btn" href="?action=complete&id=<?= $a['id'] ?>">Mark Completed</a>
        <?php endif; ?>

        <?php if ($a['status'] !== 'cancelled'): ?>
            <a class="btn outline" href="?action=cancel&id=<?= $a['id'] ?>">Cancel</a>
        <?php endif; ?>

    <?php if (in_array($a['status'], ['cancelled', 'completed'])): ?>
    <a class="btn outline"
       href="?action=delete&id=<?= $a['id'] ?>"
       onclick="return confirm('Delete this appointment permanently?')">
        Delete
    </a>
<?php endif; ?>


    </div>
<?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
