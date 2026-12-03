<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Open new case</h1>
        <p class="nx-page-sub">Create a new legal case file</p>
    </div>
    <a href="<?= publicUrl('cases') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="<?= publicUrl('cases/create') ?>">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Case details
                </div>
                <div class="mb-3">
                    <label class="form-label">Case title <span style="color:#DC2626">*</span></label>
                    <input type="text" name="title" class="form-control" required autofocus
                           placeholder="e.g. Smith vs Johnson — Property Dispute">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Brief overview of the case..."></textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <select name="client_id" class="form-select">
                            <option value="">— Select client —</option>
                            <?php foreach ($clients as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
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
                            <option value="<?= $lw['id'] ?>">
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
                            <option value="<?= $v ?>"><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="open" selected>Open</option>
                            <option value="in_progress">In progress</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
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
                               placeholder="e.g. Federal High Court Uyo, Akwa Ibom State">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Court date</label>
                        <input type="date" name="court_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date opened</label>
                        <input type="date" name="opened_date" class="form-control"
                               value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"
                          placeholder="Additional notes, strategy, observations..."></textarea>
            </div>

            <div style="display:flex; gap:10px">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Open case
                </button>
                <a href="<?= publicUrl('cases') ?>" class="btn" style="
                    background:#F3F4F6; color:#374151; border-radius:8px;
                    padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                    text-decoration:none">Cancel</a>
            </div>
        </div>
    </div>
</form>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';