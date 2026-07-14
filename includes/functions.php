<?php
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: $path");
    exit;
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $class = $flash['type'] === 'error' ? 'flash-error' : 'flash-success';
        echo '<div class="' . e($class) . '" style="margin:15px 0;padding:12px;border-radius:8px;background:#f2f6f4;border:1px solid #b9d8c3;">' . e($flash['message']) . '</div>';
    }
}

function role_slug($roleName) {
    $roleName = mb_strtolower((string) $roleName, 'UTF-8');
    if (str_contains($roleName, 'admin')) return 'admin';
    if (str_contains($roleName, 'enseign')) return 'teacher';
    if (str_contains($roleName, 'étudiant') || str_contains($roleName, 'etudiant')) return 'student';
    return 'user';
}

function dashboard_for_role($roleName) {
    $slug = role_slug($roleName);
    if ($slug === 'admin') return '../html/dashboard_admin.php';
    if ($slug === 'teacher') return '../html/dashboard_teacher.php';
    return '../html/dashboard_student.php';
}

function verify_db_password($plainPassword, $storedPassword) {
    // Les anciens mots de passe dans le SQL sont en texte simple: 123456.
    // Les nouveaux comptes sont stockes avec password_hash().
    $info = password_get_info($storedPassword);
    if (!empty($info['algo'])) {
        return password_verify($plainPassword, $storedPassword);
    }
    return hash_equals((string) $storedPassword, (string) $plainPassword);
}

function get_role_id(PDO $pdo, $roleName) {
    $stmt = $pdo->prepare("SELECT id FROM roles WHERE role_name = ? LIMIT 1");
    $stmt->execute([$roleName]);
    return $stmt->fetchColumn();
}

function get_semestre_id_by_name(PDO $pdo, $semestreName) {
    $stmt = $pdo->prepare("SELECT id FROM semestre WHERE nom_semestre = ? LIMIT 1");
    $stmt->execute([$semestreName]);
    return $stmt->fetchColumn();
}

function current_user(PDO $pdo) {
    if (empty($_SESSION['user_id'])) return null;
    $stmt = $pdo->prepare("SELECT u.*, r.role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE u.id = ? LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
