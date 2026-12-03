<?php ob_start();
$statusColors = [
    'draft'     => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
    'sent'      => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'paid'      => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'partial'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'overdue'   => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'cancelled' => ['bg'=>'#F9FAFB','color'=>'#9CA3AF'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Billing</h1>
        <p class="nx-page-sub">Invoices and payment tracking</p>
    </div>
    <a href="<?= publicUrl('billing/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New invoice
    </a>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total billed',    'val'=>'$'.number_format($stats['total_billed']    ?? 0,2),'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-receipt'],
        ['label'=>'Total paid',      'val'=>'$'.number_format($stats['total_paid']      ?? 0,2),'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-circle-check'],
        ['label'=>'Outstanding',     'val'=>'$'.number_format($stats['total_outstanding'] ?? 0,2),'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-clock'],
        ['label'=>'Overdue',         'val'=>$stats['overdue_count'] ?? 0,'color'=>'#DC2626','bg'=>'#FEF2F2','icon'=>'ti-alert-triangle'],
    ];
    foreach ($cards as $c): ?>
    <div class="col-6 col-xl-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:<?= $c['bg'] ?>; color:<?= $c['color'] ?>">
                <i class="ti <?= $c['icon'] ?>"></i>
            </div>
            <div>
                <div class="nx-stat-val" style="font-size:<?= strlen((string)$c['val']) > 8 ? '1rem' : '1.5rem' ?>">
                    <?= $c['val'] ?>
                </div>
                <div class="nx-stat-label"><?= $c['label'] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($invoices)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-receipt" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No invoices yet. <a href="<?= publicUrl('billing/create') ?>">Create your first invoice</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Invoice</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Client</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Case</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Amount</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Due</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($invoices as $inv):
            $sc = $statusColors[$inv['status']] ?? $statusColors['draft'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <a href="<?= publicUrl('billing/'.$inv['id']) ?>"
                   style="font-weight:500; color:#111827; text-decoration:none; display:block">
                    <?= htmlspecialchars($inv['title']) ?>
                </a>
                <div style="font-size:0.72rem; color:#9CA3AF; font-family:monospace; margin-top:1px">
                    <?= htmlspecialchars($inv['invoice_number'] ?? '') ?>
                </div>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($inv['client_name'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem;
                        max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap">
                <?= htmlspecialchars($inv['case_title'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; font-weight:600; color:#4F46E5">
                $<?= number_format($inv['amount'], 2) ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                    <?= ucfirst($inv['status']) ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#9CA3AF; font-size:0.8rem">
                <?= $inv['due_date'] ? formatDate($inv['due_date']) : '—' ?>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('billing/'.$inv['id']) ?>"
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