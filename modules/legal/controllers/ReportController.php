<?php

class ReportController extends Controller {

    public function index() {
        $this->requireAuth();
        $db = getDB();

        $caseStats = $db->query("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'open')            AS open,
                SUM(status = 'in_progress')     AS in_progress,
                SUM(status = 'closed')          AS closed,
                SUM(status = 'won')             AS won,
                SUM(status = 'lost')            AS lost,
                SUM(status = 'settled')         AS settled,
                SUM(court_date >= CURDATE()
                    AND court_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                    AND status NOT IN ('closed','won','lost')) AS upcoming
            FROM legal_cases
        ")->fetch();

        $billingStats = $db->query("
            SELECT
                COUNT(*)            AS total,
                SUM(amount)         AS total_billed,
                SUM(paid_amount)    AS total_paid,
                SUM(amount - paid_amount) AS outstanding,
                SUM(status='paid')  AS paid_count,
                SUM(status='overdue') AS overdue_count
            FROM legal_billing
        ")->fetch();

        $clientStats = $db->query("
            SELECT COUNT(*) AS total,
                SUM(is_active=1) AS active,
                SUM(client_type='individual') AS individuals,
                SUM(client_type='company') AS companies
            FROM legal_clients
        ")->fetch();

        $recentCases = $db->query("
            SELECT lc.*, c.name AS client_name
            FROM legal_cases lc
            LEFT JOIN legal_clients c ON c.id = lc.client_id
            ORDER BY lc.created_at DESC LIMIT 5
        ")->fetchAll();

        $upcomingHearings = $db->query("
            SELECT lc.*, c.name AS client_name
            FROM legal_cases lc
            LEFT JOIN legal_clients c ON c.id = lc.client_id
            WHERE lc.court_date >= CURDATE()
                AND lc.court_date <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)
                AND lc.status NOT IN ('closed','won','lost','settled')
            ORDER BY lc.court_date ASC LIMIT 8
        ")->fetchAll();

        $title = 'Reports';
        $this->view('reports/index', compact(
            'caseStats', 'billingStats', 'clientStats',
            'recentCases', 'upcomingHearings', 'title'
        ));
    }
}