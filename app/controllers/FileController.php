<?php

class FileController extends Controller {

    public function upload() {
        $this->requireAuth();
        verifyCsrf();

        $module = $this->post('module', 'misc');
        $refId  = $this->post('ref_id');
        $back   = $this->post('back', 'dashboard');

        if (empty($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
            flash('error', 'Please select a file to upload.');
            redirect($back);
            return;
        }

        $uploader = new Uploader($module);
        $result   = $uploader->upload($_FILES['file']);

        if (!$result['success']) {
            flash('error', $result['error']);
            redirect($back);
            return;
        }

        // Save to DB
        $db   = getDB();
        $stmt = $db->prepare(
            "INSERT INTO files (user_id, module, ref_id, filename, original, mimetype, size, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        $stmt->execute([
            Auth::id(),
            $module,
            $refId ?: null,
            $result['filename'],
            $result['original'],
            $result['mimetype'],
            $result['size'],
        ]);

        flash('success', 'File uploaded successfully.');
        redirect($back);
    }

    public function download($id) {
        $this->requireAuth();

        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM files WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $file = $stmt->fetch();

        if (!$file) {
            flash('error', 'File not found.');
            redirect('dashboard');
            return;
        }

        $path = PUB_PATH . '/uploads/' . $file['module'] . '/' . $file['filename'];

        if (!file_exists($path)) {
            flash('error', 'File no longer exists on the server.');
            redirect('dashboard');
            return;
        }

        // Log download
        $db->prepare(
            "INSERT INTO audit_logs (user_id, action, description, ip_address, created_at)
             VALUES (?, 'download', ?, ?, NOW())"
        )->execute([
            Auth::id(),
            'Downloaded file: ' . $file['original'],
            $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
        ]);

        header('Content-Type: '        . $file['mimetype']);
        header('Content-Disposition: attachment; filename="' . $file['original'] . '"');
        header('Content-Length: '      . $file['size']);
        header('Cache-Control: private, no-cache');
        readfile($path);
        exit;
    }

    public function delete($id) {
        $this->requireAuth();
        verifyCsrf();

        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM files WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $file = $stmt->fetch();

        if (!$file) {
            flash('error', 'File not found.');
            redirect('dashboard');
            return;
        }

        // Only owner or admin can delete
        if ($file['user_id'] !== Auth::id() && !isAdmin()) {
            flash('error', 'You do not have permission to delete this file.');
            redirect('dashboard');
            return;
        }

        // Delete from disk
        Uploader::delete($file['module'], $file['filename']);

        // Delete from DB
        $db->prepare("DELETE FROM files WHERE id = ?")->execute([$id]);

        flash('success', 'File deleted.');

        $back = $_POST['back'] ?? 'dashboard';
        redirect($back);
    }
}