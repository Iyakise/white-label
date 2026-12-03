<?php

class LegalClient extends Model {
    protected string $table   = 'legal_clients';
    protected string $primary = 'id';

    public function withCaseCount() {
        $stmt = $this->db->prepare("
            SELECT c.*,
                COUNT(lc.id)                AS case_count,
                SUM(lc.status = 'open')     AS open_cases,
                SUM(lc.status = 'closed')   AS closed_cases
            FROM legal_clients c
            LEFT JOIN legal_cases lc ON lc.client_id = c.id
            GROUP BY c.id
            ORDER BY c.name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                        AS total,
                SUM(is_active = 1)              AS active,
                SUM(client_type = 'individual') AS individuals,
                SUM(client_type = 'company')    AS companies
            FROM legal_clients
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getCases($clientId) {
        $stmt = $this->db->prepare("
            SELECT lc.*, u.name AS assigned_name
            FROM legal_cases lc
            LEFT JOIN users u ON u.id = lc.assigned_to
            WHERE lc.client_id = ?
            ORDER BY lc.created_at DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }
}