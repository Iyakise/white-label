<?php

class MedicalRecord extends Model {
    protected string $table   = 'medical_records';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT r.*,
                CONCAT(p.first_name,' ',p.last_name) AS patient_name,
                d.name AS doctor_name
            FROM medical_records r
            LEFT JOIN patients p ON p.id = r.patient_id
            LEFT JOIN doctors  d ON d.id = r.doctor_id
            ORDER BY r.record_date DESC, r.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithRelations($id) {
        $stmt = $this->db->prepare("
            SELECT r.*,
                CONCAT(p.first_name,' ',p.last_name) AS patient_name,
                d.name AS doctor_name
            FROM medical_records r
            LEFT JOIN patients p ON p.id = r.patient_id
            LEFT JOIN doctors  d ON d.id = r.doctor_id
            WHERE r.id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}