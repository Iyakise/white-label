<?php

class SiteController extends Controller {

    private Site $site;

    public function __construct() {
        $this->site = new Site();
    }

    public function index() {
        $this->requireAuth();
        $sites = $this->site->all('name', 'ASC');
        $title = 'Sites';
        $this->view('sites/index', compact('sites', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $title = 'New Site';
        $this->view('sites/create', compact('title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'       => $this->post('name'),
            'address'    => $this->post('address'),
            'city'       => $this->post('city'),
            'country'    => $this->post('country'),
            'notes'      => $this->post('notes'),
            'created_by' => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Site name is required.');
            redirect('sites/create');
            return;
        }

        $id = $this->site->create($data);
        flash('success', 'Site created.');
        redirect('sites/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $site  = $this->site->find($id);
        if (!$site) { redirect('sites'); return; }
        $title = $site['name'];
        $this->view('sites/show', compact('site', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $site  = $this->site->find($id);
        if (!$site) { redirect('sites'); return; }
        $title = 'Edit Site';
        $this->view('sites/edit', compact('site', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'name'    => $this->post('name'),
            'address' => $this->post('address'),
            'city'    => $this->post('city'),
            'country' => $this->post('country'),
            'notes'   => $this->post('notes'),
        ];

        $this->site->update($id, $data);
        flash('success', 'Site updated.');
        redirect('sites/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->site->delete($id);
        flash('success', 'Site deleted.');
        redirect('sites');
    }
}