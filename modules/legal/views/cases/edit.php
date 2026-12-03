<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit case</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($case['title']) ?></p>
    </div>
    <a href="<?= publicUrl('cases/'.$case['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="<?= publicUrl('cases/'.$case['id'].'/edit') ?>">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="nx-card mb-3">
                <div class="mb-3">
                    <label class="form-label">Case title <span style="color:#DC2626">*</span></label>
                    <input type="text" name="title" class="form-control" required
                           value="<?= htmlspecialchars($case['title']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?=
                        htmlspecialchars($case['description'] ?? '')
                    ?></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <select name="client_id" class="form-select">
                            <option value="">— Select client —</option>
                            <?php foreach ($clients as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= $c['id'] == $case['client_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Assigned lawyer</label>
                        <select name="lawyer_id" class="form-select">
                            <option value="">— Select lawyer —</option>
                            <?php
                            $db = getDB();
                            $allLawyers = $db->query(
                                "SELECT id, name, specialization FROM legal_lawyers
                                WHERE is_active = 1 ORDER BY name ASC"
                            )->fetchAll();
                            foreach ($allLawyers as $lw): ?>
                            <option value="<?= $lw['id'] ?>"
                                <?= $lw['id'] == ($case['lawyer_id'] ?? '') ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lw['name']) ?>
                                <?= $lw['specialization'] ? '('.$lw['specialization'].')' : '' ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Case type</label>
                        <select name="case_type" class="form-select">
                            <?php foreach ([
                                'civil'=>'Civil','criminal'=>'Criminal',
                                'family'=>'Family','corporate'=>'Corporate',
                                'property'=>'Property','employment'=>'Employment',
                                'immigration'=>'Immigration','other'=>'Other'
                            ] as $v=>$l): ?>
                            <option value="<?= $v ?>" <?= $case['case_type']===$v?'selected':'' ?>>
                                <?= $l ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach ([
                                'open','in_progress','pending','closed','won','lost','settled'
                            ] as $s): ?>
                            <option value="<?= $s ?>" <?= $case['status']===$s?'selected':'' ?>>
                                <?= ucfirst(str_replace('_',' ',$s)) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <?php foreach (['low','medium','high','urgent'] as $p): ?>
                            <option value="<?= $p ?>" <?= $case['priority']===$p?'selected':'' ?>>
                                <?= ucfirst($p) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Court information
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Court name</label>
                        <input type="text" name="court_name" class="form-control"
                               value="<?= htmlspecialchars($case['court_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Court date</label>
                        <input type="date" name="court_date" class="form-control"
                               value="<?= $case['court_date'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date opened</label>
                        <input type="date" name="opened_date" class="form-control"
                               value="<?= $case['opened_date'] ?? '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date closed</label>
                        <input type="date" name="closed_date" class="form-control"
                               value="<?= $case['closed_date'] ?? '' ?>">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"><?=
                    htmlspecialchars($case['notes'] ?? '')
                ?></textarea>
            </div>

            <div style="display:flex; gap:10px; align-items:center">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Save changes
                </button>
                <a href="<?= publicUrl('cases/'.$case['id']) ?>" class="btn" style="
                    background:#F3F4F6; color:#374151; border-radius:8px;
                    padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                    text-decoration:none">Cancel</a>
                <?php if (isAdmin()): ?>
                <form method="POST"
                      action="<?= publicUrl('cases/'.$case['id'].'/delete') ?>"
                      style="margin-left:auto"
                      onsubmit="return confirm('Delete this case permanently?')">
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