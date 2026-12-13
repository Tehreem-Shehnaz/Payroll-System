<?php
require_once __DIR__ . '/auth.php';
log_out();
header('Location: index.php');
exit;
