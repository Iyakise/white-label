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
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($client['name']) ?></h1>
        <p class="nx-page-sub">
            <?= ucfirst($client['client_type']) ?>
            <?= $client['company'] ? '&nbsp;·&nbsp; '.htmlspecialchars($client['company']) : '' ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('clients/'.$client['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('clients') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">
                    Cases (<?= count($cases) ?>)
                </div>
                <a href="<?= publicUrl('cases/create') ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Open case
                </a>
            </div>
            <?php if (empty($cases)): ?>
                <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
                    No cases yet.
                </div>
            <?php else: ?>
                <?php foreach ($cases as $c):
                    $sc = $statusColors[$c['status']] ?? $statusColors['open'];
                ?>
                <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                             border-bottom:1px solid #F9FAFB">
                    <div style="flex:1">
                        <a href="<?= publicUrl('cases/'.$c['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($c['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:1px; font-family:monospace">
                            <?= htmlspecialchars($c['case_number'] ?? '') ?>
                            &nbsp;·&nbsp; <?= ucfirst($c['case_type']) ?>
                        </div>
                    </div>
                    <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                                  padding:2px 8px; border-radius:99px; font-size:0.72rem; font-weight:500">
                        <?= ucfirst(str_replace('_',' ',$c['status'])) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Client details
            </div>
            <?php
            $rows = [
                ['label'=>'Email',      'val'=> $client['email']      ?? '—'],
                ['label'=>'Phone',      'val'=> $client['phone']      ?? '—'],
                ['label'=>'Company',    'val'=> $client['company']    ?? '—'],
                ['label'=>'ID number',  'val'=> $client['id_number']  ?? '—'],
                ['label'=>'Address',    'val'=> $client['address']    ?? '—'],
                ['label'=>'Type',       'val'=> ucfirst($client['client_type'])],
                ['label'=>'Added',      'val'=> formatDate($client['created_at'])],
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

            <?php if ($client['notes']): ?>
            <div style="margin-top:0.75rem">
                <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                             text-transform:uppercase; letter-spacing:0.04em; margin-bottom:4px">
                    Notes
                </div>
                <p style="font-size:0.825rem; color:#374151; margin:0; line-height:1.6">
                    <?= nl2br(htmlspecialchars($client['notes'])) ?>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';