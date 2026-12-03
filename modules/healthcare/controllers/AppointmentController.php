<?php

class AppointmentController extends Controller {

    private Appointment $appointment;
    private Patient     $patient;
    private Doctor      $doctor;

    public function __construct() {
        $this->appointment = new Appointment();
        $this->patient     = new Patient();
        $this->doctor      = new Doctor();
    }

    public function index() {
        $this->requireAuth();
        $appointments = $this->appointment->allWithRelations();
        $stats        = $this->appointment->getStats();
        $today        = $this->appointment->getToday();
        $title        = 'Appointments';
        $this->view('appointments/index', compact(
            'appointments', 'stats', 'today', 'title'
        ));
    }

    public function create() {
        $this->requireAuth();
        $patients = $this->patient->all('last_name', 'ASC');
        $doctors  = $this->doctor->all('name', 'ASC');
        $title    = 'New Appointment';
        $this->view('appointments/create', compact('patients', 'doctors', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'patient_id'       => $this->post('patient_id')   ?: null,
            'doctor_id'        => $this->post('doctor_id')    ?: null,
            'title'            => $this->post('title'),
            'description'      => $this->post('description')  ?: null,
            'status'           => $this->post('status', 'scheduled'),
            'priority'         => $this->post('priority', 'normal'),
            'appointment_date' => $this->post('appointment_date') ?: null,
            'appointment_time' => $this->post('appointment_time') ?: null,
            'duration_mins'    => $this->post('duration_mins', 30),
            'created_by'       => Auth::id(),
        ];

        if (empty($data['title'])) {
            flash('error', 'Appointment title is required.');
            redirect('appointments/create');
            return;
        }

        $id = $this->appointment->create($data);
        flash('success', 'Appointment scheduled.');
        redirect('appointments/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $appointment = $this->appointment->findWithRelations($id);
        if (!$appointment) { redirect('appointments'); return; }
        $title = $appointment['title'];
        $this->view('appointments/show', compact('appointment', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $appointment = $this->appointment->find($id);
        if (!$appointment) { redirect('appointments'); return; }
        $patients    = $this->patient->all('last_name', 'ASC');
        $doctors     = $this->doctor->all('name', 'ASC');
        $title       = 'Edit Appointment';
        $this->view('appointments/edit', compact(
            'appointment', 'patients', 'doctors', 'title'
        ));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $appointment = $this->appointment->find($id);
        if (!$appointment) { redirect('appointments'); return; }

        $data = [
            'patient_id'       => $this->post('patient_id')       ?: null,
            'doctor_id'        => $this->post('doctor_id')        ?: null,
            'title'            => $this->post('title'),
            'description'      => $this->post('description')      ?: null,
            'status'           => $this->post('status')           ?: $appointment['status'],
            'priority'         => $this->post('priority')         ?: $appointment['priority'],
            'appointment_date' => $this->post('appointment_date') ?: null,
            'appointment_time' => $this->post('appointment_time') ?: null,
            'duration_mins'    => $this->post('duration_mins', 30),
        ];

        $this->appointment->update($id, $data);
        flash('success', 'Appointment updated.');
        redirect('appointments/' . $id);
    }

    public function delete($id) {
        $this->requireAuth();
        verifyCsrf();
        $this->appointment->delete($id);
        flash('success', 'Appointment deleted.');
        redirect('appointments');
    }
}