<?php ob_start();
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
$sc = $statusColors[$project['status']]    ?? $statusColors['planning'];
$pc = $priorityColors[$project['priority']] ?? $priorityColors['medium'];
$doneTasks  = count(array_filter($tasks, fn($t) => $t['status'] === 'done'));
$totalTasks = count($tasks);
$progress   = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;
?>

<div class="nx-page-header">
    <div>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px">
            <h1 class="nx-page-title" style="margin:0">
                <?= htmlspecialchars($project['name']) ?>
            </h1>
            <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                          padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                <?= ucfirst(str_replace('_',' ',$project['status'])) ?>
            </span>
            <span style="background:<?= $pc['bg'] ?>; color:<?= $pc['color'] ?>;
                          padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                <?= ucfirst($project['priority']) ?>
            </span>
        </div>
        <p class="nx-page-sub">
            <?= $project['client_name'] ? 'Client: '.htmlspecialchars($project['client_name']).' &nbsp;·&nbsp;' : '' ?>
            <?= $project['site_name']   ? 'Site: '.htmlspecialchars($project['site_name']).'  &nbsp;·&nbsp;' : '' ?>
            Created <?= timeAgo($project['created_at']) ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('projects/'.$project['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('projects') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none; display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:#EEF2FF; color:#4F46E5">
                <i class="ti ti-check-list"></i>
            </div>
            <div>
                <div class="nx-stat-val"><?= $totalTasks ?></div>
                <div class="nx-stat-label">Total tasks</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:#F0FDF4; color:#16A34A">
                <i class="ti ti-circle-check"></i>
            </div>
            <div>
                <div class="nx-stat-val"><?= $doneTasks ?></div>
                <div class="nx-stat-label">Completed</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:#FFFBEB; color:#D97706">
                <i class="ti ti-calendar"></i>
            </div>
            <div>
                <div class="nx-stat-val">
                    <?= $project['end_date'] ? formatDate($project['end_date'],'M j') : '—' ?>
                </div>
                <div class="nx-stat-label">Due date</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:#F0F9FF; color:#0369A1">
                <i class="ti ti-currency-dollar"></i>
            </div>
            <div>
                <div class="nx-stat-val">
                    <?= $project['budget'] ? '$'.number_format($project['budget'],0) : '—' ?>
                </div>
                <div class="nx-stat-label">Budget</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <!-- Tasks -->
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">Tasks
                    <span style="font-size:0.8rem; color:#9CA3AF; font-weight:400; margin-left:4px">
                        <?= $progress ?>% complete
                    </span>
                </div>
                <a href="<?= publicUrl('tasks/create?project_id='.$project['id']) ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Add task
                </a>
            </div>

            <!-- Progress bar -->
            <div style="height:5px; background:#E5E7EB; border-radius:99px;
                         overflow:hidden; margin-bottom:1.2rem">
                <div style="width:<?= $progress ?>%; height:100%;
                             background:#4F46E5; border-radius:99px; transition:width 0.4s"></div>
            </div>

            <?php if (empty($tasks)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    No tasks yet.
                    <a href="<?= publicUrl('tasks/create?project_id='.$project['id']) ?>">
                        Add the first task
                    </a>
                </div>
            <?php else: ?>
                <?php
                $taskStatusColors = [
                    'todo'        => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                    'in_progress' => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
                    'review'      => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'done'        => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'blocked'     => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                ];
                foreach ($tasks as $task):
                    $tc = $taskStatusColors[$task['status']] ?? $taskStatusColors['todo'];
                ?>
                <div style="display:flex; align-items:center; gap:12px;
                             padding:0.75rem 0; border-bottom:1px solid #F3F4F6">
                    <div style="flex:1; min-width:0">
                        <a href="<?= publicUrl('tasks/'.$task['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827;
                                   text-decoration:none;
                                   <?= $task['status']==='done' ? 'text-decoration:line-through; color:#9CA3AF' : '' ?>">
                            <?= htmlspecialchars($task['title']) ?>
                        </a>
                        <?php if ($task['assigned_name']): ?>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                            <i class="ti ti-user" style="font-size:0.7rem"></i>
                            <?= htmlspecialchars($task['assigned_name']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($task['due_date']): ?>
                    <div style="font-size:0.75rem; color:#9CA3AF; white-space:nowrap">
                        <?= formatDate($task['due_date'], 'M j') ?>
                    </div>
                    <?php endif; ?>
                    <span style="background:<?= $tc['bg'] ?>; color:<?= $tc['color'] ?>;
                                  padding:2px 8px; border-radius:99px; font-size:0.72rem;
                                  font-weight:500; white-space:nowrap">
                        <?= ucfirst(str_replace('_',' ',$task['status'])) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Project info -->
        <div class="nx-card mb-3">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Project info
            </div>
            <?php
            $infoRows = [
                ['label'=>'Client',     'val'=> $project['client_name'] ?? '—'],
                ['label'=>'Site',       'val'=> $project['site_name']   ?? '—'],
                ['label'=>'Start date', 'val'=> $project['start_date'] ? formatDate($project['start_date']) : '—'],
                ['label'=>'End date',   'val'=> $project['end_date']   ? formatDate($project['end_date'])   : '—'],
                ['label'=>'Budget',     'val'=> $project['budget'] ? '$'.number_format($project['budget'],2) : '—'],
                ['label'=>'Spent',      'val'=> '$'.number_format($project['spent'] ?? 0, 2)],
                ['label'=>'Created by', 'val'=> $project['created_by_name'] ?? '—'],
            ];
            foreach ($infoRows as $row): ?>
            <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $row['label'] ?></span>
                <span style="font-weight:500; color:#111827">
                    <?= htmlspecialchars((string)$row['val']) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Description -->
        <?php if ($project['description']): ?>
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem">Notes</div>
            <p style="font-size:0.875rem; color:#6B7280; margin:0; line-height:1.6">
                <?= nl2br(htmlspecialchars($project['description'])) ?>
            </p>
        </div>
        <?php endif; ?>

        <!-- File attachments -->
        <?php
            $module  = 'projects';
            $refId   = $project['id'];
            $backUrl = 'projects/' . $project['id'];
            require VIEW_PATH . '/partials/files.php';
        ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';