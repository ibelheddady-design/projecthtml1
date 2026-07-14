<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../html/login.php');
}

$identifiant = trim($_POST['identifiant'] ?? '');
$password = $_POST['password'] ?? '';

if ($identifiant === '' || $password === '') {
    set_flash('error', 'Veuillez remplir tous les champs.');
    redirect('../html/login.php');
}

$stmt = $pdo->prepare("
    SELECT u.*, r.role_name, s.cne
    FROM users u
    LEFT JOIN roles r ON r.id = u.role_id
    LEFT JOIN students s ON s.user_id = u.id
    WHERE u.email = :identifiant OR s.cne = :identifiant
    LIMIT 1
");
$stmt->execute(['identifiant' => $identifiant]);
$user = $stmt->fetch();

if (!$user || !verify_db_password($password, $user['password'])) {
    set_flash('error', 'Identifiant ou mot de passe incorrect.');
    redirect('../html/login.php');
}

$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['user_name'] = trim($user['prenom'] . ' ' . $user['nom']);
$_SESSION['role_name'] = $user['role_name'];
$_SESSION['role_slug'] = role_slug($user['role_name']);

redirect(dashboard_for_role($user['role_name']));
