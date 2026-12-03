<?php
$title   = 'Database Setup';
$old     = json_decode(flash('old') ?? '{}', true);
ob_start();
?>
<div class="step-indicator">
    <div class="step-dot active"></div>
    <div class="step-dot"></div>
    <div class="step-dot"></div>
    <div class="step-dot"></div>
</div>
<div class="setup-title">Database connection</div>
<div class="setup-sub">Step 1 of 4 — Connect Nexora to your MySQL database</div>

<form method="POST" action="<?= publicUrl('install/database') ?>">
    <?= csrfField() ?>
    <div class="mb-3">
        <label class="form-label">Database host</label>
        <input type="text" name="db_host" class="form-control"
               value="<?= htmlspecialchars($old['host'] ?? 'localhost') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Database username</label>
        <input type="text" name="db_user" class="form-control"
               value="<?= htmlspecialchars($old['user'] ?? 'root') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Database password</label>
        <input type="password" name="db_pass" class="form-control"
               placeholder="Leave blank if none">
    </div>
    <div class="mb-4">
        <label class="form-label">Database name</label>
        <input type="text" name="db_name" class="form-control"
               value="<?= htmlspecialchars($old['name'] ?? 'nexora') ?>">
        <div class="form-text">Will be created automatically if it doesn't exist.</div>
    </div>
    <button type="submit" class="btn btn-nexora">
        Test connection &amp; continue <i class="ti ti-arrow-right"></i>
    </button>
</form>
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/setup.php';