<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Sites</h1>
        <p class="nx-page-sub">Construction site locations</p>
    </div>
    <a href="<?= publicUrl('sites/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New site
    </a>
</div>

<?php if (empty($sites)): ?>
    <div class="nx-card" style="text-align:center; padding:3rem; color:#9CA3AF">
        <i class="ti ti-map-pin" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
        No sites yet. <a href="<?= publicUrl('sites/create') ?>">Add your first site</a>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($sites as $s): ?>
    <div class="col-md-6 col-xl-4">
        <div class="nx-card" style="height:100%">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem">
                <div style="font-weight:600; font-size:0.95rem; color:#111827">
                    <?= htmlspecialchars($s['name']) ?>
                </div>
                <div style="display:flex; gap:6px">
                    <a href="<?= publicUrl('sites/'.$s['id'].'/edit') ?>"
                       style="color:#9CA3AF; font-size:1rem; text-decoration:none">
                        <i class="ti ti-edit"></i>
                    </a>
                </div>
            </div>
            <?php if ($s['address'] || $s['city']): ?>
            <div style="font-size:0.825rem; color:#6B7280; display:flex; gap:6px; align-items:flex-start">
                <i class="ti ti-map-pin" style="margin-top:2px; flex-shrink:0"></i>
                <span>
                    <?= htmlspecialchars(implode(', ', array_filter([
                        $s['address'], $s['city'], $s['country']
                    ]))) ?>
                </span>
            </div>
            <?php endif; ?>
            <?php if ($s['notes']): ?>
            <p style="font-size:0.8rem; color:#9CA3AF; margin:0.5rem 0 0;
                       line-height:1.5; display:-webkit-box;
                       -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden">
                <?= htmlspecialchars($s['notes']) ?>
            </p>
            <?php endif; ?>
            <div style="margin-top:1rem; padding-top:0.75rem; border-top:1px solid #F3F4F6">
                <a href="<?= publicUrl('sites/'.$s['id']) ?>"
                   style="font-size:0.8rem; color:#4F46E5; text-decoration:none">
                    View details <i class="ti ti-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';