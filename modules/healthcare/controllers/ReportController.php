<?php

class ReportController extends Controller {

    public function index() {
        $this->requireAuth();
        $db = getDB();

        $patientStats = $db->query("
            SELECT
                COUNT(*)               AS total,
                SUM(is_active = 1)     AS active,
                SUM(gender = 'male')   AS male,
                SUM(gender = 'female') AS female
            FROM patients
        ")->fetch();

        $appointmentStats = $db->query("
            SELECT
                COUNT(*)                          AS total,
                SUM(status = 'scheduled')         AS scheduled,
                SUM(status = 'completed')         AS completed,
                SUM(status = 'cancelled')         AS cancelled,
                SUM(appointment_date = CURDATE()) AS today
            FROM appointments
        ")->fetch();

        $recordStats = $db->query("
            SELECT COUNT(*) AS total,
                SUM(record_type = 'consultation') AS consultations,
                SUM(record_type = 'diagnosis')    AS diagnoses,
                SUM(record_type = 'prescription') AS prescriptions
            FROM medical_records
        ")->fetch();

        $recentPatients = $db->query("
            SELECT *,
                CONCAT(first_name,' ',last_name) AS full_name,
                TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) AS age
            FROM patients
            ORDER BY created_at DESC LIMIT 5
        ")->fetchAll();

        $todayAppointments = $db->query("
            SELECT a.*,
                CONCAT(p.first_name,' ',p.last_name) AS patient_name,
                d.name AS doctor_name
            FROM appointments a
            LEFT JOIN patients p ON p.id = a.patient_id
            LEFT JOIN doctors  d ON d.id = a.doctor_id
            WHERE a.appointment_date = CURDATE()
            ORDER BY a.appointment_time ASC
        ")->fetchAll();

        $title = 'Reports';
        $this->view('reports/index', compact(
            'patientStats', 'appointmentStats', 'recordStats',
            'recentPatients', 'todayAppointments', 'title'
        ));
    }
}