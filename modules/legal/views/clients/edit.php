<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit client</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($client['name']) ?></p>
    </div>
    <a href="<?= publicUrl('clients/'.$client['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:560px">
    <form method="POST" action="<?= publicUrl('clients/'.$client['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($client['name']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Client type</label>
                    <select name="client_type" class="form-select">
                        <option value="individual"
                            <?= $client['client_type']==='individual'?'selected':'' ?>>
                            Individual
                        </option>
                        <option value="company"
                            <?= $client['client_type']==='company'?'selected':'' ?>>
                            Company
                        </option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($client['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($client['phone'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Company</label>
                    <input type="text" name="company" class="form-control"
                           value="<?= htmlspecialchars($client['company'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">ID number</label>
                    <input type="text" name="id_number" class="form-control"
                           value="<?= htmlspecialchars($client['id_number'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= $client['is_active']?'selected':'' ?>>Active</option>
                        <option value="0" <?= !$client['is_active']?'selected':'' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control"
                           value="<?= htmlspecialchars($client['address'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"><?=
                        htmlspecialchars($client['notes'] ?? '')
                    ?></textarea>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
            <a href="<?= publicUrl('clients/'.$client['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <?php if (isAdmin()): ?>
            <form method="POST"
                  action="<?= publicUrl('clients/'.$client['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this client?')">
                <?= csrfField() ?>
                <button type="submit" class="btn" style="
                    background:#FEF2F2; color:#DC2626; border-radius:8px;
                    padding:0.55rem 1rem; font-size:0.875rem; border:none">
                    <i class="ti ti-trash"></i> Delete
                </button>
            </form>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';