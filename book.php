<?php
require_once "includes/db.php";
require_once "includes/auth.php";
requireLogin();

$stmt = $pdo->query("SELECT * FROM services");
$services = $stmt->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $_POST['service_id'];
    $date = $_POST['date'];
    $start = $_POST['start_time'];

    $stmt = $pdo->prepare("SELECT duration_minutes FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch();

    if (!$service) {
        $error = "Invalid service selected.";
    } else {
        $end = date(
    "H:i:s",
    strtotime("+{$service['duration_minutes']} minutes", strtotime($start))
);


        $stmt = $pdo->prepare("
            SELECT id FROM appointments
            WHERE appointment_date = ?
              AND status != 'cancelled'
              AND (? < end_time AND ? > start_time)
        ");
        $stmt->execute([$date, $start, $end]);

        if ($stmt->rowCount() > 0) {
            $error = "This time slot is already booked.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO appointments
                (user_id, service_id, appointment_date, start_time, end_time, status)
                VALUES (?, ?, ?, ?, ?, 'pending')
            ");
            $stmt->execute([
                $_SESSION['user']['id'],
                $service_id,
                $date,
                $start,
                $end
            ]);

            $success = "Appointment booked successfully!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Book Appointment</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="container">
  <div class="card" style="max-width:500px; margin:auto;">
    <h2>Book an Appointment</h2>

    <?php if ($error): ?>
      <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
      <p style="color:green"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="post" style="margin-top:1rem;">
      <label>Service</label>
      <select name="service_id" required>
        <option value="">Select service</option>
        <?php foreach ($services as $s): ?>
          <option value="<?= $s['id'] ?>">
            <?= htmlspecialchars($s['name']) ?> (<?= $s['duration'] ?> mins)
          </option>
        <?php endforeach; ?>
      </select>

      <br><br>

      <label>Date</label>
      <input type="date" name="date" required>

      <br><br>

      <label>Start Time</label>
      <input type="time" name="start_time" required>

      <br><br>

      <button class="btn">Book Appointment</button>
    </form>
  </div>
</div>

</body>
</html>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
