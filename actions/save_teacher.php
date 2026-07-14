<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$specialite = trim($_POST['specialite'] ?? '');
$departementId = (int) ($_POST['departement_id'] ?? 0);
$password = $_POST['password'] ?? '123456';

if ($nom === '' || $prenom === '' || $email === '' || $specialite === '') {
    set_flash('error', 'Nom, prénom, email et spécialité sont obligatoires.');
    redirect('../html/add_teacher.php');
}

try {
    $pdo->beginTransaction();
    $roleId = get_role_id($pdo, 'Enseignant') ?: 2;
    $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password, role_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $email, password_hash($password, PASSWORD_DEFAULT), $roleId]);
    $userId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO teachers (user_id, specialite, departement_id) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $specialite, $departementId ?: null]);
    $pdo->commit();

    set_flash('success', 'Enseignant ajouté dans la base de données.');
    redirect('../html/teachers_list.php');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('error', 'Erreur ajout enseignant : ' . $e->getMessage());
    redirect('../html/add_teacher.php');
}
