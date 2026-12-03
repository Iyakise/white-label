<?php

class DocumentController extends Controller {

    private LegalDocument $document;
    private LegalCase     $case;
    private LegalClient   $client;

    public function __construct() {
        $this->document = new LegalDocument();
        $this->case     = new LegalCase();
        $this->client   = new LegalClient();
    }

    public function index() {
        $this->requireAuth();
        $documents = $this->document->allWithRelations();
        $title     = 'Documents';
        $this->view('documents/index', compact('documents', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $cases   = $this->case->all('title', 'ASC');
        $clients = $this->client->all('name',  'ASC');
        $title   = 'New Document';
        $preCase = $_GET['case_id'] ?? '';
        $this->view('documents/create', compact('cases', 'clients', 'title', 'preCase'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'case_id'     => $this->post('case_id')   ?: null,
            'client_id'   => $this->post('client_id') ?: null,
            'title'       => $this->post('title'),
            'doc_type'    => $this->post('doc_type',  'other'),
            'description' => $this->post('description') ?: null,
            'doc_date'    => $this->post('doc_date')  ?: date('Y-m-d'),
            'created_by'  => Auth::id(),
        ];

        if (empty($data['title'])) {
            flash('error', 'Document title is required.');
            redirect('documents/create');
            return;
        }

        // Handle file upload
        if (!empty($_FILES['doc_file']['name']) &&
            $_FILES['doc_file']['error'] === UPLOAD_ERR_OK) {

            $file      = $_FILES['doc_file'];
            $allowed   = ['application/pdf','application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'text/plain','image/jpeg','image/png'];
            $exts      = ['pdf','doc','docx','xls','xlsx','txt','jpg','jpeg','png'];
            $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $mime      = mime_content_type($file['tmp_name']);
            $uploadDir = PUB_PATH . '/uploads/legal/';

            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            if (in_array($ext, $exts) && in_array($mime, $allowed) &&
                $file['size'] <= 10 * 1024 * 1024) {
                $filename = bin2hex(random_bytes(12)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $data['filename']      = $filename;
                    $data['original_name'] = htmlspecialchars($file['name']);
                    $data['file_size']     = $file['size'];
                }
            }
        }

        $id = $this->document->create($data);
        flash('success', 'Document saved.');
        redirect('documents/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $document = $this->document->find($id);
        if (!$document) { redirect('documents'); return; }
        $title    = $document['title'];
        $this->view('documents/show', compact('document', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $document = $this->document->find($id);
        if (!$document) { redirect('documents'); return; }
        $cases    = $this->case->all('title', 'ASC');
        $clients  = $this->client->all('name', 'ASC');
        $title    = 'Edit Document';
        $this->view('documents/edit', compact('document', 'cases', 'clients', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $document = $this->document->find($id);
        if (!$document) { redirect('documents'); return; }

        $data = [
            'case_id'     => $this->post('case_id')    ?: null,
            'client_id'   => $this->post('client_id')  ?: null,
            'title'       => $this->post('title')      ?: $document['title'],
            'doc_type'    => $this->post('doc_type')   ?: $document['doc_type'],
            'description' => $this->post('description') ?: null,
            'doc_date'    => $this->post('doc_date')   ?: null,
        ];

        $this->document->update($id, $data);
        flash('success', 'Document updated.');
        redirect('documents/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();
        $doc = $this->document->find($id);
        if ($doc && $doc['filename']) {
            $path = PUB_PATH . '/uploads/legal/' . $doc['filename'];
            if (file_exists($path)) unlink($path);
        }
        $this->document->delete($id);
        flash('success', 'Document deleted.');
        redirect('documents');
    }
}