<?php ob_start();
$statusColors = [
    'scheduled'  => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'completed'  => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'cancelled'  => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'no_show'    => ['bg'=>'#FFF7ED','color'=>'#C2410C'],
];
$sc = $statusColors[$viewing['status']] ?? $statusColors['scheduled'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Viewing</h1>
        <p class="nx-page-sub">
            <?= htmlspecialchars($viewing['property_title'] ?? '—') ?>
            <?= $viewing['viewing_date'] ? '&nbsp;·&nbsp; '.formatDate($viewing['viewing_date']) : '' ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('viewings/'.$viewing['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('viewings') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:560px">
    <div class="nx-card">
        <div style="margin-bottom:1rem">
            <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                          padding:3px 10px; border-radius:99px; font-size:0.8rem; font-weight:500">
                <?= ucfirst($viewing['status']) ?>
            </span>
        </div>
        <?php
        $rows = [
            ['label'=>'Property', 'val'=> $viewing['property_title'] ?? '—'],
            ['label'=>'Lead',     'val'=> $viewing['lead_name']      ?? '—'],
            ['label'=>'Agent',    'val'=> $viewing['agent_name']     ?? '—'],
            ['label'=>'Date',     'val'=> $viewing['viewing_date'] ? formatDate($viewing['viewing_date']) : '—'],
            ['label'=>'Time',     'val'=> $viewing['viewing_time'] ? date('H:i', strtotime($viewing['viewing_time'])) : '—'],
        ];
        foreach ($rows as $r): ?>
        <div style="display:flex; justify-content:space-between; padding:0.55rem 0;
                     border-bottom:1px solid #F9FAFB; font-size:0.875rem">
            <span style="color:#6B7280"><?= $r['label'] ?></span>
            <span style="font-weight:500"><?= htmlspecialchars((string)$r['val']) ?></span>
        </div>
        <?php endforeach; ?>

        <?php if ($viewing['notes']): ?>
        <div style="margin-top:1rem">
            <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                         text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px">
                Notes
            </div>
            <p style="font-size:0.875rem; color:#374151; margin:0; line-height:1.6">
                <?= nl2br(htmlspecialchars($viewing['notes'])) ?>
            </p>
        </div>
        <?php endif; ?>

        <?php if ($viewing['feedback']): ?>
        <div style="margin-top:1rem">
            <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                         text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px">
                Feedback
            </div>
            <p style="font-size:0.875rem; color:#374151; margin:0; line-height:1.6">
                <?= nl2br(htmlspecialchars($viewing['feedback'])) ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';