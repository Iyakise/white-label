<?php

class ReportController extends Controller {

    public function index() {
        $this->requireAuth();
        $db = getDB();

        $propertyStats = $db->query("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'available')       AS available,
                SUM(status = 'sold')            AS sold,
                SUM(status = 'rented')          AS rented,
                SUM(status = 'under_offer')     AS under_offer,
                SUM(listing_type = 'sale')      AS for_sale,
                SUM(listing_type = 'rent')      AS for_rent,
                AVG(price)                      AS avg_price,
                SUM(price)                      AS total_value
            FROM re_properties
        ")->fetch();

        $leadStats = $db->query("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'new')             AS new_leads,
                SUM(status = 'qualified')       AS qualified,
                SUM(status = 'closed')          AS closed,
                SUM(status = 'lost')            AS lost,
                SUM(interest = 'buying')        AS buyers,
                SUM(interest = 'renting')       AS renters
            FROM re_leads
        ")->fetch();

        $viewingStats = $db->query("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'completed')       AS completed,
                SUM(status = 'scheduled')       AS scheduled,
                SUM(status = 'cancelled')       AS cancelled
            FROM re_viewings
        ")->fetch();

        $recentProperties = $db->query("
            SELECT p.*, a.name AS agent_name
            FROM re_properties p
            LEFT JOIN re_agents a ON a.id = p.agent_id
            ORDER BY p.created_at DESC LIMIT 5
        ")->fetchAll();

        $topAgents = $db->query("
            SELECT a.*,
                COUNT(DISTINCT p.id) AS property_count,
                COUNT(DISTINCT l.id) AS lead_count
            FROM re_agents a
            LEFT JOIN re_properties p ON p.agent_id = a.id
            LEFT JOIN re_leads      l ON l.agent_id = a.id
            GROUP BY a.id
            ORDER BY property_count DESC
            LIMIT 5
        ")->fetchAll();

        $title = 'Reports';
        $this->view('reports/index', compact(
            'propertyStats', 'leadStats', 'viewingStats',
            'recentProperties', 'topAgents', 'title'
        ));
    }
}