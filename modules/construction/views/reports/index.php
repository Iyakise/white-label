<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Reports</h1>
        <p class="nx-page-sub">Overview of your construction platform performance</p>
    </div>
</div>

<!-- Project stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total projects',  'val'=>$projectStats['total'],     'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-briefcase'],
        ['label'=>'Active',          'val'=>$projectStats['active'],    'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-progress'],
        ['label'=>'Completed',       'val'=>$projectStats['completed'], 'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-circle-check'],
        ['label'=>'On hold',         'val'=>$projectStats['on_hold'],   'color'=>'#B45309','bg'=>'#FFFBEB','icon'=>'ti-pause'],
    ];
    foreach ($cards as $c): ?>
    <div class="col-6 col-xl-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:<?= $c['bg'] ?>; color:<?= $c['color'] ?>">
                <i class="ti <?= $c['icon'] ?>"></i>
            </div>
            <div>
                <div class="nx-stat-val"><?= $c['val'] ?? 0 ?></div>
                <div class="nx-stat-label"><?= $c['label'] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <!-- Budget summary -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1.2rem">
                Budget overview
            </div>
            <?php
            $budget = $projectStats['total_budget'] ?? 0;
            $spent  = $projectStats['total_spent']  ?? 0;
            $pct    = $budget > 0 ? min(100, round(($spent / $budget) * 100)) : 0;
            ?>
            <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem; font-size:0.85rem">
                <span style="color:#6B7280">Total budget</span>
                <span style="font-weight:600">$<?= number_format($budget, 2) ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:0.75rem; font-size:0.85rem">
                <span style="color:#6B7280">Total spent</span>
                <span style="font-weight:600; color:<?= $pct > 90 ? '#DC2626' : '#111827' ?>">
                    $<?= number_format($spent, 2) ?>
                </span>
            </div>
            <div style="height:8px; background:#E5E7EB; border-radius:99px; overflow:hidden; margin-bottom:0.5rem">
                <div style="width:<?= $pct ?>%; height:100%; border-radius:99px;
                             background:<?= $pct > 90 ? '#DC2626' : '#4F46E5' ?>"></div>
            </div>
            <div style="font-size:0.78rem; color:#9CA3AF; text-align:right">
                <?= $pct ?>% of budget used
            </div>
        </div>
    </div>

    <!-- Task summary -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1.2rem">
                Task summary
            </div>
            <?php
            $taskRows = [
                ['label'=>'Total tasks',   'val'=>$taskStats['total'],       'color'=>'#4F46E5'],
                ['label'=>'Completed',     'val'=>$taskStats['done'],        'color'=>'#16A34A'],
                ['label'=>'In progress',   'val'=>$taskStats['in_progress'], 'color'=>'#D97706'],
                ['label'=>'Blocked',       'val'=>$taskStats['blocked'],     'color'=>'#DC2626'],
                ['label'=>'Overdue',       'val'=>$taskStats['overdue'],     'color'=>'#DC2626'],
            ];
            foreach ($taskRows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:600; color:<?= $r['color'] ?>"><?= $r['val'] ?? 0 ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Recent projects -->
<div class="nx-card">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">Recent projects</div>
    <?php if (empty($recentProjects)): ?>
        <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
            No projects yet.
        </div>
    <?php else: ?>
    <table class="table mb-0" style="font-size:0.875rem">
        <thead style="font-size:0.78rem; color:#6B7280; text-transform:uppercase; letter-spacing:0.04em">
            <tr>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Project</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Client</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Status</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Created</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($recentProjects as $p): ?>
        <tr>
            <td style="border-color:#F3F4F6; padding:0.65rem 0">
                <a href="<?= publicUrl('projects/'.$p['id']) ?>"
                   style="color:#111827; text-decoration:none; font-weight:500">
                    <?= htmlspecialchars($p['name']) ?>
                </a>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= htmlspecialchars($p['client_name'] ?? '—') ?>
            </td>
            <td style="border-color:#F3F4F6; padding:0.65rem 0">
                <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
            </td>
            <td style="border-color:#F3F4F6; color:#9CA3AF; padding:0.65rem 0; font-size:0.82rem">
                <?= timeAgo($p['created_at']) ?>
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