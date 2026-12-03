<?php

class ReportController extends Controller {

    public function index() {
        $this->requireAuth();
        $db = getDB();

        $projectStats = $db->query("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'active')          AS active,
                SUM(status = 'completed')       AS completed,
                SUM(status = 'on_hold')         AS on_hold,
                SUM(status = 'planning')        AS planning,
                SUM(budget)                     AS total_budget,
                SUM(spent)                      AS total_spent
            FROM projects
        ")->fetch();

        $taskStats = $db->query("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'done')            AS done,
                SUM(status = 'in_progress')     AS in_progress,
                SUM(status = 'blocked')         AS blocked,
                SUM(due_date < CURDATE()
                    AND status != 'done')       AS overdue
            FROM tasks
        ")->fetch();

        $recentProjects = $db->query("
            SELECT p.*, c.name AS client_name
            FROM projects p
            LEFT JOIN clients c ON c.id = p.client_id
            ORDER BY p.created_at DESC
            LIMIT 5
        ")->fetchAll();

        $title = 'Reports';
        $this->view('reports/index', compact(
            'projectStats', 'taskStats', 'recentProjects', 'title'
        ));
    }
}