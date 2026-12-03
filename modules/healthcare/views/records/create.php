<?php ob_start();
$prePatient = $_GET['patient_id'] ?? '';
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New medical record</h1>
        <p class="nx-page-sub">Document a patient consultation, diagnosis or prescription</p>
    </div>
    <a href="<?= publicUrl('records') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="<?= publicUrl('records/create') ?>">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="nx-card mb-3">
                <div class="mb-3">
                    <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                    <input type="text" name="title" class="form-control" required autofocus
                           placeholder="e.g. Initial consultation, Blood test results">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Patient</label>
                        <select name="patient_id" class="form-select">
                            <option value="">— Select patient —</option>
                            <?php foreach ($patients as $p): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= $p['id'] == $prePatient ? 'selected' : '' ?>>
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
                            <option value="<?= $d['id'] ?>">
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
                            <option value="<?= $val ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Record date</label>
                        <input type="date" name="record_date" class="form-control"
                               value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Chief complaint, symptoms, observations..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Diagnosis</label>
                    <textarea name="diagnosis" class="form-control" rows="3"
                              placeholder="Clinical diagnosis, ICD codes if applicable..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Prescription</label>
                    <textarea name="prescription" class="form-control" rows="3"
                              placeholder="Medications, dosage, duration..."></textarea>
                </div>
                <div class="mb-0">
                    <label class="form-label">Additional notes</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Follow-up instructions, referrals..."></textarea>
                </div>
            </div>
            <div style="display:flex; gap:10px">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Save record
                </button>
                <a href="<?= publicUrl('records') ?>" class="btn" style="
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