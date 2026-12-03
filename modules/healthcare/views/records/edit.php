<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit record</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($record['title']) ?></p>
    </div>
    <a href="<?= publicUrl('records/'.$record['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="<?= publicUrl('records/'.$record['id'].'/edit') ?>">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="nx-card mb-3">
                <div class="mb-3">
                    <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                    <input type="text" name="title" class="form-control" required
                           value="<?= htmlspecialchars($record['title']) ?>">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Patient</label>
                        <select name="patient_id" class="form-select">
                            <option value="">— Select patient —</option>
                            <?php foreach ($patients as $p): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= $p['id'] == $record['patient_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Doctor</label>
                        <select name="doctor_id" class="form-select">
                            <option value="">— Select doctor —</option>
                            <?php foreach ($doctors as $d): ?>
                            <option value="<?= $d['id'] ?>"
                                <?= $d['id'] == $record['doctor_id'] ? 'selected' : '' ?>>
                                Dr. <?= htmlspecialchars($d['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Record type</label>
                        <select name="record_type" class="form-select">
                            <?php foreach ([
                                'consultation'=>'Consultation',
                                'diagnosis'=>'Diagnosis',
                                'prescription'=>'Prescription',
                                'lab_result'=>'Lab result',
                                'surgery'=>'Surgery',
                                'vaccination'=>'Vaccination',
                                'other'=>'Other'
                            ] as $val => $label): ?>
                            <option value="<?= $val ?>"
                                <?= $record['record_type'] === $val ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Record date</label>
                        <input type="date" name="record_date" class="form-control"
                               value="<?= $record['record_date'] ?? '' ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?=
                        htmlspecialchars($record['description'] ?? '')
                    ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Diagnosis</label>
                    <textarea name="diagnosis" class="form-control" rows="3"><?=
                        htmlspecialchars($record['diagnosis'] ?? '')
                    ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Prescription</label>
                    <textarea name="prescription" class="form-control" rows="3"><?=
                        htmlspecialchars($record['prescription'] ?? '')
                    ?></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"><?=
                        htmlspecialchars($record['notes'] ?? '')
                    ?></textarea>
                </div>
            </div>
            <div style="display:flex; gap:10px; align-items:center">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Save changes
                </button>
                <a href="<?= publicUrl('records/'.$record['id']) ?>" class="btn" style="
                    background:#F3F4F6; color:#374151; border-radius:8px;
                    padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                    text-decoration:none">Cancel</a>
                <?php if (isAdmin()): ?>
                <form method="POST"
                      action="<?= publicUrl('records/'.$record['id'].'/delete') ?>"
                      style="margin-left:auto"
                      onsubmit="return confirm('Delete this record permanently?')">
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