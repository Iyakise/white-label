<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Register patient</h1>
        <p class="nx-page-sub">Add a new patient record</p>
    </div>
    <a href="<?= publicUrl('patients') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<form method="POST" action="<?= publicUrl('patients/create') ?>">
    <?= csrfField() ?>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Personal information
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">First name <span style="color:#DC2626">*</span></label>
                        <input type="text" name="first_name" class="form-control" required autofocus>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last name <span style="color:#DC2626">*</span></label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date of birth</label>
                        <input type="date" name="date_of_birth" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">— Select —</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Blood group</label>
                        <select name="blood_group" class="form-select">
                            <option value="">— Select —</option>
                            <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                            <option value="<?= $bg ?>"><?= $bg ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Emergency contact
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Contact name</label>
                        <input type="text" name="emergency_contact" class="form-control"
                               placeholder="Full name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact phone</label>
                        <input type="text" name="emergency_phone" class="form-control">
                    </div>
                </div>
            </div>

            <div class="nx-card mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"
                          placeholder="Allergies, existing conditions, special notes..."></textarea>
            </div>

            <div style="display:flex; gap:10px">
                <button type="submit" class="btn" style="
                    background:#4F46E5; color:#fff; border-radius:8px;
                    padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                    <i class="ti ti-check"></i> Register patient
                </button>
                <a href="<?= publicUrl('patients') ?>" class="btn" style="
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