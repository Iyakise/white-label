<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Add agent</h1>
        <p class="nx-page-sub">Register a new real estate agent</p>
    </div>
    <a href="<?= publicUrl('agents') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:500px">
    <form method="POST" action="<?= publicUrl('agents/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                <input type="text" name="name" class="form-control" required autofocus>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
            </div>
            <div class="mt-3 mb-3">
                <label class="form-label">License number</label>
                <input type="text" name="license_no" class="form-control"
                       placeholder="Real estate license number">
            </div>
            <div>
                <label class="form-label">Bio</label>
                <textarea name="bio" class="form-control" rows="3"
                          placeholder="Short bio or specialization..."></textarea>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Add agent
            </button>
            <a href="<?= publicUrl('agents') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';