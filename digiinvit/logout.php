<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/auth.php';
logout_user();
header('Location: ' . rtrim(APP_URL, '/') . '/');
exit;
