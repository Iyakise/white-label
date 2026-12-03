<?php ob_start();
$statusColors = [
    'new'         => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'contacted'   => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'qualified'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'negotiating' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'closed'      => ['bg'=>'#FDF4FF','color'=>'#7E22CE'],
    'lost'        => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
];
$sc = $statusColors[$lead['status']] ?? $statusColors['new'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($lead['name']) ?></h1>
        <p class="nx-page-sub">
            <?= ucfirst($lead['interest']) ?>
            &nbsp;·&nbsp; <?= ucfirst(str_replace('_',' ',$lead['source'])) ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('leads/'.$lead['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('leads') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card mb-3">
            <div style="display:flex; gap:8px; margin-bottom:1rem">
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:3px 10px; border-radius:99px; font-size:0.8rem; font-weight:500">
                    <?= ucfirst($lead['status']) ?>
                </span>
            </div>
            <?php
            $rows = [
                ['label'=>'Email',          'val'=> $lead['email']          ?? '—'],
                ['label'=>'Phone',          'val'=> $lead['phone']          ?? '—'],
                ['label'=>'Interest',       'val'=> ucfirst($lead['interest'])],
                ['label'=>'Budget',         'val'=> ($lead['budget_min'] || $lead['budget_max'])
                    ? '$'.number_format($lead['budget_min'] ?? 0).' – $'.number_format($lead['budget_max'] ?? 0)
                    : '—'],
                ['label'=>'Preferred area', 'val'=> $lead['preferred_area'] ?? '—'],
                ['label'=>'Source',         'val'=> ucfirst(str_replace('_',' ',$lead['source']))],
                ['label'=>'Agent',          'val'=> $lead['agent_name']     ?? '—'],
            ];
            foreach ($rows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.875rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500"><?= htmlspecialchars((string)$r['val']) ?></span>
            </div>
            <?php endforeach; ?>

            <?php if ($lead['notes']): ?>
            <div style="margin-top:1rem">
                <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                             text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px">
                    Notes
                </div>
                <p style="font-size:0.875rem; color:#374151; margin:0; line-height:1.6">
                    <?= nl2br(htmlspecialchars($lead['notes'])) ?>
                </p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Viewings -->
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">
                    Viewings (<?= count($viewings) ?>)
                </div>
                <a href="<?= publicUrl('viewings/create?lead_id='.$lead['id']) ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Schedule
                </a>
            </div>
            <?php if (empty($viewings)): ?>
                <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
                    No viewings yet.
                </div>
            <?php else: ?>
                <?php foreach ($viewings as $v): ?>
                <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                             border-bottom:1px solid #F9FAFB; font-size:0.875rem">
                    <div style="flex:1">
                        <div style="font-weight:500; color:#111827">
                            <?= htmlspecialchars($v['property_title'] ?? '—') ?>
                        </div>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                            <?= $v['viewing_date'] ? formatDate($v['viewing_date']) : '—' ?>
                        </div>
                    </div>
                    <span style="font-size:0.75rem; color:#6B7280">
                        <?= ucfirst($v['status']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';