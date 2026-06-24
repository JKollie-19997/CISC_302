<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

requireLogin();

// block admins from user dashboard
if (isAdmin()) {
    header("Location: /tutor-booking/admin/dashboard.php");
    exit;
}

// username pulled from the session (set during login)
$userName = $_SESSION['user']['name'] ?? 'User';
?>

<main class="tb-dash">
  <div class="container">
    <header class="tb-dash__header">
      <div>
        <!-- Replaced "My Dashboard" with greeting + username -->
        <h1 class="tb-dash__title">
          Hello, <?= htmlspecialchars($userName) ?>
        </h1>

        <p class="tb-dash__subtitle">
          Book a new session or manage your upcoming appointments.
        </p>
      </div>
    </header>

    <section class="tb-dash__grid" aria-label="Quick actions">
      <article class="tb-actionCard">
        <div class="tb-actionCard__top">
          <div class="tb-actionCard__icon" aria-hidden="true">
            <i class="fa-solid fa-calendar-plus"></i>
          </div>
          <div>
            <h2>Book Appointment</h2>
            <p>Choose a service and book a tutoring session.</p>
          </div>
        </div>
        <div class="tb-actionCard__actions">
          <a class="btn" href="/tutor-booking/book.php">Book Now</a>
        </div>
      </article>

      <article class="tb-actionCard">
        <div class="tb-actionCard__top">
          <div class="tb-actionCard__icon tb-actionCard__icon--alt" aria-hidden="true">
            <i class="fa-solid fa-list-check"></i>
          </div>
          <div>
            <h2>My Appointments</h2>
            <p>View or cancel your upcoming appointments.</p>
          </div>
        </div>
        <div class="tb-actionCard__actions">
          <a class="btn outline" href="/tutor-booking/my_appointments.php">View Appointments</a>
        </div>
      </article>
    </section>

    <section class="tb-dash__tips" aria-label="Tips">
      <div class="tb-tip">
        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
        <p><strong>Tip:</strong> Check your appointment status before the session time.</p>
      </div>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>