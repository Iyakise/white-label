<?php

class ClientController extends Controller {

    private Client $client;

    public function __construct() {
        $this->client = new Client();
    }

    public function index() {
        $this->requireAuth();
        $clients = $this->client->withProjectCount();
        $title   = 'Clients';
        $this->view('clients/index', compact('clients', 'title'));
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
            'name'       => $this->post('name'),
            'email'      => $this->post('email')   ?: null,
            'phone'      => $this->post('phone')   ?: null,
            'company'    => $this->post('company') ?: null,
            'address'    => $this->post('address') ?: null,
            'notes'      => $this->post('notes')   ?: null,
            'created_by' => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Client name is required.');
            redirect('clients/create');
            return;
        }

        $id = $this->client->create($data);
        flash('success', 'Client created.');
        redirect('clients/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $client = $this->client->find($id);
        if (!$client) { redirect('clients'); return; }
        $title  = $client['name'];
        $this->view('clients/show', compact('client', 'title'));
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

        $data = [
            'name'    => $this->post('name'),
            'email'   => $this->post('email')   ?: null,
            'phone'   => $this->post('phone')   ?: null,
            'company' => $this->post('company') ?: null,
            'address' => $this->post('address') ?: null,
            'notes'   => $this->post('notes')   ?: null,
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