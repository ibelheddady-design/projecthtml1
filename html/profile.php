<?php
$pageTitle = 'Profil';
require_once __DIR__ . '/../includes/header.php';
require_login();
$user = current_user($pdo);
$role = role_slug($user['role_name'] ?? '');
$extra = null;
if ($role === 'student') {
    $stmt = $pdo->prepare("SELECT s.cne, s.date_naissance, s.filiere, sem.nom_semestre FROM students s LEFT JOIN semestre sem ON sem.id=s.semestre_id WHERE s.user_id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $extra = $stmt->fetch();
} elseif ($role === 'teacher') {
    $stmt = $pdo->prepare("SELECT t.specialite, d.nom_departement FROM teachers t LEFT JOIN departements d ON d.id=t.departement_id WHERE t.user_id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $extra = $stmt->fetch();
}
?>
<div class="profile-page">
    <header><h1>Mon Profil</h1><p>Portail Académique - Université Mundiapolis</p></header>
    <div class="profile-content">
        <aside class="profile-left">
            <div class="photo-section"><img src="../img/logo.png" id="profile-pic" alt="Photo Profil"><button class="btn" type="button">Photo locale non stockée en DB</button></div>
            <div class="user-role"><p><strong>Rôle :</strong> <span class="badge"><?= e($user['role_name'] ?? '') ?></span></p></div>
        </aside>
        <section class="profile-right">
            <div class="card">
                <h2>Informations personnelles</h2>
                <div class="info-row"><span>Nom :</span><strong><?= e(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?></strong></div>
                <div class="info-row"><span>Email :</span><strong><?= e($user['email'] ?? '') ?></strong></div>
                <div class="info-row"><span>ID utilisateur :</span><strong><?= e($user['id'] ?? '') ?></strong></div>
                <?php if ($extra): ?>
                    <?php foreach ($extra as $k => $v): ?><div class="info-row"><span><?= e($k) ?> :</span><strong><?= e($v ?? '-') ?></strong></div><?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="card">
                <h2>Modifier le profil</h2>
                <form action="../actions/update_profile.php" method="POST">
                    <input type="text" name="prenom" placeholder="Prénom" value="<?= e($user['prenom'] ?? '') ?>">
                    <input type="text" name="nom" placeholder="Nom" value="<?= e($user['nom'] ?? '') ?>" required>
                    <input type="email" name="email" placeholder="Email" value="<?= e($user['email'] ?? '') ?>" required>
                    <button class="btn" type="submit">Enregistrer les modifications</button>
                </form>
            </div>
            <div class="card">
                <h2>Sécurité</h2>
                <form action="../actions/update_password.php" method="POST">
                    <input type="password" name="new_password" placeholder="Nouveau mot de passe" required>
                    <input type="password" name="confirm_password" placeholder="Confirmer mot de passe" required>
                    <button class="btn btn-secondary" type="submit">Modifier le mot de passe</button>
                </form>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
