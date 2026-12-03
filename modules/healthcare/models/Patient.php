<?php

class Patient extends Model {
    protected string $table   = 'patients';
    protected string $primary = 'id';

    public function fullName($patient) {
        return $patient['first_name'] . ' ' . $patient['last_name'];
    }

    public function allWithAge() {
        $stmt = $this->db->prepare("
            SELECT *,
                CONCAT(first_name, ' ', last_name) AS full_name,
                TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) AS age
            FROM patients
            ORDER BY last_name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithDetails($id) {
        $stmt = $this->db->prepare("
            SELECT *,
                CONCAT(first_name, ' ', last_name) AS full_name,
                TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) AS age
            FROM patients WHERE id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)               AS total,
                SUM(is_active = 1)     AS active,
                SUM(gender = 'male')   AS male,
                SUM(gender = 'female') AS female
            FROM patients
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getAppointments($patientId) {
        $stmt = $this->db->prepare("
            SELECT a.*, d.name AS doctor_name
            FROM appointments a
            LEFT JOIN doctors d ON d.id = a.doctor_id
            WHERE a.patient_id = ?
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
        ");
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public function getRecords($patientId) {
        $stmt = $this->db->prepare("
            SELECT r.*, d.name AS doctor_name
            FROM medical_records r
            LEFT JOIN doctors d ON d.id = r.doctor_id
            WHERE r.patient_id = ?
            ORDER BY r.record_date DESC
        ");
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }
}