<?php
$pageTitle = 'Notes';
require_once __DIR__ . '/../includes/header.php';
require_login();
$user = current_user($pdo);
$role = $_SESSION['role_slug'] ?? '';
$selectedModule = (int) ($_GET['module_id'] ?? 0);

$moduleWhere = '';
$params = [];
if ($selectedModule > 0) {
    $moduleWhere = ' AND m.id = ? ';
}

if ($role === 'student') {
    $sql = "SELECT u.nom, u.prenom, m.nom_module, g.note, g.session_type
            FROM grades g
            JOIN students st ON st.id=g.student_id
            JOIN users u ON u.id=st.user_id
            JOIN modules m ON m.id=g.module_id
            WHERE st.user_id = ? $moduleWhere
            ORDER BY m.nom_module";
    $params[] = $_SESSION['user_id'];
} elseif ($role === 'teacher') {
    $sql = "SELECT u.nom, u.prenom, m.nom_module, g.note, g.session_type
            FROM grades g
            JOIN students st ON st.id=g.student_id
            JOIN users u ON u.id=st.user_id
            JOIN modules m ON m.id=g.module_id
            JOIN teachers t ON t.id=m.teacher_id
            WHERE t.user_id = ? $moduleWhere
            ORDER BY m.nom_module, u.nom";
    $params[] = $_SESSION['user_id'];
} else {
    $sql = "SELECT u.nom, u.prenom, m.nom_module, g.note, g.session_type
            FROM grades g
            JOIN students st ON st.id=g.student_id
            JOIN users u ON u.id=st.user_id
            JOIN modules m ON m.id=g.module_id
            WHERE 1=1 $moduleWhere
            ORDER BY u.nom, m.nom_module";
}
if ($selectedModule > 0) $params[] = $selectedModule;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$grades = $stmt->fetchAll();

if ($role === 'teacher') {
    $stmt = $pdo->prepare("SELECT m.id, m.nom_module FROM modules m JOIN teachers t ON t.id=m.teacher_id WHERE t.user_id=? ORDER BY m.nom_module");
    $stmt->execute([$_SESSION['user_id']]);
    $modules = $stmt->fetchAll();
} elseif ($role === 'student') {
    $stmt = $pdo->prepare("SELECT m.id, m.nom_module FROM modules m JOIN enrollements e ON e.module_id=m.id JOIN students st ON st.id=e.student_id WHERE st.user_id=? ORDER BY m.nom_module");
    $stmt->execute([$_SESSION['user_id']]);
    $modules = $stmt->fetchAll();
} else {
    $modules = $pdo->query("SELECT id, nom_module FROM modules ORDER BY nom_module")->fetchAll();
}
?>
<main class="list-page">
    <h2>Consultation des Notes</h2>
    <div class="user-info"><p><strong>Utilisateur :</strong> <?= e(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?></p><p><strong>Rôle :</strong> <?= e($user['role_name'] ?? '') ?></p></div>
    <div class="filter-section">
        <form method="GET">
            <label>Filtrer par module :</label>
            <select name="module_id" onchange="this.form.submit()">
                <option value="0">Tous</option>
                <?php foreach ($modules as $m): ?><option value="<?= e($m['id']) ?>" <?= $selectedModule === (int)$m['id'] ? 'selected' : '' ?>><?= e($m['nom_module']) ?></option><?php endforeach; ?>
            </select>
        </form>
    </div>
    <table>
        <thead><tr><th>Étudiant</th><th>Module</th><th>Note (/20)</th><th>Session</th></tr></thead>
        <tbody>
        <?php foreach ($grades as $g): ?>
            <tr><td><?= e($g['prenom'].' '.$g['nom']) ?></td><td><?= e($g['nom_module']) ?></td><td><?= e($g['note']) ?></td><td><?= e($g['session_type']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
