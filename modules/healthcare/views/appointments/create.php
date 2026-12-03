<?php ob_start();
$prePatient = $_GET['patient_id'] ?? '';
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New appointment</h1>
        <p class="nx-page-sub">Schedule a patient appointment</p>
    </div>
    <a href="<?= publicUrl('appointments') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:640px">
    <form method="POST" action="<?= publicUrl('appointments/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control" required autofocus
                       placeholder="e.g. General checkup, Follow-up consultation">
            </div>
            <div class="row g-3">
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
                            <?= $d['specialization'] ? '('.$d['specialization'].')' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="appointment_date" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time</label>
                    <input type="time" name="appointment_time" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Duration</label>
                    <select name="duration_mins" class="form-select">
                        <option value="15">15 min</option>
                        <option value="30" selected>30 min</option>
                        <option value="45">45 min</option>
                        <option value="60">1 hour</option>
                        <option value="90">1.5 hrs</option>
                        <option value="120">2 hours</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="scheduled" selected>Scheduled</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="no_show">No show</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="low">Low</option>
                        <option value="normal" selected>Normal</option>
                        <option value="urgent">Urgent</option>
                        <option value="emergency">Emergency</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="description" class="form-control" rows="2"
                              placeholder="Reason for visit, special instructions..."></textarea>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Schedule appointment
            </button>
            <a href="<?= publicUrl('appointments') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';