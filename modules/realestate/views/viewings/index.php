<?php ob_start();
$statusColors = [
    'scheduled'  => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'completed'  => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'cancelled'  => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'no_show'    => ['bg'=>'#FFF7ED','color'=>'#C2410C'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Viewings</h1>
        <p class="nx-page-sub">Property viewing appointments</p>
    </div>
    <a href="<?= publicUrl('viewings/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> Schedule viewing
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total',     'val'=>$stats['total']     ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-calendar-event'],
        ['label'=>'Today',     'val'=>$stats['today']     ?? 0,'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-calendar'],
        ['label'=>'Completed', 'val'=>$stats['completed'] ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-circle-check'],
        ['label'=>'Cancelled', 'val'=>$stats['cancelled'] ?? 0,'color'=>'#DC2626','bg'=>'#FEF2F2','icon'=>'ti-calendar-x'],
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

<!-- Today -->
<?php if (!empty($today)): ?>
<div class="nx-card mb-3" style="border-left:3px solid #4F46E5">
    <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem; color:#4F46E5">
        <i class="ti ti-calendar-event"></i> Today's viewings
    </div>
    <?php foreach ($today as $v):
        $sc = $statusColors[$v['status']] ?? $statusColors['scheduled'];
    ?>
    <div style="display:flex; align-items:center; gap:12px; padding:0.5rem 0;
                 border-bottom:1px solid #F9FAFB">
        <div style="font-size:0.8rem; font-weight:600; color:#4F46E5; min-width:50px">
            <?= $v['viewing_time'] ? date('H:i', strtotime($v['viewing_time'])) : '—' ?>
        </div>
        <div style="flex:1">
            <div style="font-size:0.875rem; font-weight:500; color:#111827">
                <?= htmlspecialchars($v['property_title'] ?? '—') ?>
            </div>
            <div style="font-size:0.75rem; color:#9CA3AF">
                <?= htmlspecialchars($v['lead_name'] ?? '—') ?>
                <?= $v['agent_name'] ? '&nbsp;·&nbsp; '.htmlspecialchars($v['agent_name']) : '' ?>
            </div>
        </div>
        <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                      padding:2px 8px; border-radius:99px; font-size:0.72rem; font-weight:500">
            <?= ucfirst($v['status']) ?>
        </span>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($viewings)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-calendar-event" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No viewings scheduled yet.
            <a href="<?= publicUrl('viewings/create') ?>">Schedule one now</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Property</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Lead</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Agent</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Date & time</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($viewings as $v):
            $sc = $statusColors[$v['status']] ?? $statusColors['scheduled'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle; font-weight:500; color:#111827">
                <?= htmlspecialchars($v['property_title'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($v['lead_name'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($v['agent_name'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= $v['viewing_date'] ? formatDate($v['viewing_date']) : '—' ?>
                <?= $v['viewing_time'] ? ' '.date('H:i', strtotime($v['viewing_time'])) : '' ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:3px 10px; border-radius:99px;
                              font-size:0.75rem; font-weight:500">
                    <?= ucfirst($v['status']) ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('viewings/'.$v['id'].'/edit') ?>"
                   style="font-size:0.78rem; color:#374151; text-decoration:none;
                           border:1px solid #E5E7EB; border-radius:6px; padding:3px 10px">
                    Edit
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';