<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
$roles = $pdo->query("SELECT id, role_name FROM roles ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de compte - Mundiapolis</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-connexion">
    <div class="login-wrapper">
        <div class="login-info">
            <h2>Rejoignez-nous</h2>
            <p class="intro-text">Créez votre compte pour accéder à votre espace personnel.</p>
            <div class="features-list">
                <p><strong>1.</strong> Remplissez vos informations</p>
                <p><strong>2.</strong> Le compte sera enregistré dans MySQL</p>
                <p><strong>3.</strong> Connectez-vous avec email/CNE et mot de passe</p>
            </div>
        </div>
        <div class="login-form-container">
            <div class="login-header">
                <h2>Création de compte</h2>
                <p>Veuillez renseigner vos informations</p>
            </div>
            <?php show_flash(); ?>
            <form action="../actions/register_action.php" method="POST">
                <div class="form-group">
                    <label for="nom">Nom complet</label>
                    <input type="text" id="nom" name="nom" required placeholder="Ex: Ahmad Alami">
                </div>
                <div class="form-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email" required placeholder="nom.prenom@mundiapolis.ma">
                </div>
                <div class="form-group">
                    <label for="cni">CNI ou CNE pour étudiant</label>
                    <input type="text" id="cni" name="cni" placeholder="Ex: R148596335 ou AB123456">
                </div>
                <div class="form-group">
                    <label for="role">Sélectionnez votre rôle</label>
                    <select id="role" name="role_id" required>
                        <option value="" disabled selected>-- Choisissez un rôle --</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= e($role['id']) ?>"><?= e($role['role_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required placeholder="Créez un mot de passe">
                </div>
                <button type="submit" class="btn btn-block">Créer mon compte</button>
            </form>
            <div class="login-footer">
                <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
            </div>
        </div>
    </div>
</body>
</html>
