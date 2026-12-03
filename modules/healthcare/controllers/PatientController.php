<?php

class PatientController extends Controller {

    private Patient $patient;
    private Doctor  $doctor;

    public function __construct() {
        $this->patient = new Patient();
        $this->doctor  = new Doctor();
    }

    public function index() {
        $this->requireAuth();
        $patients = $this->patient->allWithAge();
        $stats    = $this->patient->getStats();
        $title    = 'Patients';
        $this->view('patients/index', compact('patients', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $title = 'New Patient';
        $this->view('patients/create', compact('title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'first_name'        => $this->post('first_name'),
            'last_name'         => $this->post('last_name'),
            'email'             => $this->post('email')      ?: null,
            'phone'             => $this->post('phone')      ?: null,
            'date_of_birth'     => $this->post('date_of_birth') ?: null,
            'gender'            => $this->post('gender')     ?: null,
            'blood_group'       => $this->post('blood_group') ?: null,
            'address'           => $this->post('address')    ?: null,
            'emergency_contact' => $this->post('emergency_contact') ?: null,
            'emergency_phone'   => $this->post('emergency_phone')   ?: null,
            'notes'             => $this->post('notes')      ?: null,
            'created_by'        => Auth::id(),
        ];

        if (empty($data['first_name']) || empty($data['last_name'])) {
            flash('error', 'First name and last name are required.');
            redirect('patients/create');
            return;
        }

        $id = $this->patient->create($data);

        notify(Auth::id(), 'Patient registered',
            $data['first_name'].' '.$data['last_name'].' has been registered.',
            'success', 'patients/'.$id);

        // iyakise raphale etim you are genious
        sendMailToAdmins(
            'New patient registered — ' . $data['first_name'] . ' ' . $data['last_name'],
            '<h2 style="color:#111827">New patient registered</h2>
            <p>A new patient has been added to the system.</p>
            <p><strong>' . htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) . '</strong></p>
            <a href="' . APP_URL . '/patients/' . $id . '" style="background:#4F46E5; color:#fff;
                padding:10px 20px; border-radius:8px; text-decoration:none;
                font-size:14px; display:inline-block; margin-top:10px">
                View patient →
            </a>'
        );
        // iyaksie raphael etim

        flash('success', 'Patient registered successfully.');
        redirect('patients/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $patient      = $this->patient->findWithDetails($id);
        if (!$patient) { redirect('patients'); return; }
        $appointments = $this->patient->getAppointments($id);
        $records      = $this->patient->getRecords($id);
        $title        = $patient['full_name'];
        $this->view('patients/show', compact(
            'patient', 'appointments', 'records', 'title'
        ));
    }

    public function edit($id) {
        $this->requireAuth();
        $patient = $this->patient->find($id);
        if (!$patient) { redirect('patients'); return; }
        $title   = 'Edit Patient';
        $this->view('patients/edit', compact('patient', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $patient = $this->patient->find($id);
        if (!$patient) { redirect('patients'); return; }

        $data = [
            'first_name'        => $this->post('first_name'),
            'last_name'         => $this->post('last_name'),
            'email'             => $this->post('email')      ?: null,
            'phone'             => $this->post('phone')      ?: null,
            'date_of_birth'     => $this->post('date_of_birth') ?: null,
            'gender'            => $this->post('gender')     ?: null,
            'blood_group'       => $this->post('blood_group') ?: null,
            'address'           => $this->post('address')    ?: null,
            'emergency_contact' => $this->post('emergency_contact') ?: null,
            'emergency_phone'   => $this->post('emergency_phone')   ?: null,
            'notes'             => $this->post('notes')      ?: null,
        ];

        $this->patient->update($id, $data);
        flash('success', 'Patient updated successfully.');
        redirect('patients/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->patient->delete($id);
        flash('success', 'Patient record deleted.');
        redirect('patients');
    }
}