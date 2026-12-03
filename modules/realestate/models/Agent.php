<?php

class Agent extends Model {
    protected string $table   = 're_agents';
    protected string $primary = 'id';

    public function withCounts() {
        $stmt = $this->db->prepare("
            SELECT a.*,
                COUNT(DISTINCT p.id) AS property_count,
                COUNT(DISTINCT l.id) AS lead_count,
                COUNT(DISTINCT v.id) AS viewing_count
            FROM re_agents a
            LEFT JOIN re_properties p ON p.agent_id = a.id
            LEFT JOIN re_leads      l ON l.agent_id = a.id
            LEFT JOIN re_viewings   v ON v.agent_id = a.id
            GROUP BY a.id
            ORDER BY a.name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}