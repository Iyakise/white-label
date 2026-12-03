<?php $title = 'Forgot password'; ob_start(); ?>

<!-- <div class="setup-logo">
    <i class="ti ti-layers-intersect"></i> Nexora
</div> -->

<?php if (hasFlash('error')): ?>
    <div style="background:#FEF2F2; color:#B91C1C; padding:0.75rem 1rem;
                 border-radius:8px; font-size:0.875rem; margin-bottom:1rem;
                 border:1px solid #FECACA">
        <?= flash('error') ?>
    </div>
<?php endif; ?>

<?php if (hasFlash('success')): ?>
    <div style="background:#F0FDF4; color:#15803D; padding:0.75rem 1rem;
                 border-radius:8px; font-size:0.875rem; margin-bottom:1rem;
                 border:1px solid #BBF7D0">
        <i class="ti ti-circle-check"></i> <?= flash('success') ?>
    </div>
<?php endif; ?>

<?php if (hasFlash('info')): ?>
    <div style="background:#EEF2FF; color:#3730A3; padding:0.75rem 1rem;
                 border-radius:8px; font-size:0.875rem; margin-bottom:1rem;
                 border:1px solid #C7D2FE">
        <i class="ti ti-info-circle"></i> <?= flash('info') ?>
    </div>
<?php endif; ?>

<div class="setup-title">Forgot your password?</div>
<div class="setup-sub">
    Enter your email address and we will send you a reset link.
</div>

<form method="POST" action="<?= publicUrl('forgot-password') ?>">
    <?= csrfField() ?>
    <div class="mb-4">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control"
               placeholder="your@email.com" required autofocus>
    </div>
    <button type="submit" class="btn-nexora">
        <i class="ti ti-send"></i> Send reset link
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