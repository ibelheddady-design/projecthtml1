<?php
$pageTitle = 'Ajouter Enseignant';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);
$departements = $pdo->query("SELECT id, nom_departement FROM departements ORDER BY nom_departement")->fetchAll();
?>
<main class="form-page"><div class="form-container"><h2>Ajouter un Enseignant</h2>
<form action="../actions/save_teacher.php" method="POST">
<div class="form-row"><div class="form-group"><label>Nom</label><input type="text" name="nom" required></div><div class="form-group"><label>Prénom</label><input type="text" name="prenom" required></div></div>
<div class="form-group"><label>Email professionnel</label><input type="email" name="email" required></div>
<div class="form-group"><label>Spécialité</label><input type="text" name="specialite" required></div>
<div class="form-group"><label>Département</label><select name="departement_id"><?php foreach ($departements as $d): ?><option value="<?= e($d['id']) ?>"><?= e($d['nom_departement']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Mot de passe</label><input type="password" name="password" required value="123456"></div>
<button type="submit" class="btn">Enregistrer</button></form></div></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
