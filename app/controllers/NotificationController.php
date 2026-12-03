<?php

class NotificationController extends Controller {

    public function index() {
        $this->requireAuth();
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT * FROM notifications WHERE user_id = ?
             ORDER BY created_at DESC LIMIT 50"
        );
        $stmt->execute([Auth::id()]);
        $notifications = $stmt->fetchAll();

        // Mark all as read when page is visited
        $db->prepare(
            "UPDATE notifications SET is_read = 1 WHERE user_id = ?"
        )->execute([Auth::id()]);

        $title = 'Notifications';
        $this->view('notifications/index', compact('notifications', 'title'));
    }

    public function read($id) {
        $this->requireAuth();
        $db   = getDB();
        $stmt = $db->prepare(
            "SELECT * FROM notifications WHERE id = ? AND user_id = ? LIMIT 1"
        );
        $stmt->execute([$id, Auth::id()]);
        $notif = $stmt->fetch();

        if ($notif) {
            $db->prepare(
                "UPDATE notifications SET is_read = 1 WHERE id = ?"
            )->execute([$id]);

            if ($notif['link']) {
                redirect($notif['link']);
                return;
            }
        }

        redirect('notifications');
    }

    public function markAllRead() {
        $this->requireAuth();
        $db = getDB();
        $db->prepare(
            "UPDATE notifications SET is_read = 1 WHERE user_id = ?"
        )->execute([Auth::id()]);

        flash('success', 'All notifications marked as read.');
        redirect('notifications');
    }
}