<?php
require_once __DIR__ . '/auth.php';
redirect_if_logged_in();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        $user = find_user_by_email($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Email or password is incorrect.';
        } else {
            log_in_as($user['id']);
            header('Location: dashboard.php');
            exit;
        }
    }
}

$pageTitle = 'Log In | PayBloom';
$activeNav = 'login';
include __DIR__ . '/header.php';
?>
<section class="login-page">
<div class="login-card">

    <div class="auth-tabs">
        <a href="login.php" class="auth-tab active">Log In</a>
        <a href="signup.php" class="auth-tab">Sign Up</a>
    </div>

    <h1>Welcome back!</h1>

    <p class="login-description">
        Log in to your PayBloom account and manage your
        employees, attendance, and payroll.
    </p>

    <?php if ($error): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>

        <div class="login-form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email address"
                autocomplete="email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required>
        </div>

        <div class="login-form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required>
        </div>

        <a href="forgot-password.php" class="forgot-password">
            Forgot password?
        </a>

        <button type="submit" class="login-submit">
            Log In
        </button>

    </form>

    <p class="auth-switch">New here? <a href="signup.php">Create an account</a></p>

    <a href="index.php" class="login-back">
        ← Back to Home
    </a>

</div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
