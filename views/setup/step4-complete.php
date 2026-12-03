<?php
$title = 'Installation Complete';
ob_start();
?>
<div class="step-indicator">
    <div class="step-dot done"></div>
    <div class="step-dot done"></div>
    <div class="step-dot done"></div>
    <div class="step-dot active"></div>
</div>

<div style="text-align:center; padding: 1rem 0;">
    <div style="font-size:3.5rem; color:#4F46E5; margin-bottom:1rem">
        <i class="ti ti-circle-check"></i>
    </div>
    <div class="setup-title">Nexora is ready!</div>
    <p style="color:#6B7280; font-size:0.9rem; margin-bottom:2rem">
        Your platform has been installed and configured successfully.
        Log in with the admin account you just created.
    </p>
    <a href="<?= publicUrl('login') ?>" class="btn btn-nexora" style="display:inline-block; width:auto; padding: 0.6rem 2rem;">
        Go to login <i class="ti ti-arrow-right"></i>
    </a>
</div>
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/setup.php';