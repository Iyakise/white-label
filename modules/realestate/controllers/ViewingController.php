<?php

class ViewingController extends Controller {

    private Viewing  $viewing;
    private Property $property;
    private Lead     $lead;
    private Agent    $agent;

    public function __construct() {
        $this->viewing  = new Viewing();
        $this->property = new Property();
        $this->lead     = new Lead();
        $this->agent    = new Agent();
    }

    public function index() {
        $this->requireAuth();
        $viewings = $this->viewing->allWithRelations();
        $stats    = $this->viewing->getStats();
        $today    = $this->viewing->getToday();
        $title    = 'Viewings';
        $this->view('viewings/index', compact('viewings', 'stats', 'today', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $properties = $this->property->all('title', 'ASC');
        $leads      = $this->lead->all('name', 'ASC');
        $agents     = $this->agent->all('name', 'ASC');
        $title      = 'Schedule Viewing';
        $this->view('viewings/create', compact('properties', 'leads', 'agents', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'property_id'  => $this->post('property_id')  ?: null,
            'lead_id'      => $this->post('lead_id')      ?: null,
            'agent_id'     => $this->post('agent_id')     ?: null,
            'viewing_date' => $this->post('viewing_date') ?: null,
            'viewing_time' => $this->post('viewing_time') ?: null,
            'status'       => $this->post('status', 'scheduled'),
            'notes'        => $this->post('notes')        ?: null,
            'created_by'   => Auth::id(),
        ];

        if (empty($data['property_id'])) {
            flash('error', 'Please select a property.');
            redirect('viewings/create');
            return;
        }

        $id = $this->viewing->create($data);
        flash('success', 'Viewing scheduled.');
        redirect('viewings/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $viewing = $this->viewing->findWithRelations($id);
        if (!$viewing) { redirect('viewings'); return; }
        $title   = 'Viewing — ' . ($viewing['property_title'] ?? '');
        $this->view('viewings/show', compact('viewing', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $viewing    = $this->viewing->find($id);
        if (!$viewing) { redirect('viewings'); return; }
        $properties = $this->property->all('title', 'ASC');
        $leads      = $this->lead->all('name', 'ASC');
        $agents     = $this->agent->all('name', 'ASC');
        $title      = 'Edit Viewing';
        $this->view('viewings/edit', compact('viewing', 'properties', 'leads', 'agents', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $viewing = $this->viewing->find($id);
        if (!$viewing) { redirect('viewings'); return; }

        $data = [
            'property_id'  => $this->post('property_id')  ?: null,
            'lead_id'      => $this->post('lead_id')      ?: null,
            'agent_id'     => $this->post('agent_id')     ?: null,
            'viewing_date' => $this->post('viewing_date') ?: null,
            'viewing_time' => $this->post('viewing_time') ?: null,
            'status'       => $this->post('status')       ?: $viewing['status'],
            'notes'        => $this->post('notes')        ?: null,
            'feedback'     => $this->post('feedback')     ?: null,
        ];

        $this->viewing->update($id, $data);
        flash('success', 'Viewing updated.');
        redirect('viewings/' . $id);
    }

    public function delete($id) {
        $this->requireAuth();
        verifyCsrf();
        $this->viewing->delete($id);
        flash('success', 'Viewing deleted.');
        redirect('viewings');
    }
}