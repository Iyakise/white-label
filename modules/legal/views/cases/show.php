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
$sc = $statusColors[$case['status']] ?? $statusColors['open'];
$docTypeIcons = [
    'contract'     => ['icon'=>'ti-file-text',    'color'=>'#4F46E5'],
    'affidavit'    => ['icon'=>'ti-file-certificate','color'=>'#7E22CE'],
    'court_filing' => ['icon'=>'ti-gavel',         'color'=>'#DC2626'],
    'evidence'     => ['icon'=>'ti-file-search',   'color'=>'#D97706'],
    'correspondence'=>['icon'=>'ti-mail',           'color'=>'#0369A1'],
    'invoice'      => ['icon'=>'ti-receipt',        'color'=>'#16A34A'],
    'other'        => ['icon'=>'ti-file',           'color'=>'#6B7280'],
];
?>

<div class="nx-page-header">
    <div>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px; flex-wrap:wrap">
            <h1 class="nx-page-title" style="margin:0">
                <?= htmlspecialchars($case['title']) ?>
            </h1>
            <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                          padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                <?= ucfirst(str_replace('_',' ',$case['status'])) ?>
            </span>
        </div>
        <p class="nx-page-sub">
            <span style="font-family:monospace; font-size:0.82rem">
                <?= htmlspecialchars($case['case_number'] ?? '') ?>
            </span>
            &nbsp;·&nbsp; <?= ucfirst($case['case_type']) ?>
            &nbsp;·&nbsp; Opened <?= formatDate($case['opened_date'] ?? $case['created_at']) ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('cases/'.$case['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('cases') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">

        <!-- Documents -->
        <div class="nx-card mb-3">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">
                    Documents
                    <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
                        (<?= count($documents) ?>)
                    </span>
                </div>
                <a href="<?= publicUrl('documents/create?case_id='.$case['id']) ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Add document
                </a>
            </div>
            <?php if (empty($documents)): ?>
                <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
                    No documents attached yet.
                </div>
            <?php else: ?>
                <?php foreach ($documents as $d):
                    $di = $docTypeIcons[$d['doc_type']] ?? $docTypeIcons['other'];
                ?>
                <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                             border-bottom:1px solid #F9FAFB">
                    <div style="width:32px; height:32px; border-radius:8px; flex-shrink:0;
                                 background:#F3F4F6; color:<?= $di['color'] ?>;
                                 display:flex; align-items:center; justify-content:center; font-size:0.9rem">
                        <i class="ti <?= $di['icon'] ?>"></i>
                    </div>
                    <div style="flex:1; min-width:0">
                        <a href="<?= publicUrl('documents/'.$d['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($d['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:1px">
                            <?= ucfirst(str_replace('_',' ',$d['doc_type'])) ?>
                            &nbsp;·&nbsp; <?= $d['doc_date'] ? formatDate($d['doc_date']) : '' ?>
                            <?= $d['uploaded_by'] ? '&nbsp;·&nbsp; '.htmlspecialchars($d['uploaded_by']) : '' ?>
                        </div>
                    </div>
                    <?php if ($d['filename']): ?>
                    <a href="<?= publicUrl('uploads/legal/'.htmlspecialchars($d['filename'])) ?>"
                       target="_blank"
                       style="font-size:0.78rem; color:#4F46E5; text-decoration:none">
                        <i class="ti ti-download"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Billing -->
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">
                    Invoices
                    <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
                        (<?= count($billing) ?>)
                    </span>
                </div>
                <a href="<?= publicUrl('billing/create?case_id='.$case['id']) ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Add invoice
                </a>
            </div>
            <?php if (empty($billing)): ?>
                <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
                    No invoices yet.
                </div>
            <?php else: ?>
                <?php
                $billStatusColors = [
                    'draft'     => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                    'sent'      => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                    'paid'      => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'partial'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'overdue'   => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                    'cancelled' => ['bg'=>'#F9FAFB','color'=>'#9CA3AF'],
                ];
                foreach ($billing as $b):
                    $bs = $billStatusColors[$b['status']] ?? $billStatusColors['draft'];
                ?>
                <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                             border-bottom:1px solid #F9FAFB">
                    <div style="flex:1">
                        <a href="<?= publicUrl('billing/'.$b['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($b['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:1px; font-family:monospace">
                            <?= htmlspecialchars($b['invoice_number'] ?? '') ?>
                        </div>
                    </div>
                    <div style="font-size:0.875rem; font-weight:600; color:#4F46E5">
                        $<?= number_format($b['amount'], 2) ?>
                    </div>
                    <span style="background:<?= $bs['bg'] ?>; color:<?= $bs['color'] ?>;
                                  padding:2px 8px; border-radius:99px; font-size:0.72rem; font-weight:500">
                        <?= ucfirst($b['status']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <div class="nx-card mb-3">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Case information
            </div>
            <?php
            $rows = [
                ['label'=>'Client',     'val'=> $case['client_name']   ?? '—'],
                ['label'=>'Assigned to','val'=> $case['assigned_name'] ?? '—'],
                ['label'=>'Type',       'val'=> ucfirst($case['case_type'])],
                ['label'=>'Priority',   'val'=> ucfirst($case['priority'])],
                ['label'=>'Court',      'val'=> $case['court_name']    ?? '—'],
                ['label'=>'Court date', 'val'=> $case['court_date'] ? formatDate($case['court_date']) : '—'],
                ['label'=>'Opened',     'val'=> $case['opened_date'] ? formatDate($case['opened_date']) : '—'],
                ['label'=>'Closed',     'val'=> $case['closed_date'] ? formatDate($case['closed_date']) : '—'],
            ];
            foreach ($rows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500; max-width:60%; text-align:right">
                    <?= htmlspecialchars((string)$r['val']) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($case['client_name']): ?>
        <div class="nx-card mb-3">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem">Client contact</div>
            <?php if ($case['client_email']): ?>
            <div style="font-size:0.825rem; color:#6B7280; margin-bottom:4px">
                <i class="ti ti-mail" style="color:#4F46E5"></i>
                <?= htmlspecialchars($case['client_email']) ?>
            </div>
            <?php endif; ?>
            <?php if ($case['client_phone']): ?>
            <div style="font-size:0.825rem; color:#6B7280">
                <i class="ti ti-phone" style="color:#4F46E5"></i>
                <?= htmlspecialchars($case['client_phone']) ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($case['notes']): ?>
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem">Notes</div>
            <p style="font-size:0.825rem; color:#6B7280; margin:0; line-height:1.6">
                <?= nl2br(htmlspecialchars($case['notes'])) ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';