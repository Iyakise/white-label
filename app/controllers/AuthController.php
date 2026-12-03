<?php

class AuthController extends Controller {

    public function showLogin() {
        if (Auth::check()) redirect('dashboard');
        $title = 'Login';
        $this->view('auth/login', compact('title'));
    }

    public function login() {
        verifyCsrf();

        $email    = $this->post('email');
        $password = $_POST['password'] ?? '';

        if (Auth::attempt($email, $password)) {
            redirect('dashboard');
        } else {
            flash('error', 'Invalid email or password. Please try again.');
            redirect('login');
        }
    }

    public function logout() {
        Auth::logout();
    }

    public function showForgot() {
        if (Auth::check()) redirect('dashboard');
        $title = 'Forgot password';
        $this->view('auth/forgot-password', compact('title'));
    }

    public function forgot() {
        verifyCsrf();

        $email = strtolower(trim($this->post('email')));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('forgot-password');
            return;
        }

        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT id, name FROM users WHERE email = ? AND is_active = 1 LIMIT 1"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Always show success message even if email not found
        // This prevents user enumeration attacks
        if (!$user) {
            flash('success', 'If that email exists in our system, a reset link has been sent.');
            redirect('forgot-password');
            return;
        }

        // Generate secure token
        $token     = bin2hex(random_bytes(32));
        // $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Delete any existing tokens for this email
        $db->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);

        // Insert new token
        // Let MySQL calculate expiry to avoid PHP/MySQL timezone mismatch
        $db->prepare(
            "INSERT INTO password_resets (email, token, expires_at, created_at)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR), NOW())"
        )->execute([$email, $token]);

        // Build reset link
        $resetLink = APP_URL . '/reset-password?token=' . $token;

        // Get company name from settings
        $settings = $db->query(
            "SELECT key_name, value FROM settings
             WHERE key_name IN ('company_name','app_name')"
        )->fetchAll();
        $s = [];
        foreach ($settings as $row) $s[$row['key_name']] = $row['value'];
        $companyName = $s['company_name'] ?? $s['app_name'] ?? 'Nexora';

        // Send email
        $sent = sendMail(
            $email,
            $user['name'],
            'Reset your password — ' . $companyName,
            '<h2 style="color:#111827;margin-bottom:8px">Password reset request</h2>
             <p>Hi <strong>' . htmlspecialchars($user['name']) . '</strong>,</p>
             <p>We received a request to reset your password. Click the button below
                to choose a new password. This link expires in <strong>1 hour</strong>.</p>
             <div style="text-align:center;margin:2rem 0">
               <a href="' . $resetLink . '"
                  style="background:#4F46E5;color:#fff;padding:12px 28px;
                         border-radius:8px;text-decoration:none;font-size:15px;
                         font-weight:600;display:inline-block">
                  Reset my password
               </a>
             </div>
             <p style="color:#9CA3AF;font-size:13px">
               If you did not request a password reset, you can safely ignore this email.
               Your password will not change.<br><br>
               Or copy this link into your browser:<br>
               <a href="' . $resetLink . '" style="color:#4F46E5;word-break:break-all">'
               . $resetLink . '</a>
             </p>'
        );

        if ($sent) {
            flash('success', 'A password reset link has been sent to ' . $email . '. Check your inbox.');
        } else {
            // Email not configured — show the link directly for admin use
            flash('info', 'Email is not configured. Use this link to reset: <a href="'
                . $resetLink . '">' . $resetLink . '</a>');
        }

        redirect('forgot-password');
    }

    public function showReset() {
        $token = $_GET['token'] ?? '';
        if (!$token) { redirect('login'); return; }

        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT * FROM password_resets
             WHERE token = ? AND used = 0 AND expires_at > NOW()
             LIMIT 1"
        );
        $stmt->execute([$token]);
        $reset = $stmt->fetch();

        if (!$reset) {
            flash('error', 'This reset link is invalid or has expired. Please request a new one.');
            redirect('forgot-password');
            return;
        }

        $title = 'Reset password';
        $this->view('auth/reset-password', compact('token', 'title'));
    }

    public function resetPassword() {
        verifyCsrf();

        $token    = $this->post('token');
        $password = $_POST['password']         ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        if (strlen($password) < 8) {
            flash('error', 'Password must be at least 8 characters.');
            redirect('reset-password?token=' . $token);
            return;
        }

        if ($password !== $confirm) {
            flash('error', 'Passwords do not match.');
            redirect('reset-password?token=' . $token);
            return;
        }

        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT * FROM password_resets
             WHERE token = ? AND used = 0 AND expires_at > NOW()
             LIMIT 1"
        );
        $stmt->execute([$token]);
        $reset = $stmt->fetch();

        if (!$reset) {
            flash('error', 'This reset link is invalid or has expired.');
            redirect('forgot-password');
            return;
        }

        // Update the password
        $db->prepare(
            "UPDATE users SET password = ?, updated_at = NOW() WHERE email = ?"
        )->execute([
            password_hash($password, PASSWORD_DEFAULT),
            $reset['email']
        ]);

        // Mark token as used
        $db->prepare(
            "UPDATE password_resets SET used = 1 WHERE token = ?"
        )->execute([$token]);

        flash('success', 'Your password has been reset successfully. You can now log in.');
        redirect('login');
    }
}