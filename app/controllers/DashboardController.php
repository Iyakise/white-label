<?php

class DashboardController extends Controller {

    public function index() {
        $this->requireAuth();

        $db     = getDB();
        $active = ModuleLoader::getActive();

        $stats          = [];
        $recentItems    = [];
        $recentActivity = [];

        if ($active === 'construction') {

            $stmt = $db->query("
                SELECT
                    COUNT(*)                        AS total,
                    SUM(status = 'active')          AS active,
                    SUM(status = 'completed')       AS completed,
                    SUM(status = 'on_hold')         AS on_hold,
                    SUM(end_date < CURDATE()
                        AND status NOT IN ('completed','cancelled')) AS overdue
                FROM projects
            ");
            $stats = $stmt->fetch();

            $stmt = $db->query("
                SELECT p.*, c.name AS client_name,
                       COUNT(t.id) AS total_tasks,
                       SUM(t.status = 'done') AS done_tasks
                FROM projects p
                LEFT JOIN clients c ON c.id = p.client_id
                LEFT JOIN tasks   t ON t.project_id = p.id
                GROUP BY p.id
                ORDER BY p.created_at DESC
                LIMIT 5
            ");
            $recentItems = $stmt->fetchAll();

        } elseif ($active === 'healthcare') {

            $stmt = $db->query("
                SELECT
                    COUNT(*)               AS total,
                    SUM(is_active = 1)     AS active,
                    SUM(gender = 'male')   AS male,
                    SUM(gender = 'female') AS female
                FROM patients
            ");
            $stats = $stmt->fetch();

            $stmt = $db->query("
                SELECT *,
                    CONCAT(first_name,' ',last_name) AS full_name,
                    TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) AS age
                FROM patients
                ORDER BY created_at DESC
                LIMIT 5
            ");
            $recentItems = $stmt->fetchAll();
        } elseif ($active === 'realestate') {

            $stmt = $db->query("
                SELECT
                    COUNT(*)                    AS total,
                    SUM(status = 'available')   AS available,
                    SUM(status = 'sold')        AS sold,
                    SUM(status = 'under_offer') AS under_offer
                FROM re_properties
            ");
            $stats = $stmt->fetch();

            $stmt = $db->query("
                SELECT p.*, a.name AS agent_name
                FROM re_properties p
                LEFT JOIN re_agents a ON a.id = p.agent_id
                ORDER BY p.created_at DESC LIMIT 5
            ");
            $recentItems = $stmt->fetchAll();
        } elseif ($active === 'legal') {

            $stmt = $db->query("
                SELECT
                    COUNT(*)                    AS total,
                    SUM(status = 'open')        AS open,
                    SUM(status = 'in_progress') AS in_progress,
                    SUM(status = 'won')         AS won,
                    SUM(court_date >= CURDATE()
                        AND court_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                        AND status NOT IN ('closed','won','lost')) AS upcoming
                FROM legal_cases
            ");
            $stats = $stmt->fetch();

            $stmt = $db->query("
                SELECT lc.*, c.name AS client_name
                FROM legal_cases lc
                LEFT JOIN legal_clients c ON c.id = lc.client_id
                ORDER BY lc.created_at DESC LIMIT 5
            ");
            $recentItems = $stmt->fetchAll();
        }
        

        // Recent activity — shared across all modules
        $stmt = $db->query("
            SELECT a.*, u.name AS user_name
            FROM audit_logs a
            LEFT JOIN users u ON u.id = a.user_id
            ORDER BY a.created_at DESC
            LIMIT 8
        ");
        $recentActivity = $stmt->fetchAll();

        $title = 'Dashboard';
        $this->view('dashboard/index', compact(
            'title', 'stats', 'recentItems', 'recentActivity', 'active'
        ));
    }
}