<?php

class LegalDocument extends Model {
    protected string $table   = 'legal_documents';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT d.*,
                lc.title AS case_title,
                c.name   AS client_name,
                u.name   AS uploaded_by
            FROM legal_documents d
            LEFT JOIN legal_cases   lc ON lc.id = d.case_id
            LEFT JOIN legal_clients c  ON c.id  = d.client_id
            LEFT JOIN users         u  ON u.id  = d.created_by
            ORDER BY d.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}