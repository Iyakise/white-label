<?php

class EnquiryController extends Controller {

    public function index() {
        $this->requireAuth();
        $db   = getDB();
        $stmt = $db->query("
            SELECT e.*, p.title AS property_title
            FROM re_enquiries e
            LEFT JOIN re_properties p ON p.id = e.property_id
            ORDER BY e.created_at DESC
        ");
        $enquiries = $stmt->fetchAll();
        $unread    = array_filter($enquiries, fn($e) => !$e['is_read']);
        $title     = 'Enquiries';
        $this->view('enquiries/index', compact('enquiries', 'title'));
    }

    public function markRead($id) {
        $this->requireAuth();
        verifyCsrf();
        $db = getDB();
        $db->prepare("UPDATE re_enquiries SET is_read = 1 WHERE id = ?")->execute([$id]);
        flash('success', 'Marked as read.');
        redirect('enquiries');
    }

    public function delete($id) {
        $this->requireAuth();
        verifyCsrf();
        $db = getDB();
        $db->prepare("DELETE FROM re_enquiries WHERE id = ?")->execute([$id]);
        flash('success', 'Enquiry deleted.');
        redirect('enquiries');
    }
}