<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$cne = trim($_POST['cin'] ?? $_POST['cne'] ?? '');
$dateNaissance = $_POST['date_naissance'] ?? null;
$filiere = trim($_POST['filiere'] ?? '');
$semestreId = (int) ($_POST['semestre_id'] ?? 6);
$password = $_POST['password'] ?? '123456';

if ($nom === '' || $prenom === '' || $email === '' || $cne === '') {
    set_flash('error', 'Nom, prénom, email et CNE/CIN sont obligatoires.');
    redirect('../html/add_student.php');
}

try {
    $pdo->beginTransaction();
    $roleId = get_role_id($pdo, 'Étudiant') ?: 3;
    $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password, role_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $email, password_hash($password, PASSWORD_DEFAULT), $roleId]);
    $userId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO students (user_id, cne, date_naissance, filiere, semestre_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $cne, $dateNaissance ?: null, $filiere, $semestreId]);
    $pdo->commit();

    set_flash('success', 'Étudiant ajouté dans la base de données.');
    redirect('../html/students_list.php');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('error', 'Erreur ajout étudiant : ' . $e->getMessage());
    redirect('../html/add_student.php');
}
