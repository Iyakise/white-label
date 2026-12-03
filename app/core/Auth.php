<?php

class Auth {

    public static function attempt($email, $password) {
        $db   = getDB();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            self::login($user);
            return true;
        }

        return false;
    }

    public static function login($user) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = [
            'id'       => $user['id'],
            'name'     => $user['name'],
            'email'    => $user['email'],
            'role'     => $user['role'],
            'avatar'   => $user['avatar'] ?? null,
        ];

        // Log the login
        $db   = getDB();
        $stmt = $db->prepare(
            'INSERT INTO audit_logs (user_id, action, description, ip_address, created_at)
             VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            $user['id'],
            'login',
            'User logged in',
            $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
        ]);
    }

    public static function logout() {
        $userId = $_SESSION['user_id'] ?? null;

        if ($userId) {
            $db   = getDB();
            $stmt = $db->prepare(
                'INSERT INTO audit_logs (user_id, action, description, ip_address, created_at)
                 VALUES (?, ?, ?, ?, NOW())'
            );
            $stmt->execute([
                $userId,
                'logout',
                'User logged out',
                $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
            ]);
        }

        $_SESSION = [];
        session_destroy();
        redirect('login');
    }

    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function require() {
        if (!self::check()) {
            flash('error', 'Please log in to continue.');
            redirect('login');
        }
    }

    public static function requireRole($role) {
        self::require();
        $user = $_SESSION['user'] ?? null;
        if (!$user || $user['role'] !== $role) {
            http_response_code(403);
            if (file_exists(VIEW_PATH . '/errors/403.php')) {
                require VIEW_PATH . '/errors/403.php';
            } else {
                die('403 — Access denied.');
            }
            exit;
        }
    }

    public static function requireAdmin() {
        self::require();
        $user = $_SESSION['user'] ?? null;
        if (!$user || !in_array($user['role'], ['admin', 'superadmin'])) {
            http_response_code(403);
            require VIEW_PATH . '/errors/403.php';
            exit;
        }
    }

    public static function id() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }
}