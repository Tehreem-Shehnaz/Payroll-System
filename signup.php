<?php
require_once __DIR__ . '/auth.php';
redirect_if_logged_in();

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Please fill in every field.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (find_user_by_email($email)) {
        $error = 'An account with this email already exists.';
    } else {
        $userId = create_user($name, $email, $password);
        log_in_as($userId);
        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Sign Up | PayBloom';
$activeNav = 'signup';
include __DIR__ . '/header.php';
?>
<section class="login-page">
<div class="login-card">

    <div class="auth-tabs">
        <a href="login.php" class="auth-tab">Log In</a>
        <a href="signup.php" class="auth-tab active">Sign Up</a>
    </div>

    <h1>Create your account</h1>

    <p class="login-description">
        Set PayBloom up in a minute and start tracking
        employees, attendance, and payroll today.
    </p>

    <?php if ($error): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="signup.php" novalidate>

        <div class="login-form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                autocomplete="name"
                value="<?= htmlspecialchars($name) ?>"
                required>
        </div>

        <div class="login-form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email address"
                autocomplete="email"
                value="<?= htmlspecialchars($email) ?>"
                required>
        </div>

        <div class="login-form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="At least 6 characters"
                autocomplete="new-password"
                minlength="6"
                required>
        </div>

        <div class="login-form-group">
            <label for="confirm">Confirm Password</label>
            <input
                type="password"
                id="confirm"
                name="confirm"
                placeholder="Re-enter your password"
                autocomplete="new-password"
                minlength="6"
                required>
        </div>

        <button type="submit" class="login-submit">
            Create Account
        </button>

    </form>

    <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>

    <a href="index.php" class="login-back">
        ← Back to Home
    </a>

</div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
