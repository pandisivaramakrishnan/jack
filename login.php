<?php
$pageTitle = 'Sign in';
require_once __DIR__ . '/includes/header.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($pdo) {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header('Location: ' . base_url($user['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php'));
            exit;
        }
        $error = 'Email or password is incorrect.';
    } else {
        $error = 'Database unavailable. Import find_it_db.sql and start MySQL.';
    }
}
?>
<section class="auth-page">
  <div class="auth-shell">
    <span class="eyebrow" style="color:var(--dusty-coral)">Welcome back</span>
    <h1>Sign in to FIND IT</h1>
    <p>Access reports, claims, matches, and messages.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="field"><label for="email">College or personal email</label><input id="email" type="email" name="email" required></div>
      <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required></div>
      <div class="form-actions"><a class="text-button" href="<?= e(base_url('register.php')) ?>">Create account</a><button class="btn btn-primary" type="submit">Sign in</button></div>
    </form>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
