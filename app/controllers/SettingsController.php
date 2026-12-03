<?php

class SettingsController extends Controller {

    public function index() {
        $this->requireAdmin();
        $db       = getDB();
        $rows     = $db->query("SELECT key_name, value FROM settings")->fetchAll();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['key_name']] = $row['value'];
        }
        $title = 'Settings';
        $this->view('settings/index', compact('settings', 'title'));
    }

    public function update() {
        $this->requireAdmin();
        verifyCsrf();

        $db = getDB();

        $fields = [
            'app_name', 'app_tagline', 'timezone', 'date_format',
            'allow_register', 'mail_from', 'mail_name',
            'company_name', 'company_tagline', 'company_email',
            'company_phone', 'company_address',
            'mail_enabled', 'mail_driver', 'mail_host', 'mail_port',
            'mail_encryption', 'mail_username', 'mail_password',
            'mail_from_name', 'mail_from_email',
        ];

        $stmt = $db->prepare(
            "UPDATE settings SET value = ?, updated_at = NOW() WHERE key_name = ?"
        );

        foreach ($fields as $field) {
            $value = $this->post($field, '');
            $stmt->execute([$value, $field]);
        }

        // Handle logo upload
        if (!empty($_FILES['company_logo']['name']) &&
            $_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {

            $file      = $_FILES['company_logo'];
            $allowed   = ['image/jpeg','image/png','image/webp','image/gif','image/svg+xml'];
            $exts      = ['jpg','jpeg','png','webp','gif','svg'];
            $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $mime      = mime_content_type($file['tmp_name']);
            $uploadDir = PUB_PATH . '/uploads/logos/';

            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            if (in_array($ext, $exts) && in_array($mime, $allowed) &&
                $file['size'] < 2 * 1024 * 1024) {

                // Delete old logo
                $oldLogo = $db->query(
                    "SELECT value FROM settings WHERE key_name = 'company_logo'"
                )->fetchColumn();
                if ($oldLogo && file_exists(PUB_PATH . '/uploads/logos/' . $oldLogo)) {
                    unlink(PUB_PATH . '/uploads/logos/' . $oldLogo);
                }

                $filename = 'logo_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $stmt->execute([$filename, 'company_logo']);
                }
            }
        }

        flash('success', 'Settings saved successfully.');
        redirect('settings');
    }


    public function testEmail() {
        $this->requireAdmin();

        $email = sanitize($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json(['success' => false, 'message' => 'Invalid email address.']);
            return;
        }

        $sent = Mailer::send(
            $email,
            'Test Recipient',
            'Nexora — Test Email',
            '<h2 style="color:#4F46E5">✅ Email is working!</h2>
            <p>This is a test email from your Nexora platform.</p>
            <p>Your SMTP configuration is set up correctly.</p>
            <p style="color:#9CA3AF; font-size:13px">Sent from: ' . APP_URL . '</p>'
        );

        // error_log($sent);

        if ($sent) {
            $this->json(['success' => true, 'message' => 'Test email sent successfully! Check your inbox.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to send. Check your SMTP settings and make sure email is enabled.']);
        }
    }









}