<?php
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin', 'teacher']);

$studentId = (int) ($_POST['student_id'] ?? 0);
$moduleId = (int) ($_POST['module_id'] ?? 0);
$note = (float) ($_POST['note'] ?? -1);
$sessionType = $_POST['session_type'] ?? 'Normale';

if ($studentId <= 0 || $moduleId <= 0 || $note < 0 || $note > 20) {
    set_flash('error', 'Veuillez choisir étudiant, module et une note entre 0 et 20.');
    redirect('../html/manage_grade.php');
}

if (($_SESSION['role_slug'] ?? '') === 'teacher') {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM modules m JOIN teachers t ON t.id = m.teacher_id WHERE m.id = ? AND t.user_id = ?");
    $stmt->execute([$moduleId, $_SESSION['user_id']]);
    if ((int) $stmt->fetchColumn() === 0) {
        set_flash('error', 'Vous ne pouvez saisir des notes que pour vos modules.');
        redirect('../html/manage_grade.php');
    }
}

try {
    $stmt = $pdo->prepare("SELECT id FROM grades WHERE student_id = ? AND module_id = ? LIMIT 1");
    $stmt->execute([$studentId, $moduleId]);
    $existingId = $stmt->fetchColumn();

    if ($existingId) {
        $stmt = $pdo->prepare("UPDATE grades SET note = ?, session_type = ? WHERE id = ?");
        $stmt->execute([$note, $sessionType, $existingId]);
        set_flash('success', 'Note mise à jour.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO grades (student_id, module_id, note, session_type) VALUES (?, ?, ?, ?)");
        $stmt->execute([$studentId, $moduleId, $note, $sessionType]);
        set_flash('success', 'Note ajoutée.');
    }
    redirect('../html/manage_grade.php');
} catch (PDOException $e) {
    set_flash('error', 'Erreur enregistrement note : ' . $e->getMessage());
    redirect('../html/manage_grade.php');
}
