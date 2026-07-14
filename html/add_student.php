<?php
$pageTitle = 'Ajouter Étudiant';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);
$semestres = $pdo->query("SELECT id, nom_semestre FROM semestre ORDER BY id")->fetchAll();
?>
<main class="form-page"><div class="form-container"><h2>Inscription Étudiant</h2>
<form action="../actions/save_student.php" method="POST">
<div class="form-row"><div class="form-group"><label>Nom</label><input type="text" name="nom" required></div><div class="form-group"><label>Prénom</label><input type="text" name="prenom" required></div></div>
<div class="form-row"><div class="form-group"><label>Date de naissance</label><input type="date" name="date_naissance"></div><div class="form-group"><label>CNE/CIN</label><input type="text" name="cin" required></div></div>
<div class="form-group"><label>Email institutionnel</label><input type="email" name="email" required></div>
<div class="form-group"><label>Filière</label><select name="filiere" required><option value="">-- Choisir --</option><option>Génie Informatique</option><option>Intelligence Artificielle</option><option>Cybersécurité</option><option>Data Science</option><option>Réseaux et Télécommunications</option></select></div>
<div class="form-group"><label>Semestre</label><select name="semestre_id" required><?php foreach ($semestres as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['nom_semestre']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Mot de passe</label><input type="password" name="password" required value="123456"></div>
<button type="submit" class="btn">Enregistrer</button></form></div></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
