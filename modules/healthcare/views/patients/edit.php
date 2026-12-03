<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit patient</h1>
        <p class="nx-page-sub">
            <?= htmlspecialchars($patient['first_name'].' '.$patient['last_name']) ?>
        </p>
    </div>
    <a href="<?= publicUrl('patients/'.$patient['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="<?= publicUrl('patients/'.$patient['id'].'/edit') ?>">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Personal information
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">First name <span style="color:#DC2626">*</span></label>
                        <input type="text" name="first_name" class="form-control" required
                               value="<?= htmlspecialchars($patient['first_name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last name <span style="color:#DC2626">*</span></label>
                        <input type="text" name="last_name" class="form-control" required
                               value="<?= htmlspecialchars($patient['last_name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($patient['email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="<?= htmlspecialchars($patient['phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date of birth</label>
                        <input type="date" name="date_of_birth" class="form-control"
                               value="<?= $patient['date_of_birth'] ?? '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">— Select —</option>
                            <?php foreach (['male','female','other'] as $g): ?>
                            <option value="<?= $g ?>"
                                <?= ($patient['gender'] ?? '') === $g ? 'selected' : '' ?>>
                                <?= ucfirst($g) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Blood group</label>
                        <select name="blood_group" class="form-select">
                            <option value="">— Select —</option>
                            <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                            <option value="<?= $bg ?>"
                                <?= ($patient['blood_group'] ?? '') === $bg ? 'selected' : '' ?>>
                                <?= $bg ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control"
                               value="<?= htmlspecialchars($patient['address'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Emergency contact
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Contact name</label>
                        <input type="text" name="emergency_contact" class="form-control"
                               value="<?= htmlspecialchars($patient['emergency_contact'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact phone</label>
                        <input type="text" name="emergency_phone" class="form-control"
                               value="<?= htmlspecialchars($patient['emergency_phone'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"><?=
                    htmlspecialchars($patient['notes'] ?? '')
                ?></textarea>
            </div>

            <div style="display:flex; gap:10px; align-items:center">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Save changes
                </button>
                <a href="<?= publicUrl('patients/'.$patient['id']) ?>" class="btn" style="
                    background:#F3F4F6; color:#374151; border-radius:8px;
                    padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                    text-decoration:none">Cancel</a>
                <?php if (isAdmin()): ?>
                <form method="POST"
                      action="<?= publicUrl('patients/'.$patient['id'].'/delete') ?>"
                      style="margin-left:auto"
                      onsubmit="return confirm('Delete this patient record permanently?')">
                    <?= csrfField() ?>
                    <button type="submit" class="btn" style="
                        background:#FEF2F2; color:#DC2626; border-radius:8px;
                        padding:0.55rem 1rem; font-size:0.875rem; border:none">
                        <i class="ti ti-trash"></i> Delete
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';