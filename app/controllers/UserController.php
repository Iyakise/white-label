<?php

class UserController extends Controller {

    public function index() {
        $this->requireAdmin();
        $db    = getDB();
        $users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
        $title = 'Users';
        $this->view('users/index', compact('users', 'title'));
    }

    public function create() {
        $this->requireAdmin();
        $title = 'New User';
        $this->view('users/create', compact('title'));
    }

    public function store() {
        $this->requireAdmin();
        verifyCsrf();

        $name     = $this->post('name');
        $email    = $this->post('email');
        $password = $_POST['password'] ?? '';
        $role     = $this->post('role', 'user');
        $errors   = [];

        if (strlen($name) < 2)
            $errors[] = 'Name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors[] = 'Enter a valid email address.';
        if (strlen($password) < 8)
            $errors[] = 'Password must be at least 8 characters.';
        if (!in_array($role, ['superadmin', 'admin', 'user']))
            $errors[] = 'Invalid role selected.';

        // Check email unique
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([strtolower($email)]);
        if ($stmt->fetch()) $errors[] = 'That email address is already registered.';

        if ($errors) {
            flash('error', implode('<br>', $errors));
            flash('old', json_encode(compact('name', 'email', 'role')));
            redirect('users/create');
            return;
        }

        $stmt = $db->prepare(
            "INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, 1, NOW(), NOW())"
        );
        $stmt->execute([
            $name,
            strtolower($email),
            password_hash($password, PASSWORD_DEFAULT),
            $role,
        ]);

        flash('success', 'User created successfully.');
        redirect('users');
    }

    public function edit($id) {
        $this->requireAdmin();
        $db   = getDB();
        $user = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $user->execute([$id]);
        $user  = $user->fetch();
        if (!$user) { redirect('users'); return; }
        $title = 'Edit User';
        $this->view('users/edit', compact('user', 'title'));
    }

    public function update($id) {
        $this->requireAdmin();
        verifyCsrf();

        $db   = getDB();
        $user = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $user->execute([$id]);
        $user = $user->fetch();
        if (!$user) { redirect('users'); return; }

        $name      = $this->post('name');
        $email     = $this->post('email');
        $role      = $this->post('role', 'user');
        $is_active = $this->post('is_active', 1);
        $password  = $_POST['password'] ?? '';
        $errors    = [];

        if (strlen($name) < 2)
            $errors[] = 'Name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors[] = 'Enter a valid email address.';

        // Check email unique excluding current user
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
        $stmt->execute([strtolower($email), $id]);
        if ($stmt->fetch()) $errors[] = 'That email is already used by another account.';

        if ($errors) {
            flash('error', implode('<br>', $errors));
            redirect('users/' . $id . '/edit');
            return;
        }

        // Build update
        if (!empty($password) && strlen($password) >= 8) {
            $stmt = $db->prepare(
                "UPDATE users SET name=?, email=?, role=?, is_active=?, password=?,
                 updated_at=NOW() WHERE id=?"
            );
            $stmt->execute([
                $name, strtolower($email), $role, $is_active,
                password_hash($password, PASSWORD_DEFAULT), $id
            ]);
        } else {
            $stmt = $db->prepare(
                "UPDATE users SET name=?, email=?, role=?, is_active=?,
                 updated_at=NOW() WHERE id=?"
            );
            $stmt->execute([$name, strtolower($email), $role, $is_active, $id]);
        }

        flash('success', 'User updated successfully.');
        redirect('users');
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();

        // Prevent deleting yourself
        if ($id == Auth::id()) {
            flash('error', 'You cannot delete your own account.');
            redirect('users');
            return;
        }

        $db   = getDB();
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        flash('success', 'User deleted.');
        redirect('users');
    }

    public function profile() {
        $this->requireAuth();
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([Auth::id()]);
        $user  = $stmt->fetch();
        $title = 'My Profile';
        $this->view('users/profile', compact('user', 'title'));
    }

    public function updateProfile() {
        $this->requireAuth();
        verifyCsrf();

        $db       = getDB();
        $name     = $this->post('name');
        $email    = $this->post('email');
        $password = $_POST['password']         ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';
        $errors   = [];

        if (strlen($name) < 2)
            $errors[] = 'Name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors[] = 'Enter a valid email address.';
        if (!empty($password) && strlen($password) < 8)
            $errors[] = 'New password must be at least 8 characters.';
        if (!empty($password) && $password !== $confirm)
            $errors[] = 'Passwords do not match.';

        // Check email unique
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
        $stmt->execute([strtolower($email), Auth::id()]);
        if ($stmt->fetch()) $errors[] = 'That email is already used by another account.';

        if ($errors) {
            flash('error', implode('<br>', $errors));
            redirect('profile');
            return;
        }

        if (!empty($password)) {
            $stmt = $db->prepare(
                "UPDATE users SET name=?, email=?, password=?, updated_at=NOW() WHERE id=?"
            );
            $stmt->execute([
                $name, strtolower($email),
                password_hash($password, PASSWORD_DEFAULT),
                Auth::id()
            ]);
        } else {
            $stmt = $db->prepare(
                "UPDATE users SET name=?, email=?, updated_at=NOW() WHERE id=?"
            );
            $stmt->execute([$name, strtolower($email), Auth::id()]);
        }

        // Update session
        $_SESSION['user']['name']  = $name;
        $_SESSION['user']['email'] = strtolower($email);

        flash('success', 'Profile updated successfully.');
        redirect('profile');
    }
}