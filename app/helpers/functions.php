<?php

function redirect($path) {
    header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
    exit;
}

function view($template, $data = []) {
    extract($data);
    $file = VIEW_PATH . '/' . $template . '.php';
    if (file_exists($file)) {
        require $file;
    } else {
        die('View not found: ' . $template);
    }
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
    } else {
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}

function hasFlash($key) {
    return isset($_SESSION['flash'][$key]);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function hasRole($role) {
    $user = currentUser();
    return $user && $user['role'] === $role;
}

function isSuperAdmin() {
    return hasRole('superadmin');
}

function isAdmin() {
    return hasRole('admin') || hasRole('superadmin');
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function verifyCsrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
}

function assetUrl($path) {
    return APP_URL . '/assets/' . ltrim($path, '/');
}

function publicUrl($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff / 60) . ' mins ago';
    if ($diff < 86400)  return floor($diff / 3600) . ' hrs ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', $time);
}

function formatDate($datetime, $format = 'M j, Y') {
    return date($format, strtotime($datetime));
}

function isInstalled() {
    return file_exists(BASE_PATH . '/app/config/installed.php');
}

function activeNav($path) {
    $current = $_GET['url'] ?? '';
    $current = trim($current, '/');
    $path    = trim($path, '/');
    return $current === $path || str_starts_with($current, $path . '/') ? 'active' : '';
}


function notify($userId, $title, $message, $type = 'info', $link = null) {
    try {
        $db   = getDB();
        $stmt = $db->prepare(
            "INSERT INTO notifications (user_id, title, message, type, link, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())"
        );
        $stmt->execute([$userId, $title, $message, $type, $link]);
    } catch (Exception $e) {
        // Silently fail — notifications are non-critical
    }
}