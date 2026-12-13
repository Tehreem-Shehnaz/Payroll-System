<?php
// Expects $pageTitle to be set by the including page. $activeNav is optional.
if (!isset($pageTitle)) $pageTitle = 'PayBloom | Payroll Made Simple';
if (!isset($activeNav)) $activeNav = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= htmlspecialchars($pageTitle) ?></title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'%3E%3Crect width='40' height='40' rx='9' fill='%23563477'/%3E%3Cpath d='M5 20 C10 8,17 8,20 20 C23 32,30 32,35 20 C30 8,23 8,20 20 C17 32,10 32,5 20' stroke='%23fff' stroke-width='3' fill='none' stroke-linecap='round'/%3E%3C/svg%3E" />
<link rel="stylesheet" href="style.css" />
</head>
<body>
<div id="site">
<header class="navbar">
    <a href="index.php" class="brand">
        <span class="brand-icon">
            <svg viewBox="0 0 40 40" fill="none">
                <path d="M5 20 C10 8,17 8,20 20 C23 32,30 32,35 20 C30 8,23 8,20 20 C17 32,10 32,5 20"
                      stroke="currentColor"
                      stroke-width="3"
                      stroke-linecap="round"/>
            </svg>
        </span>
        <span>PayBloom</span>
    </a>

    <nav class="nav-links">
        <a href="index.php" class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>">Home</a>
        <a href="index.php#features" class="nav-link">Features</a>
    </nav>

    <div class="navbar-actions">
        <a href="signup.php" class="nav-cta <?= ($activeNav === 'signup' || $activeNav === 'login') ? 'active' : '' ?>">Get Started</a>
    </div>
</header>
