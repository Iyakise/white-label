<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New client</h1>
        <p class="nx-page-sub">Add a new client to Nexora</p>
    </div>
    <a href="<?= publicUrl('clients') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:580px">
    <form method="POST" action="<?= publicUrl('clients/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control" required autofocus
                           placeholder="e.g. Emeka Okonkwo">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Company</label>
                    <input type="text" name="company" class="form-control"
                           placeholder="e.g. Okonkwo & Sons Ltd">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="email@company.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           placeholder="+234 800 000 0000">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control"
                           placeholder="Client address">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"
                              placeholder="Any relevant notes about this client..."></textarea>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Create client
            </button>
            <a href="<?= publicUrl('clients') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';