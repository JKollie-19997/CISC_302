<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';

requireAdmin();

$adminName = $_SESSION['user']['name'] ?? 'Admin';
?>

<main class="tb-adminDash">
  <div class="container">
    <header class="tb-adminDash__header">
      <div>

        <h1 class="tb-adminDash__title">
          Welcome, <?= htmlspecialchars($adminName) ?>.
        </h1>

        <p class="tb-adminDash__subtitle">
          Manage services and keep appointments running smoothly.
        </p>
      </div>
    </header>

    <section class="tb-adminDash__grid" aria-label="Admin actions">
      <article class="tb-adminCard">
        <div class="tb-adminCard__top">
          <div class="tb-adminCard__icon" aria-hidden="true">
            <i class="fa-solid fa-calendar-days"></i>
          </div>
          <div>
            <h2>Manage Appointments</h2>
            <p>Confirm, complete, cancel, or delete appointments.</p>
          </div>
        </div>

        <div class="tb-adminCard__actions">
          <a class="btn" href="/tutor-booking/admin/appointments.php">Open Appointments</a>
        </div>
      </article>

      <article class="tb-adminCard">
        <div class="tb-adminCard__top">
          <div class="tb-adminCard__icon tb-adminCard__icon--alt" aria-hidden="true">
            <i class="fa-solid fa-book-open"></i>
          </div>
          <div>
            <h2>Manage Services</h2>
            <p>Create, update, or remove tutoring services.</p>
          </div>
        </div>

        <div class="tb-adminCard__actions">
          <a class="btn outline" href="/tutor-booking/admin/services.php">Open Services</a>
        </div>
      </article>
    </section>

    <section class="tb-adminDash__note" aria-label="Admin note">
      <div class="tb-adminNote">
        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
        <p>
          <strong>Note:</strong> Keep services updated to ensure students can book the correct session type.
        </p>
      </div>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>