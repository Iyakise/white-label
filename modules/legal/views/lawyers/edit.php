<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit lawyer</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($lawyer['name']) ?></p>
    </div>
    <a href="<?= publicUrl('lawyers/'.$lawyer['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:540px">
    <form method="POST" action="<?= publicUrl('lawyers/'.$lawyer['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($lawyer['name']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($lawyer['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($lawyer['phone'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization" class="form-control"
                           value="<?= htmlspecialchars($lawyer['specialization'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bar number</label>
                    <input type="text" name="bar_number" class="form-control"
                           value="<?= htmlspecialchars($lawyer['bar_number'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Call to bar date</label>
                    <input type="date" name="call_to_bar_date" class="form-control"
                           value="<?= $lawyer['call_to_bar_date'] ?? '' ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" class="form-control" rows="3"><?=
                        htmlspecialchars($lawyer['bio'] ?? '')
                    ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= $lawyer['is_active'] ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= !$lawyer['is_active'] ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
            <a href="<?= publicUrl('lawyers/'.$lawyer['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <?php if (isAdmin()): ?>
            <form method="POST"
                  action="<?= publicUrl('lawyers/'.$lawyer['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Remove this lawyer?')">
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