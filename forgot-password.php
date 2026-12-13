<?php
require_once __DIR__ . '/auth.php';
redirect_if_logged_in();

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sent = true; // demo project: no mail server configured, just acknowledge the request
}

$pageTitle = 'Reset password | PayBloom';
$activeNav = 'login';
include __DIR__ . '/header.php';
?>
<section class="login-page">
<div class="login-card">

    <h1>Reset your password</h1>

    <p class="login-description">
        Enter the email address on your account and we'll send
        you a link to reset your password.
    </p>

    <?php if ($sent): ?>
    <p class="demo-hint">If an account exists for that email, a reset link has been sent.</p>
    <?php endif; ?>

    <form method="post" action="forgot-password.php" novalidate>
        <div class="login-form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email address" autocomplete="email" required>
        </div>

        <button type="submit" class="login-submit">
            Send Reset Link
        </button>
    </form>

    <a href="login.php" class="login-back">
        ← Back to Log In
    </a>

</div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
