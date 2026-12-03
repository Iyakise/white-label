<?php ob_start(); ?>
<div style="text-align:center; padding:4rem 1rem">
    <div style="font-size:4rem; font-weight:700; color:#E5E7EB">403</div>
    <div style="font-size:1.1rem; font-weight:600; color:#374151; margin-bottom:0.5rem">
        Access denied
    </div>
    <p style="color:#6B7280; font-size:0.9rem; margin-bottom:1.5rem">
        You don't have permission to view this page.
    </p>
    <a href="<?= publicUrl('dashboard') ?>"
       style="background:#4F46E5; color:#fff; padding:0.6rem 1.4rem;
              border-radius:8px; text-decoration:none; font-size:0.875rem">
        Back to dashboard
    </a>
</div>
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';