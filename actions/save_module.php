<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin']);

$nomModule = trim($_POST['nom_module'] ?? '');
$codeModule = trim($_POST['code_module'] ?? '');
$coefficient = (int) ($_POST['coefficient'] ?? 1);
$teacherId = (int) ($_POST['teacher_id'] ?? 0);
$semestreId = (int) ($_POST['semestre_id'] ?? 0);

if ($nomModule === '' || $codeModule === '' || $teacherId <= 0 || $semestreId <= 0) {
    set_flash('error', 'Tous les champs du module sont obligatoires.');
    redirect('../html/add_module.php');
}

try {
    $stmt = $pdo->prepare("INSERT INTO modules (nom_module, code_module, coefficient, teacher_id, semestre_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nomModule, $codeModule, max(1, $coefficient), $teacherId, $semestreId]);
    set_flash('success', 'Module ajouté dans la base de données.');
    redirect('../html/modules_list.php');
} catch (PDOException $e) {
    set_flash('error', 'Erreur ajout module : ' . $e->getMessage());
    redirect('../html/add_module.php');
}
