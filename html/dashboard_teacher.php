<?php
$pageTitle = 'Dashboard Enseignant';
require_once __DIR__ . '/../includes/header.php';
require_role(['teacher']);
$stmt = $pdo->prepare("SELECT u.nom, u.prenom, t.specialite FROM teachers t JOIN users u ON u.id=t.user_id WHERE t.user_id=? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$teacher = $stmt->fetch();
$stmt = $pdo->prepare("SELECT m.id, m.nom_module FROM modules m JOIN teachers t ON t.id=m.teacher_id WHERE t.user_id=? ORDER BY m.nom_module");
$stmt->execute([$_SESSION['user_id']]);
$modules = $stmt->fetchAll();
$stmt = $pdo->prepare("SELECT u.nom, u.prenom, m.nom_module, g.note FROM grades g JOIN students st ON st.id=g.student_id JOIN users u ON u.id=st.user_id JOIN modules m ON m.id=g.module_id JOIN teachers t ON t.id=m.teacher_id WHERE t.user_id=? ORDER BY g.id DESC LIMIT 10");
$stmt->execute([$_SESSION['user_id']]);
$grades = $stmt->fetchAll();
?>
<main class="dashboard">
    <h1>Espace Enseignant</h1>
    <div class="profile-card"><p><strong>Nom :</strong> <?= e(($teacher['prenom'] ?? '') . ' ' . ($teacher['nom'] ?? '')) ?></p><p><strong>Spécialité :</strong> <?= e($teacher['specialite'] ?? '-') ?></p></div>
    <div class="module-selector"><label>Vos modules :</label><select><?php foreach ($modules as $m): ?><option><?= e($m['nom_module']) ?></option><?php endforeach; ?></select></div>
    <div class="table-section"><h2>Dernières notes des étudiants</h2><table><tr><th>Étudiant</th><th>Module</th><th>Note</th></tr><?php foreach ($grades as $g): ?><tr><td><?= e($g['prenom'].' '.$g['nom']) ?></td><td><?= e($g['nom_module']) ?></td><td><?= e($g['note']) ?></td></tr><?php endforeach; ?></table></div>
    <div class="actions-grid"><a href="manage_grade.php" class="btn">Saisir des notes</a><a href="grades_list.php" class="btn">Consulter les notes</a></div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
