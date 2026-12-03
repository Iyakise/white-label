<?php

class CaseController extends Controller {

    private LegalCase   $case;
    private LegalClient $client;

    public function __construct() {
        $this->case   = new LegalCase();
        $this->client = new LegalClient();
    }

    public function index() {
        $this->requireAuth();
        $cases = $this->case->allWithRelations();
        $stats = $this->case->getStats();
        $title = 'Cases';
        $this->view('cases/index', compact('cases', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $clients = $this->client->all('name', 'ASC');
        $users   = getDB()->query(
            "SELECT id, name FROM users WHERE is_active = 1 ORDER BY name ASC"
        )->fetchAll();
        $title   = 'New Case';
        $this->view('cases/create', compact('clients', 'users', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $caseNumber = 'CASE-' . date('Y') . '-' . str_pad(
            rand(1, 9999), 4, '0', STR_PAD_LEFT
        );

        $data = [
            'case_number'  => $caseNumber,
            'title'        => $this->post('title'),
            'description'  => $this->post('description')  ?: null,
            'client_id'    => $this->post('client_id')    ?: null,
            'assigned_to'  => $this->post('assigned_to')  ?: null,
            'case_type'    => $this->post('case_type',    'civil'),
            'status'       => $this->post('status',       'open'),
            'priority'     => $this->post('priority',     'medium'),
            'court_name'   => $this->post('court_name')   ?: null,
            'court_date'   => $this->post('court_date')   ?: null,
            'opened_date'  => $this->post('opened_date')  ?: date('Y-m-d'),
            'notes'        => $this->post('notes')        ?: null,
            'created_by'   => Auth::id(),
            'lawyer_id' => $this->post('lawyer_id') ?: null,
        ];

        if (empty($data['title'])) {
            flash('error', 'Case title is required.');
            redirect('cases/create');
            return;
        }

        $id = $this->case->create($data);

        notify(Auth::id(), 'New case opened',
            'Case '.$caseNumber.': '.$data['title'],
            'info', 'cases/'.$id);

        // send mail to admin
        sendMailToAdmins(
            'New case opened — ' . $caseNumber,
            '<h2 style="color:#111827">New legal case opened</h2>
            <p><strong>' . htmlspecialchars($data['title']) . '</strong></p>
            <p style="color:#6B7280">Case number: <code>' . $caseNumber . '</code></p>
            <a href="' . APP_URL . '/cases/' . $id . '" style="background:#4F46E5; color:#fff;
                padding:10px 20px; border-radius:8px; text-decoration:none;
                font-size:14px; display:inline-block; margin-top:10px">
                View case →
            </a>'
        );
        // send mail to admin ends here

        flash('success', 'Case '.$caseNumber.' opened successfully.');
        redirect('cases/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $case      = $this->case->findWithRelations($id);
        if (!$case) { redirect('cases'); return; }
        $documents = $this->case->getDocuments($id);
        $billing   = $this->case->getBilling($id);
        $title     = $case['case_number'] . ' — ' . $case['title'];
        $this->view('cases/show', compact('case', 'documents', 'billing', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $case    = $this->case->find($id);
        if (!$case) { redirect('cases'); return; }
        $clients = $this->client->all('name', 'ASC');
        $users   = getDB()->query(
            "SELECT id, name FROM users WHERE is_active = 1 ORDER BY name ASC"
        )->fetchAll();
        $title   = 'Edit Case';
        $this->view('cases/edit', compact('case', 'clients', 'users', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $case = $this->case->find($id);
        if (!$case) { redirect('cases'); return; }

        $data = [
            'title'       => $this->post('title')       ?: $case['title'],
            'description' => $this->post('description') ?: null,
            'client_id'   => $this->post('client_id')   ?: null,
            'assigned_to' => $this->post('assigned_to') ?: null,
            'case_type'   => $this->post('case_type')   ?: $case['case_type'],
            'status'      => $this->post('status')      ?: $case['status'],
            'priority'    => $this->post('priority')    ?: $case['priority'],
            'court_name'  => $this->post('court_name')  ?: null,
            'court_date'  => $this->post('court_date')  ?: null,
            'opened_date' => $this->post('opened_date') ?: null,
            'closed_date' => $this->post('closed_date') ?: null,
            'notes'       => $this->post('notes')       ?: null,
            'lawyer_id' => $this->post('lawyer_id') ?: null,
        ];

        $this->case->update($id, $data);
        flash('success', 'Case updated successfully.');
        redirect('cases/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->case->delete($id);
        flash('success', 'Case deleted.');
        redirect('cases');
    }
}