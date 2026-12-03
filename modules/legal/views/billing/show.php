<?php ob_start();
$statusColors = [
    'draft'     => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
    'sent'      => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'paid'      => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'partial'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'overdue'   => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'cancelled' => ['bg'=>'#F9FAFB','color'=>'#9CA3AF'],
];
$sc = $statusColors[$invoice['status']] ?? $statusColors['draft'];
$outstanding = $invoice['amount'] - $invoice['paid_amount'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($invoice['title']) ?></h1>
        <p class="nx-page-sub" style="font-family:monospace">
            <?= htmlspecialchars($invoice['invoice_number'] ?? '') ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('billing/'.$invoice['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('billing') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card mb-3">
            <!-- Amount display -->
            <div style="display:flex; gap:1.5rem; margin-bottom:1.25rem;
                         padding-bottom:1rem; border-bottom:1px solid #F3F4F6; flex-wrap:wrap">
                <div>
                    <div style="font-size:2rem; font-weight:700; color:#4F46E5">
                        $<?= number_format($invoice['amount'], 2) ?>
                    </div>
                    <div style="font-size:0.78rem; color:#9CA3AF">Total amount</div>
                </div>
                <?php if ($invoice['paid_amount'] > 0): ?>
                <div>
                    <div style="font-size:1.4rem; font-weight:600; color:#16A34A">
                        $<?= number_format($invoice['paid_amount'], 2) ?>
                    </div>
                    <div style="font-size:0.78rem; color:#9CA3AF">Paid</div>
                </div>
                <?php endif; ?>
                <?php if ($outstanding > 0): ?>
                <div>
                    <div style="font-size:1.4rem; font-weight:600; color:#DC2626">
                        $<?= number_format($outstanding, 2) ?>
                    </div>
                    <div style="font-size:0.78rem; color:#9CA3AF">Outstanding</div>
                </div>
                <?php endif; ?>
                <div style="margin-left:auto; align-self:center">
                    <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                                  padding:5px 14px; border-radius:99px; font-size:0.85rem; font-weight:600">
                        <?= ucfirst($invoice['status']) ?>
                    </span>
                </div>
            </div>

            <?php if ($invoice['description']): ?>
            <p style="font-size:0.875rem; color:#6B7280; line-height:1.7; margin-bottom:1rem">
                <?= nl2br(htmlspecialchars($invoice['description'])) ?>
            </p>
            <?php endif; ?>

            <!-- Quick status update -->
            <?php if (!in_array($invoice['status'], ['paid','cancelled'])): ?>
            <div style="background:#F9FAFB; border-radius:8px; padding:0.85rem;
                         display:flex; align-items:center; gap:10px; flex-wrap:wrap">
                <span style="font-size:0.85rem; color:#374151; font-weight:500">
                    Quick update:
                </span>
                <?php
                $nextStatuses = [
                    'draft'   => ['sent'=>'Mark as sent'],
                    'sent'    => ['paid'=>'Mark as paid', 'partial'=>'Mark partial', 'overdue'=>'Mark overdue'],
                    'partial' => ['paid'=>'Mark as paid', 'overdue'=>'Mark overdue'],
                    'overdue' => ['paid'=>'Mark as paid'],
                ];
                $options = $nextStatuses[$invoice['status']] ?? [];
                foreach ($options as $status => $label): ?>
                <form method="POST" action="<?= publicUrl('billing/'.$invoice['id'].'/status') ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="status" value="<?= $status ?>">
                    <button type="submit" style="background:#4F46E5; color:#fff; border:none;
                        border-radius:6px; padding:5px 14px; font-size:0.82rem; cursor:pointer">
                        <?= $label ?>
                    </button>
                </form>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Invoice details
            </div>
            <?php
            $rows = [
                ['label'=>'Client',       'val'=> $invoice['client_name'] ?? '—'],
                ['label'=>'Case',         'val'=> $invoice['case_title']  ?? '—'],
                ['label'=>'Type',         'val'=> ucfirst(str_replace('_',' ',$invoice['billing_type']))],
                ['label'=>'Hours billed', 'val'=> $invoice['hours_billed'] ? $invoice['hours_billed'].' hrs' : '—'],
                ['label'=>'Hourly rate',  'val'=> $invoice['hourly_rate'] ? '$'.number_format($invoice['hourly_rate'],2) : '—'],
                ['label'=>'Due date',     'val'=> $invoice['due_date'] ? formatDate($invoice['due_date']) : '—'],
                ['label'=>'Paid date',    'val'=> $invoice['paid_date'] ? formatDate($invoice['paid_date']) : '—'],
                ['label'=>'Created',      'val'=> timeAgo($invoice['created_at'])],
            ];
            foreach ($rows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500; max-width:60%; text-align:right; overflow:hidden;
                              text-overflow:ellipsis; white-space:nowrap">
                    <?= htmlspecialchars((string)$r['val']) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';