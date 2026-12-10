<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(0, '/');
    session_start();
}
$pdo = require dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/helpers.php';
