<?php ob_start();
$statusColors = [
    'todo'        => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
    'in_progress' => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
    'review'      => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'done'        => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'blocked'     => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Tasks</h1>
        <p class="nx-page-sub">All tasks across every project</p>
    </div>
    <a href="<?= publicUrl('tasks/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New task
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $items = [
        ['label'=>'Total',       'val'=>$stats['total'],       'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-check-list'],
        ['label'=>'In progress', 'val'=>$stats['in_progress'], 'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-progress'],
        ['label'=>'Done',        'val'=>$stats['done'],        'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-circle-check'],
        ['label'=>'Overdue',     'val'=>$stats['overdue'],     'color'=>'#DC2626','bg'=>'#FEF2F2','icon'=>'ti-alert-triangle'],
    ];
    foreach ($items as $s): ?>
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

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($tasks)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-check-list" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No tasks yet. <a href="<?= publicUrl('tasks/create') ?>">Create your first task</a>
        </div>
    <?php else: ?>
    <div style="overflow-x:auto">
        <table class="table table-hover mb-0">
            <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                          letter-spacing:0.05em; color:#6B7280">
                <tr>
                    <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Task</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Project</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Assigned to</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Priority</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Due</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
                </tr>
            </thead>
            <tbody style="font-size:0.875rem">
            <?php foreach ($tasks as $task):
                $sc = $statusColors[$task['status']] ?? $statusColors['todo'];
                $pc = [
                    'low'      => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                    'medium'   => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
                    'high'     => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'critical' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                ][$task['priority']] ?? ['bg'=>'#F9FAFB','color'=>'#6B7280'];
            ?>
            <tr>
                <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                    <a href="<?= publicUrl('tasks/'.$task['id']) ?>"
                       style="font-weight:500; color:#111827; text-decoration:none;
                               <?= $task['status']==='done' ? 'text-decoration:line-through; color:#9CA3AF' : '' ?>">
                        <?= htmlspecialchars($task['title']) ?>
                    </a>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                    <?= $task['project_name'] ? htmlspecialchars($task['project_name']) : '—' ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                    <?= $task['assigned_name'] ? htmlspecialchars($task['assigned_name']) : '—' ?>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle">
                    <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                                  padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                        <?= ucfirst(str_replace('_',' ',$task['status'])) ?>
                    </span>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle">
                    <span style="background:<?= $pc['bg'] ?>; color:<?= $pc['color'] ?>;
                                  padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                        <?= ucfirst($task['priority']) ?>
                    </span>
                </td>
                <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                    <?= $task['due_date'] ? formatDate($task['due_date']) : '—' ?>
                </td>
                <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                    <a href="<?= publicUrl('tasks/'.$task['id'].'/edit') ?>"
                       style="font-size:0.78rem; color:#6B7280; text-decoration:none">
                        <i class="ti ti-edit"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';