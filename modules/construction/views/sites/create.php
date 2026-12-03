<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New site</h1>
        <p class="nx-page-sub">Add a construction site location</p>
    </div>
    <a href="<?= publicUrl('sites') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:580px">
    <form method="POST" action="<?= publicUrl('sites/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Site name <span style="color:#DC2626">*</span></label>
                <input type="text" name="name" class="form-control"
                       placeholder="e.g. Lekki Phase 2 Site" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control"
                       placeholder="Street address">
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" placeholder="Lagos">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" placeholder="Nigeria">
                </div>
            </div>
            <div class="mt-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"
                          placeholder="Access info, contact person, special instructions..."></textarea>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Create site
            </button>
            <a href="<?= publicUrl('sites') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';