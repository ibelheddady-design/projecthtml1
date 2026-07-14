<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

function require_login() {
    if (empty($_SESSION['user_id'])) {
        redirect('../html/login.php');
    }
}

function require_role(array $allowedSlugs) {
    require_login();
    $slug = $_SESSION['role_slug'] ?? '';
    if (!in_array($slug, $allowedSlugs, true)) {
        set_flash('error', 'Acces refuse pour votre role.');
        redirect('../html/profile.php');
    }
}
