<?php

class Project extends Model {

    protected string $table   = 'projects';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT p.*,
                   c.name  AS client_name,
                   s.name  AS site_name,
                   u.name  AS created_by_name,
                   COUNT(t.id)                          AS total_tasks,
                   SUM(t.status = 'done')               AS done_tasks
            FROM projects p
            LEFT JOIN clients c ON c.id = p.client_id
            LEFT JOIN sites   s ON s.id = p.site_id
            LEFT JOIN users   u ON u.id = p.created_by
            LEFT JOIN tasks   t ON t.project_id = p.id
            GROUP BY p.id
            ORDER BY p.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithRelations($id) {
        $stmt = $this->db->prepare("
            SELECT p.*,
                   c.name  AS client_name,
                   s.name  AS site_name,
                   u.name  AS created_by_name
            FROM projects p
            LEFT JOIN clients c ON c.id = p.client_id
            LEFT JOIN sites   s ON s.id = p.site_id
            LEFT JOIN users   u ON u.id = p.created_by
            WHERE p.id = ?
            LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                            AS total,
                SUM(status = 'active')              AS active,
                SUM(status = 'completed')           AS completed,
                SUM(status = 'on_hold')             AS on_hold,
                SUM(status = 'planning')            AS planning,
                SUM(end_date < CURDATE()
                    AND status NOT IN ('completed','cancelled')) AS overdue
            FROM projects
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getTasks($projectId) {
        $stmt = $this->db->prepare("
            SELECT t.*, u.name AS assigned_name
            FROM tasks t
            LEFT JOIN users u ON u.id = t.assigned_to
            WHERE t.project_id = ?
            ORDER BY t.created_at DESC
        ");
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }
}