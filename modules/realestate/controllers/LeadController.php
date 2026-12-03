<?php

class LeadController extends Controller {

    private Lead  $lead;
    private Agent $agent;

    public function __construct() {
        $this->lead  = new Lead();
        $this->agent = new Agent();
    }

    public function index() {
        $this->requireAuth();
        $leads = $this->lead->allWithAgent();
        $stats = $this->lead->getStats();
        $title = 'Leads';
        $this->view('leads/index', compact('leads', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $agents = $this->agent->all('name', 'ASC');
        $title  = 'New Lead';
        $this->view('leads/create', compact('agents', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'           => $this->post('name'),
            'email'          => $this->post('email')          ?: null,
            'phone'          => $this->post('phone')          ?: null,
            'interest'       => $this->post('interest', 'buying'),
            'budget_min'     => $this->post('budget_min')     ?: null,
            'budget_max'     => $this->post('budget_max')     ?: null,
            'preferred_area' => $this->post('preferred_area') ?: null,
            'status'         => $this->post('status', 'new'),
            'source'         => $this->post('source', 'website'),
            'notes'          => $this->post('notes')          ?: null,
            'agent_id'       => $this->post('agent_id')       ?: null,
            'created_by'     => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Lead name is required.');
            redirect('leads/create');
            return;
        }

        $id = $this->lead->create($data);
        flash('success', 'Lead added successfully.');
        redirect('leads/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $lead     = $this->lead->find($id);
        if (!$lead) { redirect('leads'); return; }
        $viewings = $this->lead->getViewings($id);
        $title    = $lead['name'];
        $this->view('leads/show', compact('lead', 'viewings', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $lead   = $this->lead->find($id);
        if (!$lead) { redirect('leads'); return; }
        $agents = $this->agent->all('name', 'ASC');
        $title  = 'Edit Lead';
        $this->view('leads/edit', compact('lead', 'agents', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $lead = $this->lead->find($id);
        if (!$lead) { redirect('leads'); return; }

        $data = [
            'name'           => $this->post('name')           ?: $lead['name'],
            'email'          => $this->post('email')          ?: null,
            'phone'          => $this->post('phone')          ?: null,
            'interest'       => $this->post('interest')       ?: $lead['interest'],
            'budget_min'     => $this->post('budget_min')     ?: null,
            'budget_max'     => $this->post('budget_max')     ?: null,
            'preferred_area' => $this->post('preferred_area') ?: null,
            'status'         => $this->post('status')         ?: $lead['status'],
            'source'         => $this->post('source')         ?: $lead['source'],
            'notes'          => $this->post('notes')          ?: null,
            'agent_id'       => $this->post('agent_id')       ?: null,
        ];

        $this->lead->update($id, $data);
        flash('success', 'Lead updated.');
        redirect('leads/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->lead->delete($id);
        flash('success', 'Lead deleted.');
        redirect('leads');
    }
}