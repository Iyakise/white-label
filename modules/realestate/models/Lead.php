<?php

class Lead extends Model {
    protected string $table   = 're_leads';
    protected string $primary = 'id';

    public function allWithAgent() {
        $stmt = $this->db->prepare("
            SELECT l.*, a.name AS agent_name
            FROM re_leads l
            LEFT JOIN re_agents a ON a.id = l.agent_id
            ORDER BY l.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                       AS total,
                SUM(status = 'new')            AS new_leads,
                SUM(status = 'qualified')      AS qualified,
                SUM(status = 'negotiating')    AS negotiating,
                SUM(status = 'closed')         AS closed,
                SUM(status = 'lost')           AS lost
            FROM re_leads
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getViewings($leadId) {
        $stmt = $this->db->prepare("
            SELECT v.*,
                p.title AS property_title,
                a.name  AS agent_name
            FROM re_viewings v
            LEFT JOIN re_properties p ON p.id = v.property_id
            LEFT JOIN re_agents     a ON a.id = v.agent_id
            WHERE v.lead_id = ?
            ORDER BY v.viewing_date DESC
        ");
        $stmt->execute([$leadId]);
        return $stmt->fetchAll();
    }
}