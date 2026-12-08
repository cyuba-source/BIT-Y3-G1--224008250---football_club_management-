<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (current_user_id()) {
    redirect('dashboard.php');
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || mb_strlen($username) < 3) {
        $errors[] = 'Username must contain at least 3 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE username = :username OR email = :email');
        $check->execute(['username' => $username, 'email' => $email]);
        if ($check->fetch()) {
            $errors[] = 'Username or email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :hash, :role)'
            );
            $insert->execute(['username' => $username, 'email' => $email, 'hash' => $hash, 'role' => 'staff']);
            flash('success', 'Account created. You can now log in.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-shell register-shell">
    <div class="auth-aside">
        <p class="eyebrow">JOIN THE CLUB</p>
        <h2>One team.<br>One shared goal.</h2>
        <p>Create your staff account and start managing every part of the club.</p>
        <div class="auth-aside-stats"><span><strong>01</strong> Squad</span><span><strong>02</strong> Fixtures</span><span><strong>03</strong> Training</span></div>
    </div>
    <div class="auth-card">
        <p class="eyebrow">NEW ACCOUNT</p>
        <h1>Create account</h1>
        <p class="auth-intro">Set up your club management profile.</p>
        <?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
        <form method="post" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Username<input name="username" value="<?= e($username) ?>" placeholder="Your username" required minlength="3"></label>
            <label>Email address<input type="email" name="email" value="<?= e($email) ?>" placeholder="you@example.com" required></label>
            <label>Password<input type="password" name="password" placeholder="At least 8 characters" required minlength="8"></label>
            <button type="submit">Create account <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-switch">Already registered? <a href="login.php">Log in</a></p>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
