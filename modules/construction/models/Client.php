<?php

class Client extends Model {
    protected string $table   = 'clients';
    protected string $primary = 'id';

    public function withProjectCount() {
        $stmt = $this->db->prepare("
            SELECT c.*, COUNT(p.id) AS project_count
            FROM clients c
            LEFT JOIN projects p ON p.client_id = c.id
            GROUP BY c.id
            ORDER BY c.name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}