<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = [
            'id'   => $user['id'],
            'name' => $user['name'],
            'role' => $user['role']
        ];

        if ($user['role'] === 'admin') {
            header("Location: /tutor-booking/admin/dashboard.php");
        } else {
            header("Location: /tutor-booking/dashboard.php");
        }
        exit;

    } else {
        $error = "Invalid email or password.";
    }
}
?>

<main class="tb-auth">
  <div class="container tb-auth__container">
    <section class="tb-auth__card" aria-label="Login">
      <header class="tb-auth__header">
        <h1>Welcome back</h1>
        <p>Login to manage your tutoring appointments.</p>
      </header>

      <?php if (!empty($error)): ?>
        <div class="tb-alert tb-alert--error" role="alert" aria-live="polite">
          <strong>Error:</strong> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="post" class="tb-auth__form">
        <div class="tb-field">
          <label for="email">Email</label>
          <div class="tb-input">
            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
            <input
              id="email"
              type="email"
              name="email"
              required
              autocomplete="email"
              placeholder="you@example.com"
              value="<?= htmlspecialchars($email ?? '') ?>"
            >
          </div>
        </div>

        <div class="tb-field">
          <label for="password">Password</label>
          <div class="tb-input">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
            <input
              id="password"
              type="password"
              name="password"
              required
              autocomplete="current-password"
              placeholder="Enter your password"
            >
          </div>
        </div>

        <button class="btn tb-auth__submit" type="submit">Login</button>

        <p class="tb-auth__footerText">
          Don’t have an account?
          <a href="/tutor-booking/auth/register.php">Create one</a>
        </p>
      </form>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>