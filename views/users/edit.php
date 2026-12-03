<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit user</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($user['name']) ?></p>
    </div>
    <a href="<?= publicUrl('users') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back to users
    </a>
</div>

<div style="max-width:540px">
    <form method="POST" action="<?= publicUrl('users/'.$user['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                <input type="text" name="name" class="form-control" required
                       value="<?= htmlspecialchars($user['name']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email address <span style="color:#DC2626">*</span></label>
                <input type="email" name="email" class="form-control" required
                       value="<?= htmlspecialchars($user['email']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">New password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Leave blank to keep current password">
                <div class="form-text">Minimum 8 characters if changing.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <?php foreach (['user','admin','superadmin'] as $r): ?>
                    <option value="<?= $r ?>"
                        <?= $user['role'] === $r ? 'selected' : '' ?>>
                        <?= ucfirst($r) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-0">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" <?= $user['is_active'] ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= !$user['is_active'] ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
            <a href="<?= publicUrl('users') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <?php if ($user['id'] != Auth::id()): ?>
            <form method="POST"
                  action="<?= publicUrl('users/delete/'.$user['id']) ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this user permanently?')">
                <?= csrfField() ?>
                <button type="submit" class="btn" style="
                    background:#FEF2F2; color:#DC2626; border-radius:8px;
                    padding:0.55rem 1rem; font-size:0.875rem; border:none">
                    <i class="ti ti-trash"></i> Delete user
                </button>
            </form>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';