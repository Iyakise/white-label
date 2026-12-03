<?php

class LawyerController extends Controller {

    private LegalLawyer $lawyer;

    public function __construct() {
        $this->lawyer = new LegalLawyer();
    }

    public function index() {
        $this->requireAuth();
        $lawyers = $this->lawyer->withCaseCount();
        $title   = 'Lawyers';
        $this->view('lawyers/index', compact('lawyers', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $title = 'New Lawyer';
        $this->view('lawyers/create', compact('title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'             => $this->post('name'),
            'email'            => $this->post('email')            ?: null,
            'phone'            => $this->post('phone')            ?: null,
            'specialization'   => $this->post('specialization')   ?: null,
            'bar_number'       => $this->post('bar_number')       ?: null,
            'call_to_bar_date' => $this->post('call_to_bar_date') ?: null,
            'bio'              => $this->post('bio')              ?: null,
            'created_by'       => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Lawyer name is required.');
            redirect('lawyers/create');
            return;
        }

        $id = $this->lawyer->create($data);
        flash('success', 'Lawyer added successfully.');
        redirect('lawyers/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $lawyer = $this->lawyer->find($id);
        if (!$lawyer) { redirect('lawyers'); return; }
        $cases  = $this->lawyer->getCases($id);
        $title  = $lawyer['name'];
        $this->view('lawyers/show', compact('lawyer', 'cases', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $lawyer = $this->lawyer->find($id);
        if (!$lawyer) { redirect('lawyers'); return; }
        $title  = 'Edit Lawyer';
        $this->view('lawyers/edit', compact('lawyer', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $lawyer = $this->lawyer->find($id);
        if (!$lawyer) { redirect('lawyers'); return; }

        $data = [
            'name'             => $this->post('name')             ?: $lawyer['name'],
            'email'            => $this->post('email')            ?: null,
            'phone'            => $this->post('phone')            ?: null,
            'specialization'   => $this->post('specialization')   ?: null,
            'bar_number'       => $this->post('bar_number')       ?: null,
            'call_to_bar_date' => $this->post('call_to_bar_date') ?: null,
            'bio'              => $this->post('bio')              ?: null,
            'is_active'        => $this->post('is_active', 1),
        ];

        $this->lawyer->update($id, $data);
        flash('success', 'Lawyer updated.');
        redirect('lawyers/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->lawyer->delete($id);
        flash('success', 'Lawyer removed.');
        redirect('lawyers');
    }
}