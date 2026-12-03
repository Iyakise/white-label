<?php ob_start();
$preProperty = $_GET['property_id'] ?? '';
$preLead     = $_GET['lead_id']     ?? '';
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Schedule viewing</h1>
        <p class="nx-page-sub">Book a property viewing appointment</p>
    </div>
    <a href="<?= publicUrl('viewings') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:580px">
    <form method="POST" action="<?= publicUrl('viewings/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Property <span style="color:#DC2626">*</span></label>
                    <select name="property_id" class="form-select" required>
                        <option value="">— Select property —</option>
                        <?php foreach ($properties as $p): ?>
                        <option value="<?= $p['id'] ?>"
                            <?= $p['id'] == $preProperty ? 'selected' : '' ?>>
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
                            <?= $l['id'] == $preLead ? 'selected' : '' ?>>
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
                        <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="viewing_date" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Time</label>
                    <input type="time" name="viewing_time" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="scheduled" selected>Scheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="no_show">No show</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Access instructions, special requirements..."></textarea>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Schedule viewing
            </button>
            <a href="<?= publicUrl('viewings') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';