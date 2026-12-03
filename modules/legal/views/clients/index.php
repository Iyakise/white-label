<?php ob_start();
$typeColors = [
    'individual' => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'company'    => ['bg'=>'#F0FDF4','color'=>'#15803D'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Clients</h1>
        <p class="nx-page-sub">Legal client database</p>
    </div>
    <a href="<?= publicUrl('clients/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New client
    </a>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total',       'val'=>$stats['total']       ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-users'],
        ['label'=>'Active',      'val'=>$stats['active']      ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-user-check'],
        ['label'=>'Individuals', 'val'=>$stats['individuals'] ?? 0,'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-user'],
        ['label'=>'Companies',   'val'=>$stats['companies']   ?? 0,'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-building'],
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
    <?php if (empty($clients)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-users" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No clients yet. <a href="<?= publicUrl('clients/create') ?>">Add your first client</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Client</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Type</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Contact</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Cases</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($clients as $c):
            $tc = $typeColors[$c['client_type']] ?? $typeColors['individual'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <div style="font-weight:500; color:#111827">
                    <?= htmlspecialchars($c['name']) ?>
                </div>
                <?php if ($c['company']): ?>
                <div style="font-size:0.75rem; color:#9CA3AF">
                    <?= htmlspecialchars($c['company']) ?>
                </div>
                <?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:<?= $tc['bg'] ?>; color:<?= $tc['color'] ?>;
                              padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                    <?= ucfirst($c['client_type']) ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= htmlspecialchars($c['email'] ?? $c['phone'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:#EEF2FF; color:#3730A3; padding:2px 10px;
                              border-radius:99px; font-size:0.75rem; font-weight:500">
                    <?= $c['case_count'] ?> case<?= $c['case_count'] != 1 ? 's' : '' ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('clients/'.$c['id']) ?>"
                   style="font-size:0.78rem; color:#374151; text-decoration:none;
                           border:1px solid #E5E7EB; border-radius:6px; padding:3px 10px">
                    View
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