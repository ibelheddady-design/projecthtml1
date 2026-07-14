<?php
$pageTitle = 'Dashboard Étudiant';
require_once __DIR__ . '/../includes/header.php';
require_role(['student']);
$stmt = $pdo->prepare("SELECT u.nom, u.prenom, s.filiere, sem.nom_semestre, ROUND(AVG(g.note),2) AS moyenne FROM students s JOIN users u ON u.id=s.user_id LEFT JOIN semestre sem ON sem.id=s.semestre_id LEFT JOIN grades g ON g.student_id=s.id WHERE s.user_id=? GROUP BY s.id, u.nom, u.prenom, s.filiere, sem.nom_semestre");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();
$stmt = $pdo->prepare("SELECT m.nom_module, u.nom AS teacher_nom, u.prenom AS teacher_prenom FROM enrollements e JOIN students st ON st.id=e.student_id JOIN modules m ON m.id=e.module_id LEFT JOIN teachers t ON t.id=m.teacher_id LEFT JOIN users u ON u.id=t.user_id WHERE st.user_id=? ORDER BY m.nom_module");
$stmt->execute([$_SESSION['user_id']]);
$modules = $stmt->fetchAll();
?>
<main class="dashboard">
    <h1>Espace Étudiant</h1>
    <div class="profile-card">
        <p><strong>Nom :</strong> <?= e(($student['prenom'] ?? '') . ' ' . ($student['nom'] ?? '')) ?></p>
        <p><strong>Filière :</strong> <?= e($student['filiere'] ?? '-') ?></p>
        <p><strong>Semestre :</strong> <?= e($student['nom_semestre'] ?? '-') ?></p>
    </div>
    <div class="stat-card"><h3>Moyenne Générale</h3><p class="big-number"><?= e($student['moyenne'] ?? '-') ?> / 20</p></div>
    <div class="table-section">
        <h2>Mes Modules</h2>
        <table><tr><th>Module</th><th>Enseignant</th></tr>
        <?php foreach ($modules as $m): ?><tr><td><?= e($m['nom_module']) ?></td><td><?= e(trim($m['teacher_prenom'].' '.$m['teacher_nom'])) ?></td></tr><?php endforeach; ?>
        </table>
    </div>
    <div class="actions-grid"><a href="grades_list.php" class="btn">Voir mes notes</a></div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
