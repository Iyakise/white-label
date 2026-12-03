<?php

class Model {

    protected string $table  = '';
    protected string $primary = 'id';
    protected PDO    $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function all($orderBy = 'created_at', $dir = 'DESC') {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$dir}"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primary} = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function where($column, $value, $operator = '=') {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} {$operator} ?"
        );
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public function first($column, $value) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1"
        );
        $stmt->execute([$value]);
        return $stmt->fetch();
    }

    public function create(array $data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $cols   = implode(', ', array_keys($data));
        $places = implode(', ', array_fill(0, count($data), '?'));

        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} ({$cols}) VALUES ({$places})"
        );
        $stmt->execute(array_values($data));
        return $this->db->lastInsertId();
    }

    public function update($id, array $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');

        $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
        $vals = array_values($data);
        $vals[] = $id;

        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET {$sets} WHERE {$this->primary} = ?"
        );
        return $stmt->execute($vals);
    }

    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE {$this->primary} = ?"
        );
        return $stmt->execute([$id]);
    }

    public function count($column = null, $value = null) {
        if ($column && $value) {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM {$this->table} WHERE {$column} = ?"
            );
            $stmt->execute([$value]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM {$this->table}"
            );
            $stmt->execute();
        }
        return (int) $stmt->fetchColumn();
    }

    public function paginate($page = 1, $perPage = 20, $where = '', $params = []) {
        $offset = ($page - 1) * $perPage;
        $whereClause = $where ? "WHERE {$where}" : '';

        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} {$whereClause}
             ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}"
        );
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$this->table} {$whereClause}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        return [
            'data'         => $rows,
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => (int) ceil($total / $perPage),
        ];
    }
}