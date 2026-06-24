<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$id = (int) $_GET['id'];

/* BLOCK DELETE IF SERVICE USED */
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM appointments
    WHERE service_id = ?
    AND status IN ('confirmed', 'completed')
");
$stmt->execute([$id]);

if ($stmt->fetchColumn() > 0) {
    die("Cannot delete service with active appointments.");
}

$stmt = $pdo->prepare("DELETE FROM services WHERE id=?");
$stmt->execute([$id]);

header("Location: services.php");
exit;
