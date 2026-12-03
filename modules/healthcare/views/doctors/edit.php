<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit doctor</h1>
        <p class="nx-page-sub">Dr. <?= htmlspecialchars($doctor['name']) ?></p>
    </div>
    <a href="<?= publicUrl('doctors/'.$doctor['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:540px">
    <form method="POST" action="<?= publicUrl('doctors/'.$doctor['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                <input type="text" name="name" class="form-control" required
                       value="<?= htmlspecialchars($doctor['name']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Specialization</label>
                <input type="text" name="specialization" class="form-control"
                       value="<?= htmlspecialchars($doctor['specialization'] ?? '') ?>">
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($doctor['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($doctor['phone'] ?? '') ?>">
                </div>
            </div>
            <div class="mt-3 mb-3">
                <label class="form-label">License number</label>
                <input type="text" name="license_no" class="form-control"
                       value="<?= htmlspecialchars($doctor['license_no'] ?? '') ?>">
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" <?= $doctor['is_active'] ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= !$doctor['is_active'] ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
            <a href="<?= publicUrl('doctors/'.$doctor['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <?php if (isAdmin()): ?>
            <form method="POST"
                  action="<?= publicUrl('doctors/'.$doctor['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Remove this doctor?')">
                <?= csrfField() ?>
                <button type="submit" class="btn" style="
                    background:#FEF2F2; color:#DC2626; border-radius:8px;
                    padding:0.55rem 1rem; font-size:0.875rem; border:none">
                    <i class="ti ti-trash"></i> Remove
                </button>
            </form>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';