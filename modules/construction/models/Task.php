<?php

class Task extends Model {

    protected string $table   = 'tasks';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT t.*,
                   p.name AS project_name,
                   u.name AS assigned_name
            FROM tasks t
            LEFT JOIN projects p ON p.id = t.project_id
            LEFT JOIN users    u ON u.id = t.assigned_to
            ORDER BY t.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                        AS total,
                SUM(status = 'todo')            AS todo,
                SUM(status = 'in_progress')     AS in_progress,
                SUM(status = 'done')            AS done,
                SUM(status = 'blocked')         AS blocked,
                SUM(due_date < CURDATE()
                    AND status != 'done')       AS overdue
            FROM tasks
        ");
        $stmt->execute();
        return $stmt->fetch();
    }
}