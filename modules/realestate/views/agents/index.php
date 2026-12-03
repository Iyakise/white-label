<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Agents</h1>
        <p class="nx-page-sub">Real estate agent directory</p>
    </div>
    <a href="<?= publicUrl('agents/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> Add agent
    </a>
</div>

<?php if (empty($agents)): ?>
    <div class="nx-card" style="text-align:center; padding:3rem; color:#9CA3AF">
        <i class="ti ti-id-badge" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
        No agents yet. <a href="<?= publicUrl('agents/create') ?>">Add your first agent</a>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($agents as $a): ?>
    <div class="col-md-6 col-xl-4">
        <div class="nx-card">
            <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:1rem">
                <div style="width:44px; height:44px; border-radius:50%; flex-shrink:0;
                             background:#4F46E5; color:#fff; display:flex;
                             align-items:center; justify-content:center;
                             font-size:0.85rem; font-weight:600">
                    <?= strtoupper(substr($a['name'], 0, 2)) ?>
                </div>
                <div style="flex:1">
                    <div style="font-weight:600; font-size:0.95rem; color:#111827">
                        <?= htmlspecialchars($a['name']) ?>
                    </div>
                    <?php if ($a['license_no']): ?>
                    <div style="font-size:0.75rem; color:#9CA3AF; margin-top:1px">
                        License: <?= htmlspecialchars($a['license_no']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if (!$a['is_active']): ?>
                <span style="font-size:0.7rem; background:#FEF2F2; color:#B91C1C;
                              padding:2px 8px; border-radius:99px; font-weight:500">
                    Inactive
                </span>
                <?php endif; ?>
            </div>

            <?php if ($a['email'] || $a['phone']): ?>
            <div style="font-size:0.8rem; color:#6B7280; margin-bottom:0.75rem">
                <?php if ($a['email']): ?>
                <div><i class="ti ti-mail" style="font-size:0.75rem"></i>
                    <?= htmlspecialchars($a['email']) ?>
                </div>
                <?php endif; ?>
                <?php if ($a['phone']): ?>
                <div style="margin-top:2px"><i class="ti ti-phone" style="font-size:0.75rem"></i>
                    <?= htmlspecialchars($a['phone']) ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div style="display:flex; gap:12px; font-size:0.78rem; color:#9CA3AF;
                         padding-top:0.75rem; border-top:1px solid #F3F4F6">
                <span><i class="ti ti-home-2"></i> <?= $a['property_count'] ?> properties</span>
                <span><i class="ti ti-users"></i> <?= $a['lead_count'] ?> leads</span>
                <span><i class="ti ti-calendar"></i> <?= $a['viewing_count'] ?> viewings</span>
                <a href="<?= publicUrl('agents/'.$a['id'].'/edit') ?>"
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