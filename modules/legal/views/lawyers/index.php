<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Lawyers</h1>
        <p class="nx-page-sub">Legal team directory</p>
    </div>
    <a href="<?= publicUrl('lawyers/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> Add lawyer
    </a>
</div>

<?php if (empty($lawyers)): ?>
    <div class="nx-card" style="text-align:center; padding:3rem; color:#9CA3AF">
        <i class="ti ti-scale" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
        No lawyers registered yet.
        <a href="<?= publicUrl('lawyers/create') ?>">Add your first lawyer</a>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($lawyers as $l): ?>
    <div class="col-md-6 col-xl-4">
        <div class="nx-card">
            <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:1rem">
                <div style="width:48px; height:48px; border-radius:50%; flex-shrink:0;
                             background:#4F46E5; color:#fff; display:flex;
                             align-items:center; justify-content:center;
                             font-size:0.9rem; font-weight:600">
                    <?= strtoupper(substr($l['name'], 0, 2)) ?>
                </div>
                <div style="flex:1">
                    <div style="font-weight:600; font-size:0.95rem; color:#111827">
                        <?= htmlspecialchars($l['name']) ?>
                    </div>
                    <?php if ($l['specialization']): ?>
                    <div style="font-size:0.78rem; color:#4F46E5; margin-top:1px">
                        <?= htmlspecialchars($l['specialization']) ?>
                    </div>
                    <?php endif; ?>
                    <?php if ($l['bar_number']): ?>
                    <div style="font-size:0.72rem; color:#9CA3AF; margin-top:1px;
                                 font-family:monospace">
                        Bar: <?= htmlspecialchars($l['bar_number']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if (!$l['is_active']): ?>
                <span style="font-size:0.7rem; background:#FEF2F2; color:#B91C1C;
                              padding:2px 8px; border-radius:99px; font-weight:500">
                    Inactive
                </span>
                <?php endif; ?>
            </div>

            <?php if ($l['email'] || $l['phone']): ?>
            <div style="font-size:0.8rem; color:#6B7280; margin-bottom:0.75rem">
                <?php if ($l['email']): ?>
                <div><i class="ti ti-mail" style="font-size:0.75rem"></i>
                    <?= htmlspecialchars($l['email']) ?>
                </div>
                <?php endif; ?>
                <?php if ($l['phone']): ?>
                <div style="margin-top:2px">
                    <i class="ti ti-phone" style="font-size:0.75rem"></i>
                    <?= htmlspecialchars($l['phone']) ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div style="display:flex; gap:10px; padding-top:0.75rem;
                         border-top:1px solid #F3F4F6; font-size:0.78rem; color:#9CA3AF">
                <span><i class="ti ti-briefcase"></i> <?= $l['case_count'] ?> cases</span>
                <span style="color:#16A34A"><i class="ti ti-trophy"></i> <?= $l['won_cases'] ?> won</span>
                <a href="<?= publicUrl('lawyers/'.$l['id'].'/edit') ?>"
                   style="margin-left:auto; color:#4F46E5; text-decoration:none">
                    Edit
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