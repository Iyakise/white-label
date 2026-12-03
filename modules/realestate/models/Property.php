<?php

class Property extends Model {
    protected string $table   = 're_properties';
    protected string $primary = 'id';

    public function allWithAgent() {
        $stmt = $this->db->prepare("
            SELECT p.*, a.name AS agent_name
            FROM re_properties p
            LEFT JOIN re_agents a ON a.id = p.agent_id
            ORDER BY p.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithAgent($id) {
        $stmt = $this->db->prepare("
            SELECT p.*, a.name AS agent_name
            FROM re_properties p
            LEFT JOIN re_agents a ON a.id = p.agent_id
            WHERE p.id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                          AS total,
                SUM(status = 'available')         AS available,
                SUM(status = 'sold')              AS sold,
                SUM(status = 'under_offer')       AS under_offer,
                SUM(status = 'rented')            AS rented,
                SUM(listing_type = 'sale')        AS for_sale,
                SUM(listing_type = 'rent')        AS for_rent,
                AVG(price)                        AS avg_price,
                SUM(price)                        AS total_value
            FROM re_properties
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getViewings($propertyId) {
        $stmt = $this->db->prepare("
            SELECT v.*,
                l.name AS lead_name,
                a.name AS agent_name
            FROM re_viewings v
            LEFT JOIN re_leads  l ON l.id = v.lead_id
            LEFT JOIN re_agents a ON a.id = v.agent_id
            WHERE v.property_id = ?
            ORDER BY v.viewing_date DESC, v.viewing_time DESC
        ");
        $stmt->execute([$propertyId]);
        return $stmt->fetchAll();
    }
}