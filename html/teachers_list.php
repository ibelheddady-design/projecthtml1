<?php
$pageTitle = 'Liste des Enseignants';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);
$teachers = $pdo->query("SELECT t.id, u.nom, u.prenom, u.email, t.specialite, d.nom_departement, COUNT(m.id) AS total_modules
    FROM teachers t
    JOIN users u ON u.id=t.user_id
    LEFT JOIN departements d ON d.id=t.departement_id
    LEFT JOIN modules m ON m.teacher_id=t.id
    GROUP BY t.id, u.nom, u.prenom, u.email, t.specialite, d.nom_departement
    ORDER BY u.nom, u.prenom")->fetchAll();
$total = count($teachers);
$topTeacher = $teachers;
usort($topTeacher, fn($a, $b) => $b['total_modules'] <=> $a['total_modules']);
?>
<main class="list-page">
    <h2>Liste des Enseignants</h2>
    <section class="stats-section">
        <h3>Statistiques Enseignants</h3>
        <div class="stats-cards">
            <div class="stat-card"><h4>Total Enseignants</h4><p class="big-number"><?= e($total) ?></p></div>
            <div class="stat-card"><h4>Enseignant avec le plus de modules</h4><p><?= !empty($topTeacher) ? e($topTeacher[0]['prenom'].' '.$topTeacher[0]['nom'].' — '.$topTeacher[0]['total_modules'].' modules') : '-' ?></p></div>
        </div>
    </section>
    <div class="filters"><a href="add_teacher.php" class="btn">Nouveau Enseignant</a></div>
    <table>
        <thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Spécialité</th><th>Département</th><th>Modules</th></tr></thead>
        <tbody>
        <?php foreach ($teachers as $t): ?>
            <tr><td><?= e($t['id']) ?></td><td><?= e($t['prenom'].' '.$t['nom']) ?></td><td><?= e($t['email']) ?></td><td><?= e($t['specialite']) ?></td><td><?= e($t['nom_departement']) ?></td><td><?= e($t['total_modules']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
