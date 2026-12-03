<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Add lawyer</h1>
        <p class="nx-page-sub">Register a new lawyer to the practice</p>
    </div>
    <a href="<?= publicUrl('lawyers') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:540px">
    <form method="POST" action="<?= publicUrl('lawyers/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control" required autofocus
                           placeholder="e.g. Iyakise Raphael">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization" class="form-control"
                           placeholder="e.g. Corporate Law, Criminal Defense, Family Law">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bar number</label>
                    <input type="text" name="bar_number" class="form-control"
                           placeholder="Bar association number">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Call to bar date</label>
                    <input type="date" name="call_to_bar_date" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" class="form-control" rows="3"
                              placeholder="Brief professional background..."></textarea>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Add lawyer
            </button>
            <a href="<?= publicUrl('lawyers') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';