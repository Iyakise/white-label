<?php ob_start();
$preselect = $_GET['project_id'] ?? '';
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New task</h1>
        <p class="nx-page-sub">Add a task to a project</p>
    </div>
    <a href="<?= publicUrl('tasks') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back to tasks
    </a>
</div>

<div style="max-width:640px">
    <form method="POST" action="<?= publicUrl('tasks/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Task title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control"
                       placeholder="e.g. Pour foundation slab — Block A" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"
                          placeholder="Details, requirements, notes..."></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Project</label>
                <select name="project_id" class="form-select">
                    <option value="">— No project —</option>
                    <?php foreach ($projects as $p): ?>
                    <option value="<?= $p['id'] ?>"
                        <?= $p['id'] == $preselect ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="todo" selected>To do</option>
                        <option value="in_progress">In progress</option>
                        <option value="review">Review</option>
                        <option value="done">Done</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Due date</label>
                    <input type="date" name="due_date" class="form-control">
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Create task
            </button>
            <a href="<?= publicUrl('tasks') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';