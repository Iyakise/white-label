<?php ob_start();
$statusColors = [
    'open'        => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'in_progress' => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'pending'     => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'closed'      => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
    'won'         => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'lost'        => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'settled'     => ['bg'=>'#FDF4FF','color'=>'#7E22CE'],
];
$priorityColors = [
    'low'    => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
    'medium' => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
    'high'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'urgent' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Cases</h1>
        <p class="nx-page-sub">All active and archived legal cases</p>
    </div>
    <a href="<?= publicUrl('cases/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New case
    </a>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total',       'val'=>$stats['total']       ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-briefcase'],
        ['label'=>'Open',        'val'=>$stats['open']        ?? 0,'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-folder-open'],
        ['label'=>'Won',         'val'=>$stats['won']         ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-trophy'],
        ['label'=>'Upcoming hearings','val'=>$stats['upcoming_hearings'] ?? 0,'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-calendar-event'],
    ];
    foreach ($cards as $c): ?>
    <div class="col-6 col-xl-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:<?= $c['bg'] ?>; color:<?= $c['color'] ?>">
                <i class="ti <?= $c['icon'] ?>"></i>
            </div>
            <div>
                <div class="nx-stat-val"><?= $c['val'] ?></div>
                <div class="nx-stat-label"><?= $c['label'] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($cases)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-briefcase" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No cases yet. <a href="<?= publicUrl('cases/create') ?>">Open your first case</a>
        </div>
    <?php else: ?>
    <div style="overflow-x:auto">
        <table class="table table-hover mb-0">
            <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                          letter-spacing:0.05em; color:#6B7280">
                <tr>
                    <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Case</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Client</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Type</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Priority</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Court date</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Assigned</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
                </tr>
            </thead>
            <tbody style="font-size:0.875rem">
            <?php foreach ($cases as $c):
                $sc = $statusColors[$c['status']]   ?? $statusColors['open'];
                $pc = $priorityColors[$c['priority']] ?? $priorityColors['medium'];
            ?>
            <tr>
                <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                    <a href="<?= publicUrl('cases/'.$c['id']) ?>"
                       style="font-weight:500; color:#111827; text-decoration:none; display:block">
                        <?= htmlspecialchars($c['title']) ?>
                    </a>
                    <div style="font-size:0.75rem; color:#9CA3AF; margin-top:1px; font-family:monospace">
                        <?= htmlspecialchars($c['case_number'] ?? '') ?>
                    </div>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                    <?= htmlspecialchars($c['client_name'] ?? '—') ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                    <?= ucfirst($c['case_type']) ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle">
                    <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                                  padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                        <?= ucfirst(str_replace('_',' ',$c['status'])) ?>
                    </span>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle">
                    <span style="background:<?= $pc['bg'] ?>; color:<?= $pc['color'] ?>;
                                  padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                        <?= ucfirst($c['priority']) ?>
                    </span>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                    <?php if ($c['court_date']): ?>
                        <?php
                        $daysUntil = (strtotime($c['court_date']) - time()) / 86400;
                        $color = $daysUntil <= 7 && $daysUntil >= 0 ? '#DC2626' : '#6B7280';
                        ?>
                        <span style="color:<?= $color ?>; font-weight:<?= $daysUntil <= 7 && $daysUntil >= 0 ? '600' : '400' ?>">
                            <?= formatDate($c['court_date']) ?>
                        </span>
                    <?php else: ?>—<?php endif; ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#9CA3AF; font-size:0.8rem">
                    <?= htmlspecialchars($c['assigned_name'] ?? '—') ?>
                </td>
                <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                    <a href="<?= publicUrl('cases/'.$c['id']) ?>"
                       style="font-size:0.78rem; color:#374151; text-decoration:none;
                               border:1px solid #E5E7EB; border-radius:6px; padding:3px 10px">
                        View
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';