<?php
require_once __DIR__ . '/auth.php';
require_login();
$userRole = $_SESSION['role_slug'] ?? 'student';
$pageTitle = $pageTitle ?? 'Mundiapolis';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header class="main-header">
    <div class="logo">
        <img src="../img/logo.png" alt="Logo Université">
    </div>
    <nav class="navbar">
        <?php if ($userRole === 'admin'): ?>
            <a href="dashboard_admin.php">Dashboard</a>
            <a href="students_list.php">Étudiants</a>
            <a href="teachers_list.php">Enseignants</a>
            <a href="modules_list.php">Modules</a>
            <a href="grades_list.php">Notes</a>
        <?php elseif ($userRole === 'teacher'): ?>
            <a href="dashboard_teacher.php">Dashboard</a>
            <a href="modules_list.php">Mes modules</a>
            <a href="grades_list.php">Notes</a>
            <a href="manage_grade.php">Saisir notes</a>
        <?php else: ?>
            <a href="dashboard_student.php">Dashboard</a>
            <a href="modules_list.php">Modules</a>
            <a href="grades_list.php">Mes notes</a>
        <?php endif; ?>
        <a href="profile.php">Profil</a>
        <a href="../actions/logout.php" class="logout">Déconnexion</a>
    </nav>
</header>
<?php show_flash(); ?>
