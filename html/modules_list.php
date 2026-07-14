<?php
$pageTitle = 'Liste des Modules';
require_once __DIR__ . '/../includes/header.php';
require_login();
$role = $_SESSION['role_slug'] ?? '';
$params = [];
$where = '';
if ($role === 'teacher') {
    $where = 'WHERE t.user_id = ?';
    $params[] = $_SESSION['user_id'];
} elseif ($role === 'student') {
    $where = 'WHERE m.id IN (SELECT module_id FROM enrollements e JOIN students st ON st.id=e.student_id WHERE st.user_id = ?)';
    $params[] = $_SESSION['user_id'];
}
$stmt = $pdo->prepare("SELECT m.id, m.nom_module, m.code_module, m.coefficient, sem.nom_semestre, u.nom AS teacher_nom, u.prenom AS teacher_prenom
    FROM modules m
    LEFT JOIN teachers t ON t.id=m.teacher_id
    LEFT JOIN users u ON u.id=t.user_id
    LEFT JOIN semestre sem ON sem.id=m.semestre_id
    $where
    ORDER BY m.code_module");
$stmt->execute($params);
$modules = $stmt->fetchAll();
$total = count($modules);
?>
<main class="list-page">
    <h2><?= $role === 'teacher' ? 'Mes Modules' : 'Liste des Modules' ?></h2>
    <section class="stats-section">
        <h3>Statistiques des Modules</h3>
        <div class="stats-cards"><div class="stat-card"><h4>Total Modules</h4><p class="big-number"><?= e($total) ?></p></div></div>
    </section>
    <?php if ($role === 'admin'): ?><a href="add_module.php" class="btn">Nouveau Module</a><?php endif; ?>
    <table>
        <thead><tr><th>Code</th><th>Nom du Module</th><th>Semestre</th><th>Enseignant</th><th>Coefficient</th></tr></thead>
        <tbody>
        <?php foreach ($modules as $m): ?>
            <tr><td><?= e($m['code_module']) ?></td><td><?= e($m['nom_module']) ?></td><td><?= e($m['nom_semestre']) ?></td><td><?= e(trim($m['teacher_prenom'].' '.$m['teacher_nom'])) ?></td><td><?= e($m['coefficient']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
