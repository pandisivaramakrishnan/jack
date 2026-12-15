<?php
$pageTitle = 'Create account';
require_once __DIR__ . '/includes/header.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $collegeId = trim($_POST['college_id'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $year = trim($_POST['year'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (!$fullName || !$collegeId || !$department || !$year || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $error = 'Complete every field and use a valid email and 8-character password.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } elseif ($pdo) {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? OR college_id = ?");
            $check->execute([$email, $collegeId]);
            if ($check->fetch()) {
                $error = 'An account already exists with that email or college ID.';
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (full_name,college_id,department,year_name,year,email,password_hash) VALUES (?,?,?,?,?,?,?)");
                $stmt->execute([$fullName,$collegeId,$department,$year,$year,$email,password_hash($password,PASSWORD_DEFAULT)]);
                $_SESSION['user_id'] = (int)$pdo->lastInsertId();
                $_SESSION['full_name'] = $fullName;
                $_SESSION['role'] = 'student';
                header('Location: ' . base_url('student/dashboard.php'));
                exit;
            }
        } else {
            $error = 'Database unavailable. Import find_it_db.sql and start MySQL.';
        }
    }
}
?>
<section class="auth-page">
  <div class="auth-shell">
    <span class="eyebrow" style="color:var(--dusty-coral)">Student account</span>
    <h1>Create your account</h1>
    <p>Join your campus community and protect your belongings.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="form-grid">
        <div class="field full"><label for="full_name">Full name</label><input id="full_name" name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>"></div>
        <div class="field"><label for="college_id">College ID</label><input id="college_id" name="college_id" required value="<?= e($_POST['college_id'] ?? '') ?>"></div>
        <div class="field"><label for="department">Department</label><input id="department" name="department" required value="<?= e($_POST['department'] ?? '') ?>"></div>
        <div class="field"><label for="year">Year</label><select id="year" name="year" required><option value="">Select</option><?php foreach(['1st Year','2nd Year','3rd Year','4th Year','Postgraduate','Faculty'] as $year): ?><option <?= (($_POST['year'] ?? '') === $year) ? 'selected' : '' ?>><?= e($year) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" required></div>
        <div class="field"><label for="confirm_password">Confirm password</label><input id="confirm_password" type="password" name="confirm_password" minlength="8" required></div>
      </div>
      <div class="form-actions"><a class="text-button" href="<?= e(base_url('login.php')) ?>">Already registered? Sign in</a><button class="btn btn-primary" type="submit">Create account</button></div>
    </form>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
