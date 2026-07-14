<?php
$pageTitle = 'Ajouter Module';
require_once __DIR__ . '/../includes/header.php';
require_role(['admin']);
$teachers = $pdo->query("SELECT t.id, u.nom, u.prenom, t.specialite FROM teachers t JOIN users u ON u.id=t.user_id ORDER BY u.nom")->fetchAll();
$semestres = $pdo->query("SELECT id, nom_semestre FROM semestre ORDER BY id")->fetchAll();
?>
<main class="form-page"><div class="form-container"><h2>Ajouter un Module</h2>
<form action="../actions/save_module.php" method="POST">
<div class="form-group"><label>Nom du Module</label><input type="text" name="nom_module" required></div>
<div class="form-group"><label>Code du Module</label><input type="text" name="code_module" required></div>
<div class="form-group"><label>Coefficient</label><input type="number" name="coefficient" min="1" value="1" required></div>
<div class="form-group"><label>Semestre</label><select name="semestre_id" required><?php foreach ($semestres as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['nom_semestre']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Affecter un Enseignant</label><select name="teacher_id" required><option value="">-- Sélectionner --</option><?php foreach ($teachers as $t): ?><option value="<?= e($t['id']) ?>"><?= e($t['prenom'].' '.$t['nom'].' - '.$t['specialite']) ?></option><?php endforeach; ?></select></div>
<button type="submit" class="btn">Enregistrer</button></form></div></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
