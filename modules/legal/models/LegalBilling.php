<?php

class LegalBilling extends Model {
    protected string $table   = 'legal_billing';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT b.*,
                lc.title AS case_title,
                c.name   AS client_name
            FROM legal_billing b
            LEFT JOIN legal_cases   lc ON lc.id = b.case_id
            LEFT JOIN legal_clients c  ON c.id  = b.client_id
            ORDER BY b.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                    AS total,
                SUM(amount)                 AS total_billed,
                SUM(paid_amount)            AS total_paid,
                SUM(amount - paid_amount)   AS total_outstanding,
                SUM(status = 'paid')        AS paid_count,
                SUM(status = 'overdue')     AS overdue_count,
                SUM(status = 'draft')       AS draft_count
            FROM legal_billing
        ");
        $stmt->execute();
        return $stmt->fetch();
    }
}