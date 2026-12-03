<?php

class BillingController extends Controller {

    private LegalBilling $billing;
    private LegalCase    $case;
    private LegalClient  $client;

    public function __construct() {
        $this->billing = new LegalBilling();
        $this->case    = new LegalCase();
        $this->client  = new LegalClient();
    }

    public function index() {
        $this->requireAuth();
        $invoices = $this->billing->allWithRelations();
        $stats    = $this->billing->getStats();
        $title    = 'Billing';
        $this->view('billing/index', compact('invoices', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $cases   = $this->case->all('title', 'ASC');
        $clients = $this->client->all('name', 'ASC');
        $preCase = $_GET['case_id'] ?? '';
        $title   = 'New Invoice';
        $this->view('billing/create', compact('cases', 'clients', 'preCase', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $invoiceNum = 'INV-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $hours      = $this->post('hours_billed')  ?: null;
        $rate       = $this->post('hourly_rate')   ?: null;
        $amount     = $this->post('amount')        ?: 0;

        // Auto-calculate if hourly
        if ($hours && $rate) {
            $amount = round($hours * $rate, 2);
        }

        $data = [
            'invoice_number' => $invoiceNum,
            'case_id'        => $this->post('case_id')       ?: null,
            'client_id'      => $this->post('client_id')     ?: null,
            'title'          => $this->post('title'),
            'description'    => $this->post('description')   ?: null,
            'amount'         => $amount,
            'paid_amount'    => 0,
            'status'         => $this->post('status', 'draft'),
            'billing_type'   => $this->post('billing_type',  'fixed'),
            'hours_billed'   => $hours,
            'hourly_rate'    => $rate,
            'due_date'       => $this->post('due_date')      ?: null,
            'created_by'     => Auth::id(),
        ];

        if (empty($data['title'])) {
            flash('error', 'Invoice title is required.');
            redirect('billing/create');
            return;
        }

        $id = $this->billing->create($data);
        flash('success', 'Invoice '.$invoiceNum.' created.');
        redirect('billing/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $invoice = $this->billing->find($id);
        if (!$invoice) { redirect('billing'); return; }
        $title   = $invoice['invoice_number'] . ' — ' . $invoice['title'];
        $this->view('billing/show', compact('invoice', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $invoice = $this->billing->find($id);
        if (!$invoice) { redirect('billing'); return; }
        $cases   = $this->case->all('title', 'ASC');
        $clients = $this->client->all('name', 'ASC');
        $title   = 'Edit Invoice';
        $this->view('billing/edit', compact('invoice', 'cases', 'clients', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $invoice  = $this->billing->find($id);
        if (!$invoice) { redirect('billing'); return; }

        $hours  = $this->post('hours_billed') ?: null;
        $rate   = $this->post('hourly_rate')  ?: null;
        $amount = $this->post('amount')       ?: $invoice['amount'];

        if ($hours && $rate) {
            $amount = round($hours * $rate, 2);
        }

        $data = [
            'case_id'      => $this->post('case_id')     ?: null,
            'client_id'    => $this->post('client_id')   ?: null,
            'title'        => $this->post('title')       ?: $invoice['title'],
            'description'  => $this->post('description') ?: null,
            'amount'       => $amount,
            'paid_amount'  => $this->post('paid_amount', 0),
            'status'       => $this->post('status')      ?: $invoice['status'],
            'billing_type' => $this->post('billing_type') ?: $invoice['billing_type'],
            'hours_billed' => $hours,
            'hourly_rate'  => $rate,
            'due_date'     => $this->post('due_date')    ?: null,
            'paid_date'    => $this->post('paid_date')   ?: null,
        ];

        $this->billing->update($id, $data);
        flash('success', 'Invoice updated.');
        redirect('billing/' . $id);
    }

    public function updateStatus($id) {
        $this->requireAuth();
        verifyCsrf();
        $status  = $this->post('status');
        $allowed = ['draft','sent','paid','partial','overdue','cancelled'];
        if (in_array($status, $allowed)) {
            $updates = ['status' => $status];
            if ($status === 'paid') {
                $inv = $this->billing->find($id);
                $updates['paid_amount'] = $inv['amount'];
                $updates['paid_date']   = date('Y-m-d');
            }
            $this->billing->update($id, $updates);
        }
        flash('success', 'Invoice status updated.');
        redirect('billing/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $this->billing->delete($id);
        flash('success', 'Invoice deleted.');
        redirect('billing');
    }
}