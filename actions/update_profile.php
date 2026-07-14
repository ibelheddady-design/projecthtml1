<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($nom === '' || $email === '') {
    set_flash('error', 'Nom et email obligatoires.');
    redirect('../html/profile.php');
}

try {
    $stmt = $pdo->prepare("UPDATE users SET nom = ?, prenom = ?, email = ? WHERE id = ?");
    $stmt->execute([$nom, $prenom, $email, $_SESSION['user_id']]);
    $_SESSION['user_name'] = trim($prenom . ' ' . $nom);
    set_flash('success', 'Profil mis à jour.');
} catch (PDOException $e) {
    set_flash('error', 'Erreur profil : ' . $e->getMessage());
}
redirect('../html/profile.php');
