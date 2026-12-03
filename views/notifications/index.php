<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Notifications</h1>
        <p class="nx-page-sub">Your recent alerts and updates</p>
    </div>
    <?php if (!empty($notifications)): ?>
    <a href="<?= publicUrl('notifications/mark-all-read') ?>"
       style="font-size:0.875rem; color:#4F46E5; text-decoration:none">
        <i class="ti ti-checks"></i> Mark all read
    </a>
    <?php endif; ?>
</div>

<div style="max-width:680px">
    <?php if (empty($notifications)): ?>
        <div class="nx-card" style="text-align:center; padding:3rem">
            <i class="ti ti-bell-off" style="font-size:2.5rem; color:#D1D5DB; display:block; margin-bottom:0.75rem"></i>
            <div style="font-weight:500; color:#374151; margin-bottom:0.3rem">
                No notifications yet
            </div>
            <p style="font-size:0.875rem; color:#9CA3AF; margin:0">
                You'll see alerts here when projects are updated,
                tasks are assigned to you, or important events occur.
            </p>
        </div>
    <?php else: ?>
    <div class="nx-card" style="padding:0; overflow:hidden">
        <?php
        $typeColors = [
            'info'    => ['bg'=>'#EFF6FF','color'=>'#1D4ED8','icon'=>'ti-info-circle'],
            'success' => ['bg'=>'#F0FDF4','color'=>'#15803D','icon'=>'ti-circle-check'],
            'warning' => ['bg'=>'#FFFBEB','color'=>'#B45309','icon'=>'ti-alert-triangle'],
            'danger'  => ['bg'=>'#FEF2F2','color'=>'#B91C1C','icon'=>'ti-alert-circle'],
        ];
        foreach ($notifications as $n):
            $tc = $typeColors[$n['type']] ?? $typeColors['info'];
        ?>
        <div style="display:flex; gap:14px; padding:1rem 1.25rem;
                     border-bottom:1px solid #F9FAFB; align-items:flex-start;
                     background:<?= !$n['is_read'] ? '#FAFAFE' : '#fff' ?>">
            <div style="width:36px; height:36px; border-radius:8px; flex-shrink:0;
                         background:<?= $tc['bg'] ?>; color:<?= $tc['color'] ?>;
                         display:flex; align-items:center; justify-content:center;
                         font-size:1.1rem">
                <i class="ti <?= $tc['icon'] ?>"></i>
            </div>
            <div style="flex:1; min-width:0">
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:2px">
                    <span style="font-size:0.875rem; font-weight:<?= !$n['is_read'] ? '600' : '500' ?>;
                                  color:#111827">
                        <?= htmlspecialchars($n['title']) ?>
                    </span>
                    <?php if (!$n['is_read']): ?>
                    <span style="width:7px; height:7px; border-radius:50%;
                                  background:#4F46E5; flex-shrink:0; display:inline-block"></span>
                    <?php endif; ?>
                </div>
                <p style="font-size:0.825rem; color:#6B7280; margin:0 0 4px; line-height:1.5">
                    <?= htmlspecialchars($n['message']) ?>
                </p>
                <div style="font-size:0.75rem; color:#9CA3AF">
                    <?= timeAgo($n['created_at']) ?>
                    <?php if ($n['link']): ?>
                    &nbsp;·&nbsp;
                    <a href="<?= publicUrl($n['link']) ?>"
                       style="color:#4F46E5; text-decoration:none">
                        View <i class="ti ti-arrow-right" style="font-size:0.7rem"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';