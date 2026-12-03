<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit lead</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($lead['name']) ?></p>
    </div>
    <a href="<?= publicUrl('leads/'.$lead['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:580px">
    <form method="POST" action="<?= publicUrl('leads/'.$lead['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($lead['name']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($lead['phone'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($lead['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Interest</label>
                    <select name="interest" class="form-select">
                        <?php foreach (['buying','renting','selling','investing'] as $i): ?>
                        <option value="<?= $i ?>" <?= $lead['interest']===$i?'selected':'' ?>>
                            <?= ucfirst($i) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (['new','contacted','qualified','negotiating','closed','lost'] as $s): ?>
                        <option value="<?= $s ?>" <?= $lead['status']===$s?'selected':'' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Min budget</label>
                    <div style="position:relative">
                        <span style="position:absolute; left:10px; top:50%;
                                     transform:translateY(-50%); color:#9CA3AF">$</span>
                        <input type="number" name="budget_min" class="form-control"
                               style="padding-left:1.75rem" min="0"
                               value="<?= $lead['budget_min'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max budget</label>
                    <div style="position:relative">
                        <span style="position:absolute; left:10px; top:50%;
                                     transform:translateY(-50%); color:#9CA3AF">$</span>
                        <input type="number" name="budget_max" class="form-control"
                               style="padding-left:1.75rem" min="0"
                               value="<?= $lead['budget_max'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Preferred area</label>
                    <input type="text" name="preferred_area" class="form-control"
                           value="<?= htmlspecialchars($lead['preferred_area'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Source</label>
                    <select name="source" class="form-select">
                        <?php foreach (['website','referral','walk_in','social_media','advertisement','other'] as $s): ?>
                        <option value="<?= $s ?>" <?= $lead['source']===$s?'selected':'' ?>>
                            <?= ucfirst(str_replace('_',' ',$s)) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assigned agent</label>
                    <select name="agent_id" class="form-select">
                        <option value="">— No agent —</option>
                        <?php foreach ($agents as $a): ?>
                        <option value="<?= $a['id'] ?>"
                            <?= $a['id'] == $lead['agent_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"><?=
                        htmlspecialchars($lead['notes'] ?? '')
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
            <a href="<?= publicUrl('leads/'.$lead['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <?php if (isAdmin()): ?>
            <form method="POST"
                  action="<?= publicUrl('leads/'.$lead['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this lead?')">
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