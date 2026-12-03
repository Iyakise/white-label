<?php
$old = json_decode(flash('old') ?? '{}', true);
ob_start();
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New user</h1>
        <p class="nx-page-sub">Create a new team member account</p>
    </div>
    <a href="<?= publicUrl('users') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back to users
    </a>
</div>

<div style="max-width:540px">
    <form method="POST" action="<?= publicUrl('users/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                <input type="text" name="name" class="form-control" required autofocus
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                       placeholder="e.g. John Doe">
            </div>
            <div class="mb-3">
                <label class="form-label">Email address <span style="color:#DC2626">*</span></label>
                <input type="email" name="email" class="form-control" required
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                       placeholder="john@company.com">
            </div>
            <div class="mb-3">
                <label class="form-label">Password <span style="color:#DC2626">*</span></label>
                <input type="password" name="password" class="form-control" required
                       placeholder="Minimum 8 characters">
            </div>
            <div class="mb-0">
                <label class="form-label">Role <span style="color:#DC2626">*</span></label>
                <select name="role" class="form-select">
                    <option value="user"
                        <?= ($old['role'] ?? 'user') === 'user' ? 'selected' : '' ?>>
                        User — standard access
                    </option>
                    <option value="admin"
                        <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>
                        Admin — manage users & settings
                    </option>
                    <option value="superadmin"
                        <?= ($old['role'] ?? '') === 'superadmin' ? 'selected' : '' ?>>
                        Super Admin — full access
                    </option>
                </select>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Create user
            </button>
            <a href="<?= publicUrl('users') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';