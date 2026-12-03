<?php

class AuditLogController extends Controller {

    public function index() {
        $this->requireAdmin();

        $db   = getDB();
        $page = max(1, (int)($this->get('page', 1)));
        $per  = 25;
        $offset = ($page - 1) * $per;

        // Filters
        $action = $this->get('action', '');
        $search = $this->get('search', '');

        $where  = [];
        $params = [];

        if ($action) {
            $where[]  = 'a.action = ?';
            $params[] = $action;
        }
        if ($search) {
            $where[]  = '(u.name LIKE ? OR a.description LIKE ? OR a.ip_address LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Total count
        $countStmt = $db->prepare(
            "SELECT COUNT(*) FROM audit_logs a
             LEFT JOIN users u ON u.id = a.user_id
             $whereClause"
        );
        $countStmt->execute($params);
        $total     = (int) $countStmt->fetchColumn();
        $lastPage  = (int) ceil($total / $per);

        // Logs
        $stmt = $db->prepare(
            "SELECT a.*, u.name AS user_name, u.email AS user_email
             FROM audit_logs a
             LEFT JOIN users u ON u.id = a.user_id
             $whereClause
             ORDER BY a.created_at DESC
             LIMIT $per OFFSET $offset"
        );
        $stmt->execute($params);
        $logs = $stmt->fetchAll();

        // Distinct actions for filter
        $actions = $db->query(
            "SELECT DISTINCT action FROM audit_logs ORDER BY action ASC"
        )->fetchAll(PDO::FETCH_COLUMN);

        $title = 'Audit Log';
        $this->view('audit-log/index', compact(
            'logs', 'actions', 'total', 'page',
            'lastPage', 'per', 'action', 'search', 'title'
        ));
    }
}