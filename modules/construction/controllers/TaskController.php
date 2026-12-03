<?php

class TaskController extends Controller {

    private Task    $task;
    private Project $project;

    public function __construct() {
        $this->task    = new Task();
        $this->project = new Project();
    }

    public function index() {
        $this->requireAuth();
        $tasks = $this->task->allWithRelations();
        $stats = $this->task->getStats();
        $title = 'Tasks';
        $this->view('tasks/index', compact('tasks', 'stats', 'title'));
    }

    public function create() {
        $this->requireAuth();
        $projects = $this->project->all('name', 'ASC');
        $title    = 'New Task';
        $this->view('tasks/create', compact('projects', 'title'));
    }

    public function store() {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'project_id'  => $this->post('project_id') ?: null,
            'title'       => $this->post('title'),
            'description' => $this->post('description'),
            'assigned_to' => $this->post('assigned_to') ?: null,
            'status'      => $this->post('status', 'todo'),
            'priority'    => $this->post('priority', 'medium'),
            'due_date'    => $this->post('due_date')    ?: null,
            'created_by'  => Auth::id(),
        ];

        if (empty($data['title'])) {
            flash('error', 'Task title is required.');
            redirect('tasks/create');
            return;
        }

        $id = $this->task->create($data);
        flash('success', 'Task created.');
        redirect('tasks/' . $id);
    }

    public function show($id) {
        $this->requireAuth();
        $task  = $this->task->find($id);
        if (!$task) { redirect('tasks'); return; }
        $title = $task['title'];
        $this->view('tasks/show', compact('task', 'title'));
    }

    public function edit($id) {
        $this->requireAuth();
        $task     = $this->task->find($id);
        if (!$task) { redirect('tasks'); return; }
        $projects = $this->project->all('name', 'ASC');
        $title    = 'Edit Task';
        $this->view('tasks/edit', compact('task', 'projects', 'title'));
    }

    public function update($id) {
        $this->requireAuth();
        verifyCsrf();

        $data = [
            'project_id'  => $this->post('project_id') ?: null,
            'title'       => $this->post('title'),
            'description' => $this->post('description'),
            'assigned_to' => $this->post('assigned_to') ?: null,
            'status'      => $this->post('status'),
            'priority'    => $this->post('priority'),
            'due_date'    => $this->post('due_date')    ?: null,
        ];

        $this->task->update($id, $data);
        flash('success', 'Task updated.');
        redirect('tasks/' . $id);
    }

    public function updateStatus($id) {
        $this->requireAuth();
        verifyCsrf();
        $status = $this->post('status');
        $allowed = ['todo','in_progress','review','done','blocked'];
        if (in_array($status, $allowed)) {
            $this->task->update($id, ['status' => $status]);
        }
        $this->json(['success' => true]);
    }

    public function delete($id) {
        $this->requireAuth();
        verifyCsrf();
        $this->task->delete($id);
        flash('success', 'Task deleted.');
        redirect('tasks');
    }
}