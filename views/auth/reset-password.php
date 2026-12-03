<?php $title = 'Reset password'; ob_start(); ?>

<div class="setup-logo">
    <i class="ti ti-layers-intersect"></i> Nexora
</div>

<?php if (hasFlash('error')): ?>
    <div style="background:#FEF2F2; color:#B91C1C; padding:0.75rem 1rem;
                 border-radius:8px; font-size:0.875rem; margin-bottom:1rem;
                 border:1px solid #FECACA">
        <?= flash('error') ?>
    </div>
<?php endif; ?>

<div class="setup-title">Set a new password</div>
<div class="setup-sub">
    Choose a strong password with at least 8 characters.
</div>

<form method="POST" action="<?= publicUrl('reset-password') ?>">
    <?= csrfField() ?>
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <div class="mb-3">
        <label class="form-label">New password</label>
        <input type="password" name="password" class="form-control"
               placeholder="Minimum 8 characters" required autofocus>
    </div>
    <div class="mb-4">
        <label class="form-label">Confirm new password</label>
        <input type="password" name="password_confirm" class="form-control"
               placeholder="Repeat new password" required>
    </div>
    <button type="submit" class="btn-nexora">
        <i class="ti ti-lock-check"></i> Reset password
    </button>
    <div style="text-align:center; margin-top:1.25rem">
        <a href="<?= publicUrl('login') ?>"
           style="font-size:0.85rem; color:#6B7280; text-decoration:none">
            <i class="ti ti-arrow-left"></i> Back to login
        </a>
    </div>
</form>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/setup.php';