<?php

class RecordController extends Controller {

    private MedicalRecord $record;
    private Patient       $patient;
    private Doctor        $doctor;

    public function __construct() {
        $this->record  = new MedicalRecord();
        $this->patient = new Patient();
        $this->doctor  = new Doctor();
    }

    public function index() {
        $this->requireAuth();
        $records = $this->record->allWithRelations();
        $title   = 'Medical Records';
        $this->view('records/index', compact('records', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $patients = $this->patient->all('last_name', 'ASC');
        $doctors  = $this->doctor->all('name', 'ASC');
        $title    = 'New Medical Record';
        $this->view('records/create', compact('patients', 'doctors', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'patient_id'   => $this->post('patient_id')   ?: null,
            'doctor_id'    => $this->post('doctor_id')    ?: null,
            'record_type'  => $this->post('record_type', 'consultation'),
            'title'        => $this->post('title'),
            'description'  => $this->post('description')  ?: null,
            'diagnosis'    => $this->post('diagnosis')    ?: null,
            'prescription' => $this->post('prescription') ?: null,
            'notes'        => $this->post('notes')        ?: null,
            'record_date'  => $this->post('record_date')  ?: date('Y-m-d'),
            'created_by'   => Auth::id(),
        ];

        if (empty($data['title'])) {
            flash('error', 'Record title is required.');
            redirect('records/create');
            return;
        }

        $id = $this->record->create($data);
        flash('success', 'Medical record created.');
        redirect('records/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $record = $this->record->findWithRelations($id);
        if (!$record) { redirect('records'); return; }
        $title  = $record['title'];
        $this->view('records/show', compact('record', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $record   = $this->record->find($id);
        if (!$record) { redirect('records'); return; }
        $patients = $this->patient->all('last_name', 'ASC');
        $doctors  = $this->doctor->all('name', 'ASC');
        $title    = 'Edit Record';
        $this->view('records/edit', compact('record', 'patients', 'doctors', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'patient_id'   => $this->post('patient_id')   ?: null,
            'doctor_id'    => $this->post('doctor_id')    ?: null,
            'record_type'  => $this->post('record_type', 'consultation'),
            'title'        => $this->post('title'),
            'description'  => $this->post('description')  ?: null,
            'diagnosis'    => $this->post('diagnosis')    ?: null,
            'prescription' => $this->post('prescription') ?: null,
            'notes'        => $this->post('notes')        ?: null,
            'record_date'  => $this->post('record_date')  ?: date('Y-m-d'),
        ];

        $this->record->update($id, $data);
        flash('success', 'Record updated.');
        redirect('records/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->record->delete($id);
        flash('success', 'Record deleted.');
        redirect('records');
    }
}