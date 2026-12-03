<?php

class LegalCase extends Model {
    protected string $table   = 'legal_cases';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT lc.*,
                c.name  AS client_name,
                u.name  AS assigned_name,
                COUNT(DISTINCT d.id) AS document_count,
                COUNT(DISTINCT b.id) AS invoice_count,
                SUM(b.amount)        AS total_billed
            FROM legal_cases lc
            LEFT JOIN legal_clients  c ON c.id = lc.client_id
            LEFT JOIN users          u ON u.id = lc.assigned_to
            LEFT JOIN legal_documents d ON d.case_id = lc.id
            LEFT JOIN legal_billing  b ON b.case_id = lc.id
            GROUP BY lc.id
            ORDER BY lc.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithRelations($id) {
        $stmt = $this->db->prepare("
            SELECT lc.*,
                c.name  AS client_name,
                c.email AS client_email,
                c.phone AS client_phone,
                u.name  AS assigned_name
            FROM legal_cases lc
            LEFT JOIN legal_clients c ON c.id = lc.client_id
            LEFT JOIN users         u ON u.id = lc.assigned_to
            WHERE lc.id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'open')            AS open,
                SUM(status = 'in_progress')     AS in_progress,
                SUM(status = 'closed')          AS closed,
                SUM(status = 'won')             AS won,
                SUM(status = 'lost')            AS lost,
                SUM(status = 'pending')         AS pending,
                SUM(court_date = CURDATE())     AS today_hearings,
                SUM(court_date >= CURDATE()
                    AND court_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                    AND status NOT IN ('closed','won','lost')) AS upcoming_hearings
            FROM legal_cases
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getDocuments($caseId) {
        $stmt = $this->db->prepare("
            SELECT d.*, u.name AS uploaded_by
            FROM legal_documents d
            LEFT JOIN users u ON u.id = d.created_by
            WHERE d.case_id = ?
            ORDER BY d.created_at DESC
        ");
        $stmt->execute([$caseId]);
        return $stmt->fetchAll();
    }

    public function getBilling($caseId) {
        $stmt = $this->db->prepare("
            SELECT * FROM legal_billing
            WHERE case_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$caseId]);
        return $stmt->fetchAll();
    }

    public function getUpcomingHearings() {
        $stmt = $this->db->prepare("
            SELECT lc.*, c.name AS client_name
            FROM legal_cases lc
            LEFT JOIN legal_clients c ON c.id = lc.client_id
            WHERE lc.court_date >= CURDATE()
                AND lc.court_date <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)
                AND lc.status NOT IN ('closed','won','lost','settled')
            ORDER BY lc.court_date ASC
            LIMIT 10
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}