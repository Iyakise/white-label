<?php
$title = 'Reconnect Database';
$error = flash('error');
ob_start();
?>
<div class="setup-title">Database connection lost</div>
<div class="setup-sub">
    Nexora is already installed, but it can't reach the database using the
    credentials currently saved on this server. This usually happens when a
    project folder is copied from one server to another (for example, from a
    local development environment) without updating the live database
    details. Enter the correct details for <strong>this</strong> server below
    — your existing data and settings will not be affected.
</div>

<?php if ($error): ?>
    <div class="alert alert-danger" style="margin-bottom:1rem;"><?= $error ?></div>
<?php endif; ?>

<form method="POST" action="<?= publicUrl('install/reconnect') ?>">
    <?= csrfField() ?>
    <div class="mb-3">
        <label class="form-label">Database host</label>
        <input type="text" name="db_host" class="form-control" value="localhost">
    </div>
    <div class="mb-3">
        <label class="form-label">Database username</label>
        <input type="text" name="db_user" class="form-control" value="">
    </div>
    <div class="mb-3">
        <label class="form-label">Database password</label>
        <input type="password" name="db_pass" class="form-control" placeholder="Leave blank if none">
    </div>
    <div class="mb-4">
        <label class="form-label">Database name</label>
        <input type="text" name="db_name" class="form-control" value="">
        <div class="form-text">Must already exist on this server — it will not be created automatically here.</div>
    </div>
    <button type="submit" class="btn btn-nexora">
        Reconnect <i class="ti ti-plug-connected"></i>
    </button>
</form>
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/setup.php';
