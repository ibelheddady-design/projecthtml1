<?php
$pageTitle = 'Gestion des Notes';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin', 'teacher']);
$role = $_SESSION['role_slug'] ?? '';

if ($role === 'teacher') {
    $stmt = $pdo->prepare("SELECT m.id, m.nom_module FROM modules m JOIN teachers t ON t.id=m.teacher_id WHERE t.user_id=? ORDER BY m.nom_module");
    $stmt->execute([$_SESSION['user_id']]);
    $modules = $stmt->fetchAll();
    $stmt = $pdo->prepare("SELECT DISTINCT st.id, u.nom, u.prenom FROM students st JOIN users u ON u.id=st.user_id JOIN enrollements e ON e.student_id=st.id JOIN modules m ON m.id=e.module_id JOIN teachers t ON t.id=m.teacher_id WHERE t.user_id=? ORDER BY u.nom");
    $stmt->execute([$_SESSION['user_id']]);
    $students = $stmt->fetchAll();
    $stmt = $pdo->prepare("SELECT g.id, u.nom, u.prenom, m.nom_module, g.note, g.session_type FROM grades g JOIN students st ON st.id=g.student_id JOIN users u ON u.id=st.user_id JOIN modules m ON m.id=g.module_id JOIN teachers t ON t.id=m.teacher_id WHERE t.user_id=? ORDER BY g.id DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $grades = $stmt->fetchAll();
} else {
    $modules = $pdo->query("SELECT id, nom_module FROM modules ORDER BY nom_module")->fetchAll();
    $students = $pdo->query("SELECT st.id, u.nom, u.prenom FROM students st JOIN users u ON u.id=st.user_id ORDER BY u.nom")->fetchAll();
    $grades = $pdo->query("SELECT g.id, u.nom, u.prenom, m.nom_module, g.note, g.session_type FROM grades g JOIN students st ON st.id=g.student_id JOIN users u ON u.id=st.user_id JOIN modules m ON m.id=g.module_id ORDER BY g.id DESC")->fetchAll();
}
?>
<main class="form-page" id="grade-main">
    <h2 id="page-title">🎓 Gestion des Notes</h2>
    <div class="form-container" id="grade-form-container">
        <h3 id="form-title">➕ Ajouter / Modifier une note</h3>
        <form action="../actions/save_grade.php" method="POST" id="grade-form">
            <div class="form-group"><label>Étudiant</label><select name="student_id" required><option value="">-- Sélectionner --</option><?php foreach ($students as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['prenom'].' '.$s['nom']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Module</label><select name="module_id" required><option value="">-- Sélectionner --</option><?php foreach ($modules as $m): ?><option value="<?= e($m['id']) ?>"><?= e($m['nom_module']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Note (/20)</label><input type="number" step="0.25" min="0" max="20" name="note" required></div>
            <div class="form-group"><label>Session</label><select name="session_type"><option>Normale</option><option>Rattrapage</option></select></div>
            <div class="actions-grid"><button type="submit" class="btn">Enregistrer</button><button type="reset" class="btn">Réinitialiser</button></div>
        </form>
    </div>
    <div class="table-section" id="history-section">
        <h3>Historique des notes</h3>
        <table>
            <thead><tr><th>Étudiant</th><th>Module</th><th>Note</th><th>Session</th></tr></thead>
            <tbody>
            <?php foreach ($grades as $g): ?><tr><td><?= e($g['prenom'].' '.$g['nom']) ?></td><td><?= e($g['nom_module']) ?></td><td><?= e($g['note']) ?></td><td><?= e($g['session_type']) ?></td></tr><?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
