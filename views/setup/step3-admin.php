<?php
$title = 'Admin Account';
$old   = json_decode(flash('old') ?? '{}', true);
ob_start();
?>
<div class="step-indicator">
    <div class="step-dot done"></div>
    <div class="step-dot done"></div>
    <div class="step-dot active"></div>
    <div class="step-dot"></div>
</div>
<div class="setup-title">Create your admin account</div>
<div class="setup-sub">Step 3 of 4 — This will be the superadmin account for Nexora</div>

<form method="POST" action="<?= publicUrl('install/admin') ?>">
    <?= csrfField() ?>
    <div class="mb-3">
        <label class="form-label">Full name</label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="Minimum 8 characters" required>
    </div>
    <div class="mb-4">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirm" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-nexora">
        Create account &amp; install <i class="ti ti-rocket"></i>
    </button>
</form>
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/setup.php';