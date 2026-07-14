<?php
$pageTitle = 'Liste des Étudiants';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin', 'teacher']);
$search = trim($_GET['q'] ?? '');
$params = [];
$where = '';
if ($search !== '') {
    $where = "WHERE u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ? OR s.cne LIKE ? OR s.filiere LIKE ?";
    $like = "%$search%";
    $params = [$like, $like, $like, $like, $like];
}
$stmt = $pdo->prepare("SELECT s.id, u.nom, u.prenom, u.email, s.cne, s.filiere, ROUND(AVG(g.note),2) AS moyenne
    FROM students s
    JOIN users u ON u.id = s.user_id
    LEFT JOIN grades g ON g.student_id = s.id
    $where
    GROUP BY s.id, u.nom, u.prenom, u.email, s.cne, s.filiere
    ORDER BY u.nom, u.prenom");
$stmt->execute($params);
$students = $stmt->fetchAll();
$top = $pdo->query("SELECT u.nom, u.prenom, ROUND(AVG(g.note),2) AS moyenne FROM students s JOIN users u ON u.id=s.user_id JOIN grades g ON g.student_id=s.id GROUP BY s.id, u.nom, u.prenom ORDER BY moyenne DESC LIMIT 5")->fetchAll();
$total = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>
<main class="list-page">
    <h2>Liste des Étudiants</h2>
    <section class="stats-section">
        <h3>Statistiques Générales</h3>
        <div class="stats-cards">
            <div class="stat-card"><h4>Top 5 Moyennes</h4><ol><?php foreach ($top as $t): ?><li><?= e($t['prenom'].' '.$t['nom'].' — '.$t['moyenne']) ?></li><?php endforeach; ?></ol></div>
            <div class="stat-card"><h4>Total Étudiants</h4><p class="big-number"><?= e($total) ?></p></div>
        </div>
    </section>
    <div class="filters">
        <form method="GET" style="display:flex;gap:10px;align-items:center;">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Rechercher un étudiant...">
            <button class="btn" type="submit">Rechercher</button>
        </form>
        <?php if (($_SESSION['role_slug'] ?? '') === 'admin'): ?><a href="add_student.php" class="btn">Nouveau Étudiant</a><?php endif; ?>
    </div>
    <table>
        <thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>CNE</th><th>Filière</th><th>Moyenne</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= e($s['id']) ?></td><td><?= e($s['prenom'].' '.$s['nom']) ?></td><td><?= e($s['email']) ?></td><td><?= e($s['cne']) ?></td><td><?= e($s['filiere']) ?></td><td><?= e($s['moyenne'] ?? '-') ?></td>
                <td><a href="profile.php?user_id=<?= e($s['id']) ?>&type=student" class="btn small">Voir</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
