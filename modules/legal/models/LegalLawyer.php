<?php

class LegalLawyer extends Model {
    protected string $table   = 'legal_lawyers';
    protected string $primary = 'id';

    public function withCaseCount() {
        $stmt = $this->db->prepare("
            SELECT l.*,
                COUNT(DISTINCT c.id)                AS case_count,
                SUM(c.status = 'open')              AS open_cases,
                SUM(c.status = 'won')               AS won_cases
            FROM legal_lawyers l
            LEFT JOIN legal_cases c ON c.lawyer_id = l.id
            GROUP BY l.id
            ORDER BY l.name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCases($lawyerId) {
        $stmt = $this->db->prepare("
            SELECT lc.*, c.name AS client_name
            FROM legal_cases lc
            LEFT JOIN legal_clients c ON c.id = lc.client_id
            WHERE lc.lawyer_id = ?
            ORDER BY lc.created_at DESC
        ");
        $stmt->execute([$lawyerId]);
        return $stmt->fetchAll();
    }
}