<?php

class Appointment extends Model {
    protected string $table   = 'appointments';
    protected string $primary = 'id';

    public function allWithRelations() {
        $stmt = $this->db->prepare("
            SELECT a.*,
                CONCAT(p.first_name,' ',p.last_name) AS patient_name,
                d.name AS doctor_name
            FROM appointments a
            LEFT JOIN patients p ON p.id = a.patient_id
            LEFT JOIN doctors  d ON d.id = a.doctor_id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithRelations($id) {
        $stmt = $this->db->prepare("
            SELECT a.*,
                CONCAT(p.first_name,' ',p.last_name) AS patient_name,
                d.name AS doctor_name
            FROM appointments a
            LEFT JOIN patients p ON p.id = a.patient_id
            LEFT JOIN doctors  d ON d.id = a.doctor_id
            WHERE a.id = ? LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getStats() {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(*)                          AS total,
                SUM(status = 'scheduled')         AS scheduled,
                SUM(status = 'completed')         AS completed,
                SUM(status = 'cancelled')         AS cancelled,
                SUM(appointment_date = CURDATE()) AS today
            FROM appointments
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getToday() {
        $stmt = $this->db->prepare("
            SELECT a.*,
                CONCAT(p.first_name,' ',p.last_name) AS patient_name,
                d.name AS doctor_name
            FROM appointments a
            LEFT JOIN patients p ON p.id = a.patient_id
            LEFT JOIN doctors  d ON d.id = a.doctor_id
            WHERE a.appointment_date = CURDATE()
            ORDER BY a.appointment_time ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}