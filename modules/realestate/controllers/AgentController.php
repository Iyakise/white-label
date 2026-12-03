<?php

class AgentController extends Controller {

    private Agent $agent;

    public function __construct() {
        $this->agent = new Agent();
    }

    public function index() {
        $this->requireAuth();
        $agents = $this->agent->withCounts();
        $title  = 'Agents';
        $this->view('agents/index', compact('agents', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $title = 'New Agent';
        $this->view('agents/create', compact('title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'       => $this->post('name'),
            'email'      => $this->post('email')      ?: null,
            'phone'      => $this->post('phone')      ?: null,
            'license_no' => $this->post('license_no') ?: null,
            'bio'        => $this->post('bio')        ?: null,
            'created_by' => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Agent name is required.');
            redirect('agents/create');
            return;
        }

        $id = $this->agent->create($data);
        flash('success', 'Agent added.');
        redirect('agents/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $agent = $this->agent->find($id);
        if (!$agent) { redirect('agents'); return; }
        $title = $agent['name'];
        $this->view('agents/show', compact('agent', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $agent = $this->agent->find($id);
        if (!$agent) { redirect('agents'); return; }
        $title = 'Edit Agent';
        $this->view('agents/edit', compact('agent', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $agent = $this->agent->find($id);
        if (!$agent) { redirect('agents'); return; }

        $data = [
            'name'       => $this->post('name')       ?: $agent['name'],
            'email'      => $this->post('email')      ?: null,
            'phone'      => $this->post('phone')      ?: null,
            'license_no' => $this->post('license_no') ?: null,
            'bio'        => $this->post('bio')        ?: null,
            'is_active'  => $this->post('is_active', 1),
        ];

        $this->agent->update($id, $data);
        flash('success', 'Agent updated.');
        redirect('agents/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->agent->delete($id);
        flash('success', 'Agent removed.');
        redirect('agents');
    }
}