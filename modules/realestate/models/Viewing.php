<?php

class Viewing extends Model {
    protected string $table   = 're_viewings';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT v.*,
                p.title AS property_title,
                l.name  AS lead_name,
                a.name  AS agent_name
            FROM re_viewings v
            LEFT JOIN re_properties p ON p.id = v.property_id
            LEFT JOIN re_leads      l ON l.id = v.lead_id
            LEFT JOIN re_agents     a ON a.id = v.agent_id
            ORDER BY v.viewing_date DESC, v.viewing_time DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithRelations($id) {
        $stmt = $this->db->prepare("
            SELECT v.*,
                p.title AS property_title,
                l.name  AS lead_name,
                a.name  AS agent_name
            FROM re_viewings v
            LEFT JOIN re_properties p ON p.id = v.property_id
            LEFT JOIN re_leads      l ON l.id = v.lead_id
            LEFT JOIN re_agents     a ON a.id = v.agent_id
            WHERE v.id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                          AS total,
                SUM(status = 'scheduled')         AS scheduled,
                SUM(status = 'completed')         AS completed,
                SUM(status = 'cancelled')         AS cancelled,
                SUM(viewing_date = CURDATE())     AS today
            FROM re_viewings
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getToday() {
        $stmt = $this->db->prepare("
            SELECT v.*,
                p.title AS property_title,
                l.name  AS lead_name,
                a.name  AS agent_name
            FROM re_viewings v
            LEFT JOIN re_properties p ON p.id = v.property_id
            LEFT JOIN re_leads      l ON l.id = v.lead_id
            LEFT JOIN re_agents     a ON a.id = v.agent_id
            WHERE v.viewing_date = CURDATE()
            ORDER BY v.viewing_time ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}