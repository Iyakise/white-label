<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit viewing</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($viewing['property_title'] ?? '') ?></p>
    </div>
    <a href="<?= publicUrl('viewings/'.$viewing['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:580px">
    <form method="POST" action="<?= publicUrl('viewings/'.$viewing['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Property</label>
                    <select name="property_id" class="form-select">
                        <option value="">— Select property —</option>
                        <?php foreach ($properties as $p): ?>
                        <option value="<?= $p['id'] ?>"
                            <?= $p['id'] == $viewing['property_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['title']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lead</label>
                    <select name="lead_id" class="form-select">
                        <option value="">— Select lead —</option>
                        <?php foreach ($leads as $l): ?>
                        <option value="<?= $l['id'] ?>"
                            <?= $l['id'] == $viewing['lead_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($l['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Agent</label>
                    <select name="agent_id" class="form-select">
                        <option value="">— Select agent —</option>
                        <?php foreach ($agents as $a): ?>
                        <option value="<?= $a['id'] ?>"
                            <?= $a['id'] == $viewing['agent_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="viewing_date" class="form-control"
                           value="<?= $viewing['viewing_date'] ?? '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time</label>
                    <input type="time" name="viewing_time" class="form-control"
                           value="<?= $viewing['viewing_time'] ?? '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (['scheduled','completed','cancelled','no_show'] as $s): ?>
                        <option value="<?= $s ?>"
                            <?= $viewing['status'] === $s ? 'selected' : '' ?>>
                            <?= ucfirst(str_replace('_',' ',$s)) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"><?=
                        htmlspecialchars($viewing['notes'] ?? '')
                    ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Feedback</label>
                    <textarea name="feedback" class="form-control" rows="2"
                              placeholder="Lead's feedback after the viewing..."><?=
                        htmlspecialchars($viewing['feedback'] ?? '')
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
            <a href="<?= publicUrl('viewings/'.$viewing['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <form method="POST"
                  action="<?= publicUrl('viewings/'.$viewing['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this viewing?')">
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