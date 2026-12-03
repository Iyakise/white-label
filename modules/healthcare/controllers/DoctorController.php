<?php

class DoctorController extends Controller {

    private Doctor $doctor;

    public function __construct() {
        $this->doctor = new Doctor();
    }

    public function index() {
        $this->requireAuth();
        $doctors = $this->doctor->withPatientCount();
        $title   = 'Doctors';
        $this->view('doctors/index', compact('doctors', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $title = 'New Doctor';
        $this->view('doctors/create', compact('title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'           => $this->post('name'),
            'email'          => $this->post('email')          ?: null,
            'phone'          => $this->post('phone')          ?: null,
            'specialization' => $this->post('specialization') ?: null,
            'license_no'     => $this->post('license_no')     ?: null,
            'created_by'     => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Doctor name is required.');
            redirect('doctors/create');
            return;
        }

        $id = $this->doctor->create($data);
        flash('success', 'Doctor added successfully.');
        redirect('doctors/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $doctor = $this->doctor->find($id);
        if (!$doctor) { redirect('doctors'); return; }
        $title  = $doctor['name'];
        $this->view('doctors/show', compact('doctor', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $doctor = $this->doctor->find($id);
        if (!$doctor) { redirect('doctors'); return; }
        $title  = 'Edit Doctor';
        $this->view('doctors/edit', compact('doctor', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'           => $this->post('name'),
            'email'          => $this->post('email')          ?: null,
            'phone'          => $this->post('phone')          ?: null,
            'specialization' => $this->post('specialization') ?: null,
            'license_no'     => $this->post('license_no')     ?: null,
            'is_active'      => $this->post('is_active', 1),
        ];

        $this->doctor->update($id, $data);
        flash('success', 'Doctor updated.');
        redirect('doctors/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->doctor->delete($id);
        flash('success', 'Doctor removed.');
        redirect('doctors');
    }
}