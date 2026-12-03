<?php

class ProjectController extends Controller {

    private Project $project;
    private Client  $client;
    private Site    $site;

    public function __construct() {
        $this->project = new Project();
        $this->client  = new Client();
        $this->site    = new Site();
    }

    public function index() {
        $this->requireAuth();
        $projects = $this->project->allWithRelations();
        $stats    = $this->project->getStats();
        $title    = 'Projects';
        $this->view('projects/index', compact('projects', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $clients = $this->client->all('name', 'ASC');
        $sites   = $this->site->all('name', 'ASC');
        $title   = 'New Project';
        $this->view('projects/create', compact('clients', 'sites', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $images = $this->uploadProjectImages();

        $data = [
            'name'          => $this->post('name'),
            'description'   => $this->post('description'),
            'client_id'     => $this->post('client_id')     ?: null,
            'site_id'       => $this->post('site_id')       ?: null,
            'status'        => $this->post('status',        'planning'),
            'priority'      => $this->post('priority',      'medium'),
            'budget'        => $this->post('budget')        ?: null,
            'start_date'    => $this->post('start_date')    ?: null,
            'end_date'      => $this->post('end_date')      ?: null,
            'published'     => isset($_POST['published'])   ? 1 : 0,
            'featured'      => isset($_POST['featured'])    ? 1 : 0,
            'project_value' => $this->post('project_value') ?: null,
            'images'        => !empty($images) ? json_encode($images) : null,
            'created_by'    => Auth::id(),
        ];

        if (empty($data['name'])) {
            flash('error', 'Project name is required.');
            redirect('projects/create');
            return;
        }

        $id = $this->project->create($data);

        notify(Auth::id(), 'Project created',
            'You created project: ' . $data['name'],
            'success', 'projects/' . $id);

        sendMailToAdmins(
            'New project created — ' . $data['name'],
            '<h2 style="color:#111827">New construction project</h2>
             <p><strong>' . htmlspecialchars($data['name']) . '</strong></p>
             <a href="' . APP_URL . '/projects/' . $id . '"
                style="background:#4F46E5; color:#fff; padding:10px 20px;
                border-radius:8px; text-decoration:none; font-size:14px;
                display:inline-block; margin-top:10px">
                View project →
             </a>'
        );

        flash('success', 'Project created successfully.');
        redirect('projects/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $project = $this->project->findWithRelations($id);
        if (!$project) { redirect('projects'); return; }

        $tasks = $this->project->getTasks($id);

        $db   = getDB();
        $stmt = $db->prepare("
            SELECT f.*, u.name AS uploader_name
            FROM files f
            LEFT JOIN users u ON u.id = f.user_id
            WHERE f.module = 'projects' AND f.ref_id = ?
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([$id]);
        $files   = $stmt->fetchAll();
        $backUrl = 'projects/' . $id;
        $title   = $project['name'];
        $this->view('projects/show', compact(
            'project', 'tasks', 'files', 'backUrl', 'title'
        ));
    }

    public function edit($id) {
        $this->requireAuth();
        $project = $this->project->find($id);
        if (!$project) { redirect('projects'); return; }
        $clients = $this->client->all('name', 'ASC');
        $sites   = $this->site->all('name', 'ASC');
        $title   = 'Edit Project';
        $this->view('projects/edit', compact('project', 'clients', 'sites', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $project = $this->project->find($id);
        if (!$project) { redirect('projects'); return; }

        // Handle images
        $existingImages = $project['images']
            ? json_decode($project['images'], true) : [];

        $deleteImages = $_POST['delete_images'] ?? [];
        if (!empty($deleteImages)) {
            foreach ($deleteImages as $img) {
                $path = PUB_PATH . '/uploads/projects/' . $img;
                if (file_exists($path)) unlink($path);
            }
            $existingImages = array_values(
                array_filter($existingImages, fn($i) => !in_array($i, $deleteImages))
            );
        }

        $newImages = $this->uploadProjectImages();
        $allImages = array_slice(array_merge($existingImages, $newImages), 0, 10);

        $status   = $this->post('status')   ?: $project['status'];
        $priority = $this->post('priority') ?: $project['priority'];

        $data = [
            'name'          => $this->post('name')          ?: $project['name'],
            'description'   => $this->post('description'),
            'client_id'     => $this->post('client_id')     ?: null,
            'site_id'       => $this->post('site_id')       ?: null,
            'status'        => $status,
            'priority'      => $priority,
            'budget'        => $this->post('budget')        ?: null,
            'spent'         => $this->post('spent', 0),
            'start_date'    => $this->post('start_date')    ?: null,
            'end_date'      => $this->post('end_date')      ?: null,
            'published'     => isset($_POST['published'])   ? 1 : 0,
            'featured'      => isset($_POST['featured'])    ? 1 : 0,
            'project_value' => $this->post('project_value') ?: null,
            'images'        => !empty($allImages) ? json_encode($allImages) : null,
        ];

        $this->project->update($id, $data);
        flash('success', 'Project updated successfully.');
        redirect('projects/' . $id);
    }

    public function delete($id) {
        $this->requireAdmin();
        verifyCsrf();

        $project = $this->project->find($id);
        if ($project && $project['images']) {
            $imgs = json_decode($project['images'], true);
            foreach ((array)$imgs as $img) {
                $path = PUB_PATH . '/uploads/projects/' . $img;
                if (file_exists($path)) unlink($path);
            }
        }

        $this->project->delete($id);
        flash('success', 'Project deleted.');
        redirect('projects');
    }

    private function uploadProjectImages(): array {
        $uploaded  = [];
        if (empty($_FILES['images']['name'][0])) return $uploaded;

        $uploadDir = PUB_PATH . '/uploads/projects/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $allowed   = ['image/jpeg','image/png','image/webp','image/gif'];
        $exts      = ['jpg','jpeg','png','webp','gif'];
        $maxSize   = 5 * 1024 * 1024;
        $files     = $_FILES['images'];
        $count     = min(count($files['name']), 10);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            if ($files['size'][$i]  > $maxSize)        continue;

            $ext  = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $mime = mime_content_type($files['tmp_name'][$i]);

            if (!in_array($ext, $exts) || !in_array($mime, $allowed)) continue;

            $filename = bin2hex(random_bytes(12)) . '.' . $ext;
            if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                $uploaded[] = $filename;
            }
        }

        return $uploaded;
    }
}