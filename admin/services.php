<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

requireAdmin();

/* FETCH SERVICES + ACTIVE BOOKINGS COUNT */
$stmt = $pdo->query("
    SELECT s.*,
           COUNT(a.id) AS active_count
    FROM services s
    LEFT JOIN appointments a
        ON a.service_id = s.id
        AND a.status IN ('confirmed', 'completed')
    GROUP BY s.id
");
$services = $stmt->fetchAll();
?>

<div class="container tb-adminDash">

  <!-- Header -->
  <header class="tb-adminDash__header">
    <span class="tb-adminDash__eyebrow">
      <i class="fa-solid fa-layer-group"></i>
      Admin • Services
    </span>

    <h1 class="tb-adminDash__title">Manage Services</h1>
    <p class="tb-adminDash__subtitle">
      Create, review, and manage services users can book.
    </p>
  </header>

  <!-- Action -->
  <div class="admin-actions">
    <a class="btn" href="service-create.php">
      + Add New Service
    </a>
  </div>

  <!-- Services List -->
  <?php foreach ($services as $s): ?>
    <div class="card service-card">

      <h3><?= htmlspecialchars($s['name']) ?></h3>

      <p class="service-duration">
        <?= htmlspecialchars($s['description']) ?>
      </p>

      <p class="service-duration">
        Duration: <strong><?= $s['duration_minutes'] ?> minutes</strong>
      </p>

      <p class="service-price">
        Price: <strong>$<?= number_format($s['price'], 2) ?></strong>
      </p>

      <p>
        Active Bookings:
        <strong><?= $s['active_count'] ?></strong>
      </p>

      <div class="admin-actions">
        <?php if ($s['active_count'] == 0): ?>
          <a
            class="btn outline"
            href="service-delete.php?id=<?= $s['id'] ?>"
            onclick="return confirm('Delete this service permanently?')"
          >
            Delete Service
          </a>
        <?php else: ?>
          <span class="delete-warning">
            Cannot delete service with active bookings
          </span>
        <?php endif; ?>
      </div>

    </div>
  <?php endforeach; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
