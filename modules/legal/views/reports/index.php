<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Reports</h1>
        <p class="nx-page-sub">Legal practice overview and analytics</p>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total cases',   'val'=>$caseStats['total']        ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-briefcase'],
        ['label'=>'Open cases',    'val'=>$caseStats['open']         ?? 0,'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-folder-open'],
        ['label'=>'Cases won',     'val'=>$caseStats['won']          ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-trophy'],
        ['label'=>'Total clients', 'val'=>$clientStats['total']      ?? 0,'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-users'],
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

<div class="row g-3 mb-4">
    <!-- Case breakdown -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">Case breakdown</div>
            <?php
            $caseRows = [
                ['label'=>'Open',        'val'=>$caseStats['open']        ?? 0,'color'=>'#3730A3'],
                ['label'=>'In progress', 'val'=>$caseStats['in_progress'] ?? 0,'color'=>'#0369A1'],
                ['label'=>'Pending',     'val'=>$caseStats['pending']     ?? 0,'color'=>'#B45309'],
                ['label'=>'Won',         'val'=>$caseStats['won']         ?? 0,'color'=>'#16A34A'],
                ['label'=>'Lost',        'val'=>$caseStats['lost']        ?? 0,'color'=>'#B91C1C'],
                ['label'=>'Settled',     'val'=>$caseStats['settled']     ?? 0,'color'=>'#7E22CE'],
                ['label'=>'Closed',      'val'=>$caseStats['closed']      ?? 0,'color'=>'#6B7280'],
                ['label'=>'Upcoming hearings (7 days)', 'val'=>$caseStats['upcoming'] ?? 0,'color'=>'#D97706'],
            ];
            foreach ($caseRows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:600; color:<?= $r['color'] ?>"><?= $r['val'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Billing summary -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Billing summary
            </div>
            <?php
            $billRows = [
                ['label'=>'Total billed',    'val'=>'$'.number_format($billingStats['total_billed']      ?? 0,2),'color'=>'#4F46E5'],
                ['label'=>'Total paid',      'val'=>'$'.number_format($billingStats['total_paid']        ?? 0,2),'color'=>'#16A34A'],
                ['label'=>'Outstanding',     'val'=>'$'.number_format($billingStats['outstanding']       ?? 0,2),'color'=>'#D97706'],
                ['label'=>'Invoices paid',   'val'=>$billingStats['paid_count']    ?? 0,'color'=>'#16A34A'],
                ['label'=>'Overdue invoices','val'=>$billingStats['overdue_count'] ?? 0,'color'=>'#DC2626'],
            ];
            foreach ($billRows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:600; color:<?= $r['color'] ?>"><?= $r['val'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Upcoming hearings -->
<?php if (!empty($upcomingHearings)): ?>
<div class="nx-card mb-4">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
        Upcoming court hearings
        <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
            Next 14 days
        </span>
    </div>
    <?php foreach ($upcomingHearings as $h):
        $days = ceil((strtotime($h['court_date']) - time()) / 86400);
    ?>
    <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                 border-bottom:1px solid #F9FAFB">
        <div style="width:44px; height:44px; border-radius:10px; flex-shrink:0;
                     background:<?= $days <= 3 ? '#FEF2F2' : '#EEF2FF' ?>;
                     color:<?= $days <= 3 ? '#DC2626' : '#4F46E5' ?>;
                     display:flex; flex-direction:column; align-items:center;
                     justify-content:center; font-size:0.7rem; line-height:1.2">
            <span style="font-size:1rem; font-weight:700"><?= date('j', strtotime($h['court_date'])) ?></span>
            <span><?= date('M', strtotime($h['court_date'])) ?></span>
        </div>
        <div style="flex:1">
            <a href="<?= publicUrl('cases/'.$h['id']) ?>"
               style="font-size:0.875rem; font-weight:500; color:#111827; text-decoration:none">
                <?= htmlspecialchars($h['title']) ?>
            </a>
            <div style="font-size:0.75rem; color:#9CA3AF; margin-top:1px">
                <?= htmlspecialchars($h['client_name'] ?? '—') ?>
                <?= $h['court_name'] ? '&nbsp;·&nbsp; '.htmlspecialchars($h['court_name']) : '' ?>
            </div>
        </div>
        <div style="font-size:0.78rem; font-weight:500; color:<?= $days <= 3 ? '#DC2626' : '#6B7280' ?>">
            <?= $days === 0 ? 'Today' : ($days === 1 ? 'Tomorrow' : 'In '.$days.' days') ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Recent cases -->
<div class="nx-card">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">Recent cases</div>
    <?php if (empty($recentCases)): ?>
        <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
            No cases yet.
        </div>
    <?php else: ?>
    <table class="table mb-0" style="font-size:0.875rem">
        <thead style="font-size:0.78rem; color:#6B7280; text-transform:uppercase; letter-spacing:0.04em">
            <tr>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Case</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Client</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Type</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Status</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Opened</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($recentCases as $c): ?>
        <tr>
            <td style="border-color:#F3F4F6; padding:0.65rem 0">
                <a href="<?= publicUrl('cases/'.$c['id']) ?>"
                   style="color:#111827; font-weight:500; text-decoration:none">
                    <?= htmlspecialchars($c['title']) ?>
                </a>
                <div style="font-size:0.72rem; color:#9CA3AF; font-family:monospace">
                    <?= htmlspecialchars($c['case_number'] ?? '') ?>
                </div>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= htmlspecialchars($c['client_name'] ?? '—') ?>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= ucfirst($c['case_type']) ?>
            </td>
            <td style="border-color:#F3F4F6; padding:0.65rem 0">
                <?= ucfirst(str_replace('_',' ',$c['status'])) ?>
            </td>
            <td style="border-color:#F3F4F6; color:#9CA3AF; padding:0.65rem 0; font-size:0.82rem">
                <?= $c['opened_date'] ? formatDate($c['opened_date']) : timeAgo($c['created_at']) ?>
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