<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user_id()) {
    redirect('dashboard.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT user_id, username, email, password_hash, role FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        redirect('dashboard.php');
    }
    $error = 'Incorrect email or password.';
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-shell">
    <div class="auth-aside">
        <p class="eyebrow">CLUB MANAGEMENT</p>
        <h2>Build your team.<br>Own the season.</h2>
        <p>Manage players, fixtures and training sessions from one simple workspace.</p>
        <div class="auth-aside-stats"><span><strong>01</strong> Squad</span><span><strong>02</strong> Fixtures</span><span><strong>03</strong> Training</span></div>
    </div>
    <div class="auth-card">
        <p class="eyebrow">MEMBER ACCESS</p>
        <h1>Welcome back</h1>
        <p class="auth-intro">Sign in to continue to your club workspace.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Email address<input type="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com" required></label>
            <label>Password<input type="password" name="password" placeholder="Enter your password" required></label>
            <button type="submit">Log in <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">New to the club? <a href="register.php">Create an account</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
