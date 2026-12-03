<?php ob_start();
$statusColors = [
    'new'         => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'contacted'   => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'qualified'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'negotiating' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'closed'      => ['bg'=>'#FDF4FF','color'=>'#7E22CE'],
    'lost'        => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Leads</h1>
        <p class="nx-page-sub">Buyer and renter enquiries</p>
    </div>
    <a href="<?= publicUrl('leads/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New lead
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total',      'val'=>$stats['total']      ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-users'],
        ['label'=>'New',        'val'=>$stats['new_leads']  ?? 0,'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-user-plus'],
        ['label'=>'Qualified',  'val'=>$stats['qualified']  ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-user-check'],
        ['label'=>'Closed',     'val'=>$stats['closed']     ?? 0,'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-trophy'],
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
    <?php if (empty($leads)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-users" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No leads yet. <a href="<?= publicUrl('leads/create') ?>">Add your first lead</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Lead</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Interest</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Budget</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Agent</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Source</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($leads as $l):
            $sc = $statusColors[$l['status']] ?? $statusColors['new'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <div style="font-weight:500; color:#111827">
                    <?= htmlspecialchars($l['name']) ?>
                </div>
                <?php if ($l['phone']): ?>
                <div style="font-size:0.75rem; color:#9CA3AF">
                    <?= htmlspecialchars($l['phone']) ?>
                </div>
                <?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= ucfirst($l['interest']) ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?php if ($l['budget_min'] || $l['budget_max']): ?>
                    $<?= number_format($l['budget_min'] ?? 0) ?>
                    <?= $l['budget_max'] ? '–$'.number_format($l['budget_max']) : '+' ?>
                <?php else: ?>—<?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:3px 10px; border-radius:99px;
                              font-size:0.75rem; font-weight:500">
                    <?= ucfirst($l['status']) ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= htmlspecialchars($l['agent_name'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#9CA3AF; font-size:0.78rem">
                <?= ucfirst(str_replace('_',' ',$l['source'])) ?>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('leads/'.$l['id'].'/edit') ?>"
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