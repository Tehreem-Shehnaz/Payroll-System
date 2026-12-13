<?php
// Shared database connection. Uses SQLite so the project runs on any PHP
// host without a separate MySQL server having to be set up first.

function get_db() {
    static $db = null;
    if ($db !== null) return $db;

    $dataDir = __DIR__ . '/data';
    if (!is_dir($dataDir)) mkdir($dataDir, 0775, true);

    $db = new PDO('sqlite:' . $dataDir . '/app.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        created_at TEXT NOT NULL
    )');

    // seed a demo account so the project can be tried without signing up
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute(['demo@paybloom.com']);
    if (!$stmt->fetch()) {
        $insert = $db->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, ?)');
        $insert->execute(['Demo User', 'demo@paybloom.com', password_hash('demo1234', PASSWORD_DEFAULT), date('c')]);
    }

    return $db;
}
