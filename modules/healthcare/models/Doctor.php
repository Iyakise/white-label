<?php

class Doctor extends Model {
    protected string $table   = 'doctors';
    protected string $primary = 'id';

    public function withPatientCount() {
        $stmt = $this->db->prepare("
            SELECT d.*,
                COUNT(DISTINCT a.patient_id) AS patient_count,
                COUNT(a.id)                  AS appointment_count
            FROM doctors d
            LEFT JOIN appointments a ON a.doctor_id = d.id
            GROUP BY d.id
            ORDER BY d.name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}