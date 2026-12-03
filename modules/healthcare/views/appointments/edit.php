<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit appointment</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($appointment['title']) ?></p>
    </div>
    <a href="<?= publicUrl('appointments/'.$appointment['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:640px">
    <form method="POST" action="<?= publicUrl('appointments/'.$appointment['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control" required
                       value="<?= htmlspecialchars($appointment['title']) ?>">
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Patient</label>
                    <select name="patient_id" class="form-select">
                        <option value="">— Select patient —</option>
                        <?php foreach ($patients as $p): ?>
                        <option value="<?= $p['id'] ?>"
                            <?= $p['id'] == $appointment['patient_id'] ? 'selected' : '' ?>>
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
                            <?= $d['id'] == $appointment['doctor_id'] ? 'selected' : '' ?>>
                            Dr. <?= htmlspecialchars($d['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date</label>
                    <input type="date" name="appointment_date" class="form-control"
                           value="<?= $appointment['appointment_date'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time</label>
                    <input type="time" name="appointment_time" class="form-control"
                           value="<?= $appointment['appointment_time'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Duration</label>
                    <select name="duration_mins" class="form-select">
                        <?php foreach ([15,30,45,60,90,120] as $d): ?>
                        <option value="<?= $d ?>"
                            <?= $appointment['duration_mins'] == $d ? 'selected' : '' ?>>
                            <?= $d < 60 ? $d.' min' : ($d/60).' hr'.($d>60?'s':'') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (['scheduled','confirmed','completed','cancelled','no_show'] as $s): ?>
                        <option value="<?= $s ?>"
                            <?= $appointment['status'] === $s ? 'selected' : '' ?>>
                            <?= ucfirst(str_replace('_',' ',$s)) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        <?php foreach (['low','normal','urgent','emergency'] as $p): ?>
                        <option value="<?= $p ?>"
                            <?= $appointment['priority'] === $p ? 'selected' : '' ?>>
                            <?= ucfirst($p) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="description" class="form-control" rows="2"><?=
                        htmlspecialchars($appointment['description'] ?? '')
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
            <a href="<?= publicUrl('appointments/'.$appointment['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <form method="POST"
                  action="<?= publicUrl('appointments/'.$appointment['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this appointment?')">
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