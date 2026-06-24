<?php
require_once __DIR__ . '/includes/header.php';
?>

<main class="tb-landing">
  <!-- HERO -->
  <section class="tb-landing__hero">
    <div class="container tb-landing__heroGrid">
      <div class="tb-landing__heroCopy">
        <p class="tb-landing__eyebrow">
          <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
          Simple tutoring appointments: fast, organized, reliable
        </p>

        <h1 class="tb-landing__title">Book 1‑on‑1 tutoring sessions in minutes.</h1>

        <p class="tb-landing__subtitle">
          Tutor Booking helps students schedule private tutoring sessions effortlessly.
          Choose a service, select a time, and manage your appointments all in one place.
        </p>

        <div class="tb-landing__cta">
          <?php if (!isLoggedIn()): ?>
            <a href="/tutor-booking/auth/register.php" class="btn">Get Started</a>
            <a href="/tutor-booking/auth/login.php" class="btn outline">Login</a>
          <?php else: ?>
            <?php if (isAdmin()): ?>
              <a href="/tutor-booking/admin/dashboard.php" class="btn">Go to Admin Dashboard</a>
            <?php else: ?>
              <a href="/tutor-booking/dashboard.php" class="btn">Go to User Dashboard</a>
            <?php endif; ?>
          <?php endif; ?>
        </div>

        <div class="tb-landing__meta" aria-label="Key highlights">
          <div class="tb-metaItem">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            <span>Secure access</span>
          </div>
          <div class="tb-metaItem">
            <i class="fa-solid fa-clock" aria-hidden="true"></i>
            <span>Quick scheduling</span>
          </div>
          <div class="tb-metaItem">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <span>No double bookings</span>
          </div>
        </div>
      </div>

      <div class="tb-landing__heroMedia">
        <img
          src="/tutor-booking/assets/images/hero-tutoring.svg"
          alt="Student booking a tutoring session online"
          loading="lazy"
        />
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="tb-landing__section">
    <div class="container">
      <header class="tb-sectionHeader">
        <h2 class="tb-sectionTitle">Why Tutor Booking?</h2>
        <p class="tb-sectionLead">
          Flexible learning on your schedule. Book and access tutoring services from anywhere, at any time.
        </p>
      </header>

      <div class="tb-featureGrid">
        <article class="tb-featureCard">
          <div class="tb-featureIcon" aria-hidden="true"><i class="fa-solid fa-bolt"></i></div>
          <h3>Fast booking flow</h3>
          <p>Pick a service, choose a slot, and confirm in just a few clicks.</p>
        </article>

        <article class="tb-featureCard">
          <div class="tb-featureIcon" aria-hidden="true"><i class="fa-solid fa-calendar-xmark"></i></div>
          <h3>Prevents conflicts</h3>
          <p>Designed to reduce scheduling overlaps and keep sessions organized.</p>
        </article>

        <article class="tb-featureCard">
          <div class="tb-featureIcon" aria-hidden="true"><i class="fa-solid fa-user-gear"></i></div>
          <h3>Admin-managed</h3>
          <p>Admins can monitor, manage, and keep tutoring availability consistent.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section class="tb-landing__section tb-landing__section--muted">
    <div class="container">
      <header class="tb-sectionHeader">
        <h2 class="tb-sectionTitle">How it works</h2>
        <p class="tb-sectionLead">A simple process from start to finish.</p>
      </header>

      <ol class="tb-steps">
        <li class="tb-step">
          <div class="tb-step__num">1</div>
          <div class="tb-step__body">
            <h3>Create an account</h3>
            <p>Sign up in seconds to manage bookings and appointments.</p>
          </div>
        </li>

        <li class="tb-step">
          <div class="tb-step__num">2</div>
          <div class="tb-step__body">
            <h3>Choose a tutoring service</h3>
            <p>Select what you need help with and proceed to scheduling.</p>
          </div>
        </li>

        <li class="tb-step">
          <div class="tb-step__num">3</div>
          <div class="tb-step__body">
            <h3>Pick a time & confirm</h3>
            <p>Book your preferred slot and keep track from your dashboard.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <!-- FINAL CTA (ties into dark footer, but not identical) -->
  <section class="tb-landing__ctaBand">
    <div class="container tb-landing__ctaBandInner">
      <div>
        <h2>Ready to book your next session?</h2>
        <p>Get started and keep your learning schedule organized.</p>
      </div>

      <div class="tb-landing__ctaBandActions">
        <?php if (!isLoggedIn()): ?>
          <a href="/tutor-booking/auth/register.php" class="btn">Create Account</a>
          <a href="/tutor-booking/auth/login.php" class="btn outline">Login</a>
        <?php else: ?>
          <?php if (isAdmin()): ?>
            <a href="/tutor-booking/admin/dashboard.php" class="btn">Open Admin</a>
          <?php else: ?>
            <a href="/tutor-booking/dashboard.php" class="btn">Open Dashboard</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>