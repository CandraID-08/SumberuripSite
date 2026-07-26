<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}

unset($_SESSION['user_id']);
session_regenerate_id(true);

redirect(route('welcome'));
