<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit task</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($task['title']) ?></p>
    </div>
    <a href="<?= publicUrl('tasks/'.$task['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:640px">
    <form method="POST" action="<?= publicUrl('tasks/'.$task['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Task title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control"
                       value="<?= htmlspecialchars($task['title']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?=
                    htmlspecialchars($task['description'] ?? '')
                ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Project</label>
                <select name="project_id" class="form-select">
                    <option value="">— No project —</option>
                    <?php foreach ($projects as $p): ?>
                    <option value="<?= $p['id'] ?>"
                        <?= $p['id'] == $task['project_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (['todo','in_progress','review','done','blocked'] as $st): ?>
                        <option value="<?= $st ?>"
                            <?= $task['status']===$st ? 'selected' : '' ?>>
                            <?= ucfirst(str_replace('_',' ',$st)) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        <?php foreach (['low','medium','high','critical'] as $pr): ?>
                        <option value="<?= $pr ?>"
                            <?= $task['priority']===$pr ? 'selected' : '' ?>>
                            <?= ucfirst($pr) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Due date</label>
                    <input type="date" name="due_date" class="form-control"
                           value="<?= $task['due_date'] ?? '' ?>">
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
            <a href="<?= publicUrl('tasks/'.$task['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <form method="POST" action="<?= publicUrl('tasks/'.$task['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this task?')">
                <?= csrfField() ?>
                <button type="submit" class="btn" style="
                    background:#FEF2F2; color:#DC2626; border-radius:8px;
                    padding:0.55rem 1rem; font-size:0.875rem; border:none">
                    <i class="ti ti-trash"></i> Delete
                </button>
            </form>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';