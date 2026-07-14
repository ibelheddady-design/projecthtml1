<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['user_id'])) {
    redirect(dashboard_for_role($_SESSION['role_name'] ?? 'Étudiant'));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Mundiapolis</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-connexion">
    <div class="login-wrapper">
        <div class="login-info">
            <h2>Portail Académique</h2>
            <p class="intro-text">Bienvenue sur la plateforme de gestion de l'Université Mundiapolis.</p>
            <div class="features-list">
                <p><strong>✓</strong> Consultation des notes et moyennes</p>
                <p><strong>✓</strong> Accès à la liste des modules</p>
                <p><strong>✓</strong> Gestion du profil personnel</p>
            </div>
        </div>

        <div class="login-form-container">
            <div class="login-header">
                <h2>Connexion</h2>
                <p>Veuillez vous identifier pour continuer</p>
            </div>
            <?php show_flash(); ?>
            <form action="../actions/login_action.php" method="POST">
                <div class="form-group">
                    <label for="identifiant">Email institutionnel ou CNE</label>
                    <input type="text" id="identifiant" name="identifiant" required placeholder="Ex: yassine.elalaoui@mundiapolis.ma ou R148596321">
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required placeholder="Ex: 123456">
                </div>
                <button type="submit" class="btn btn-block">Se connecter</button>
            </form>
            <div class="login-footer">
                <p>Nouveau membre ? <a href="register.php">Créer un compte</a></p>
            </div>
        </div>
    </div>
    <div class="page-footer-help">
        <p>Besoin d'aide ? Contactez le support informatique : <a href="mailto:support@mundiapolis.ma">support@mundiapolis.ma</a></p>
    </div>
</body>
</html>
