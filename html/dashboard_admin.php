<?php
$pageTitle = 'Dashboard Administrateur';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);
$stats = [
    'students' => $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn(),
    'teachers' => $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn(),
    'modules' => $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn(),
    'filieres' => $pdo->query("SELECT COUNT(DISTINCT filiere) FROM students WHERE filiere IS NOT NULL AND filiere <> ''")->fetchColumn(),
];
$latest = $pdo->query("SELECT u.nom, u.prenom, s.filiere, sem.nom_semestre FROM students s JOIN users u ON u.id=s.user_id LEFT JOIN semestre sem ON sem.id=s.semestre_id ORDER BY s.id DESC LIMIT 5")->fetchAll();
?>
<main class="dashboard">
    <h1>Tableau de Bord Administrateur</h1>
    <div class="stats-grid">
        <div class="stat-card"><h3>Étudiants</h3><p class="big-number"><?= e($stats['students']) ?></p></div>
        <div class="stat-card"><h3>Enseignants</h3><p class="big-number"><?= e($stats['teachers']) ?></p></div>
        <div class="stat-card"><h3>Modules</h3><p class="big-number"><?= e($stats['modules']) ?></p></div>
        <div class="stat-card"><h3>Filières</h3><p class="big-number"><?= e($stats['filieres']) ?></p></div>
    </div>
    <div class="actions-grid">
        <a href="add_student.php" class="btn">+ Ajouter Étudiant</a>
        <a href="add_teacher.php" class="btn">+ Ajouter Enseignant</a>
        <a href="add_module.php" class="btn">+ Ajouter Module</a>
    </div>
    <div class="table-section">
        <h2>Derniers Étudiants Inscrits</h2>
        <table>
            <tr><th>Nom</th><th>Filière</th><th>Semestre</th></tr>
            <?php foreach ($latest as $row): ?>
                <tr><td><?= e($row['prenom'] . ' ' . $row['nom']) ?></td><td><?= e($row['filiere']) ?></td><td><?= e($row['nom_semestre']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
