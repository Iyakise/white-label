<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Projects</h1>
        <p class="nx-page-sub">Manage all your construction projects</p>
    </div>
    <a href="<?= publicUrl('projects/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New project
    </a>
</div>

<!-- Stats row -->
<div class="row g-3 mb-4">
    <?php
    $statItems = [
        ['label'=>'Total',     'val'=>$stats['total'],     'color'=>'#4F46E5', 'bg'=>'#EEF2FF', 'icon'=>'ti-briefcase'],
        ['label'=>'Active',    'val'=>$stats['active'],    'color'=>'#16A34A', 'bg'=>'#F0FDF4', 'icon'=>'ti-progress'],
        ['label'=>'Completed', 'val'=>$stats['completed'], 'color'=>'#0EA5E9', 'bg'=>'#F0F9FF', 'icon'=>'ti-circle-check'],
        ['label'=>'Overdue',   'val'=>$stats['overdue'],   'color'=>'#DC2626', 'bg'=>'#FEF2F2', 'icon'=>'ti-alert-triangle'],
    ];
    foreach ($statItems as $s): ?>
    <div class="col-6 col-xl-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:<?= $s['bg'] ?>; color:<?= $s['color'] ?>">
                <i class="ti <?= $s['icon'] ?>"></i>
            </div>
            <div>
                <div class="nx-stat-val"><?= $s['val'] ?? 0 ?></div>
                <div class="nx-stat-label"><?= $s['label'] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Filter bar -->
<div class="nx-card mb-3" style="padding:0.75rem 1rem">
    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center">
        <input type="text" id="search" placeholder="Search projects..."
               class="form-control form-control-sm" style="max-width:220px"
               onkeyup="filterTable()">
        <select id="statusFilter" class="form-select form-select-sm"
                style="max-width:150px" onchange="filterTable()">
            <option value="">All statuses</option>
            <option value="planning">Planning</option>
            <option value="active">Active</option>
            <option value="on_hold">On hold</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <select id="priorityFilter" class="form-select form-select-sm"
                style="max-width:150px" onchange="filterTable()">
            <option value="">All priorities</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
            <option value="critical">Critical</option>
        </select>
    </div>
</div>

<!-- Projects table -->
<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($projects)): ?>
        <div style="text-align:center; padding:3rem 1rem; color:#9CA3AF">
            <i class="ti ti-briefcase" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No projects yet. <a href="<?= publicUrl('projects/create') ?>">Create your first project</a>
        </div>
    <?php else: ?>
    <div style="overflow-x:auto">
        <table class="table table-hover mb-0" id="projectsTable">
            <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                          letter-spacing:0.05em; color:#6B7280">
                <tr>
                    <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Project</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Client</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Priority</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Progress</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Due date</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
                </tr>
            </thead>
            <tbody style="font-size:0.875rem">
            <?php foreach ($projects as $p): 
                $progress = $p['total_tasks'] > 0
                    ? round(($p['done_tasks'] / $p['total_tasks']) * 100) : 0;
                $statusColors = [
                    'planning'  => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
                    'active'    => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'on_hold'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'completed' => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
                    'cancelled' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                ];
                $priorityColors = [
                    'low'      => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                    'medium'   => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
                    'high'     => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'critical' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                ];
                $sc = $statusColors[$p['status']]   ?? $statusColors['planning'];
                $pc = $priorityColors[$p['priority']] ?? $priorityColors['medium'];
            ?>
            <tr data-status="<?= $p['status'] ?>" data-priority="<?= $p['priority'] ?>">
                <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                    <a href="<?= publicUrl('projects/'.$p['id']) ?>"
                       style="font-weight:500; color:#111827; text-decoration:none">
                        <?= htmlspecialchars($p['name']) ?>
                    </a>
                    <?php if ($p['total_tasks'] > 0): ?>
                    <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                        <?= $p['done_tasks'] ?>/<?= $p['total_tasks'] ?> tasks
                    </div>
                    <?php endif; ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                    <?= htmlspecialchars($p['client_name'] ?? '—') ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle">
                    <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                                 padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                        <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                    </span>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle">
                    <span style="background:<?= $pc['bg'] ?>; color:<?= $pc['color'] ?>;
                                 padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                        <?= ucfirst($p['priority']) ?>
                    </span>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; min-width:120px">
                    <div style="display:flex; align-items:center; gap:8px">
                        <div style="flex:1; height:5px; background:#E5E7EB; border-radius:99px; overflow:hidden">
                            <div style="width:<?= $progress ?>%; height:100%;
                                        background:#4F46E5; border-radius:99px"></div>
                        </div>
                        <span style="font-size:0.75rem; color:#6B7280; white-space:nowrap">
                            <?= $progress ?>%
                        </span>
                    </div>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                    <?= $p['end_date'] ? formatDate($p['end_date']) : '—' ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; text-align:right">
                    <a href="<?= publicUrl('projects/'.$p['id']) ?>"
                       class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:6px;
                                                  font-size:0.78rem; color:#374151; padding:3px 10px;
                                                  text-decoration:none">
                        View
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<script>
function filterTable() {
    const search   = document.getElementById('search').value.toLowerCase();
    const status   = document.getElementById('statusFilter').value;
    const priority = document.getElementById('priorityFilter').value;
    document.querySelectorAll('#projectsTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        const s    = row.dataset.status;
        const p    = row.dataset.priority;
        const show = text.includes(search)
            && (status   === '' || s === status)
            && (priority === '' || p === priority);
        row.style.display = show ? '' : 'none';
    });
}
</script>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';