<?php

class LegalClientController extends Controller {

    private LegalClient $client;

    public function __construct() {
        $this->client = new LegalClient();
    }

    public function index() {
        $this->requireAuth();
        $clients = $this->client->withCaseCount();
        $stats   = $this->client->getStats();
        $title   = 'Clients';
        $this->view('clients/index', compact('clients', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $title = 'New Client';
        $this->view('clients/create', compact('title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'        => $this->post('name'),
            'email'       => $this->post('email')       ?: null,
            'phone'       => $this->post('phone')       ?: null,
            'company'     => $this->post('company')     ?: null,
            'address'     => $this->post('address')     ?: null,
            'id_number'   => $this->post('id_number')   ?: null,
            'client_type' => $this->post('client_type', 'individual'),
            'notes'       => $this->post('notes')       ?: null,
            'created_by'  => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Client name is required.');
            redirect('clients/create');
            return;
        }

        $id = $this->client->create($data);
        flash('success', 'Client added successfully.');
        redirect('clients/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $client = $this->client->find($id);
        if (!$client) { redirect('clients'); return; }
        $cases  = $this->client->getCases($id);
        $title  = $client['name'];
        $this->view('clients/show', compact('client', 'cases', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $client = $this->client->find($id);
        if (!$client) { redirect('clients'); return; }
        $title  = 'Edit Client';
        $this->view('clients/edit', compact('client', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $client = $this->client->find($id);
        if (!$client) { redirect('clients'); return; }

        $data = [
            'name'        => $this->post('name')        ?: $client['name'],
            'email'       => $this->post('email')       ?: null,
            'phone'       => $this->post('phone')       ?: null,
            'company'     => $this->post('company')     ?: null,
            'address'     => $this->post('address')     ?: null,
            'id_number'   => $this->post('id_number')   ?: null,
            'client_type' => $this->post('client_type') ?: $client['client_type'],
            'notes'       => $this->post('notes')       ?: null,
            'is_active'   => $this->post('is_active', 1),
        ];

        $this->client->update($id, $data);
        flash('success', 'Client updated.');
        redirect('clients/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->client->delete($id);
        flash('success', 'Client deleted.');
        redirect('clients');
    }
}