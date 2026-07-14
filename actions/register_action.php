<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../html/register.php');
}

$nomComplet = trim($_POST['nom'] ?? '');
$email = trim($_POST['email'] ?? '');
$cni = trim($_POST['cni'] ?? '');
$roleId = (int) ($_POST['role_id'] ?? 0);
$password = $_POST['password'] ?? '';

if ($nomComplet === '' || $email === '' || $roleId <= 0 || $password === '') {
    set_flash('error', 'Veuillez remplir tous les champs obligatoires.');
    redirect('../html/register.php');
}

$parts = preg_split('/\s+/', $nomComplet, 2);
$prenom = $parts[0] ?? '';
$nom = $parts[1] ?? $parts[0];
if (count($parts) === 1) {
    $prenom = '';
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, email, password, role_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $email, password_hash($password, PASSWORD_DEFAULT), $roleId]);
    $userId = (int) $pdo->lastInsertId();

    $stmtRole = $pdo->prepare("SELECT role_name FROM roles WHERE id = ?");
    $stmtRole->execute([$roleId]);
    $roleName = $stmtRole->fetchColumn();
    $slug = role_slug($roleName);

    if ($slug === 'student') {
        $semestreId = get_semestre_id_by_name($pdo, 'S6') ?: 6;
        $cne = $cni !== '' ? $cni : ('AUTO' . $userId);
        $stmt = $pdo->prepare("INSERT INTO students (user_id, cne, date_naissance, filiere, semestre_id) VALUES (?, ?, NULL, 'Non définie', ?)");
        $stmt->execute([$userId, $cne, $semestreId]);
    } elseif ($slug === 'teacher') {
        $deptId = $pdo->query("SELECT id FROM departements ORDER BY id LIMIT 1")->fetchColumn();
        $stmt = $pdo->prepare("INSERT INTO teachers (user_id, specialite, departement_id) VALUES (?, 'Non définie', ?)");
        $stmt->execute([$userId, $deptId ?: null]);
    }

    $pdo->commit();
    set_flash('success', 'Compte créé avec succès. Vous pouvez maintenant vous connecter.');
    redirect('../html/login.php');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('error', 'Erreur création compte : ' . $e->getMessage());
    redirect('../html/register.php');
}
