<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($newPassword === '' || $newPassword !== $confirmPassword) {
    set_flash('error', 'Les deux mots de passe ne correspondent pas.');
    redirect('../html/profile.php');
}

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $_SESSION['user_id']]);
set_flash('success', 'Mot de passe modifié.');
redirect('../html/profile.php');
