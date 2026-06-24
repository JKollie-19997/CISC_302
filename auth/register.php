<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $pass === '') {
        $errors[] = "All fields are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $email, $hashed]);

            header("Location: login.php");
            exit;
        }
    }
}
?>

<main class="tb-auth">
  <div class="container tb-auth__container">
    <section class="tb-auth__card" aria-label="Create account">
      <header class="tb-auth__header">
        <h1>Create your account</h1>
        <p>Join Tutor Booking to book tutors and manage your appointments.</p>
      </header>

      <?php if (!empty($errors)): ?>
        <div class="tb-alert tb-alert--error" role="alert" aria-live="polite">
          <strong>Please fix the following:</strong>
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" class="tb-auth__form">
        <div class="tb-field">
          <div class="tb-input">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
            <input
              id="name"
              type="text"
              name="name"
              required
              autocomplete="name"
              value="<?= htmlspecialchars($name) ?>"
              placeholder="Your full name"
            >
          </div>
        </div>

        <div class="tb-field">
          <div class="tb-input">
            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            <input
              id="email"
              type="email"
              name="email"
              required
              autocomplete="email"
              value="<?= htmlspecialchars($email) ?>"
              placeholder="enter email: you@example.com"
            >
          </div>
        </div>

        <div class="tb-field">
          <div class="tb-input">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <input
              id="password"
              type="password"
              name="password"
              required
              autocomplete="new-password"
              placeholder="Create a strong password"
            >
          </div>
        </div>

        <button class="btn" type="submit">Register</button>

        <p class="tb-auth__footerText">
          Already have an account?
          <a href="/tutor-booking/auth/login.php">Login</a>
        </p>
      </form>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>