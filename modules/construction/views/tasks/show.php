<?php ob_start();
$statusColors = [
    'todo'        => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
    'in_progress' => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
    'review'      => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'done'        => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'blocked'     => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
];
$sc = $statusColors[$task['status']] ?? $statusColors['todo'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($task['title']) ?></h1>
        <p class="nx-page-sub">Created <?= timeAgo($task['created_at']) ?></p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('tasks/'.$task['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('tasks') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none; display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem">Description</div>
            <p style="font-size:0.875rem; color:#6B7280; line-height:1.7; margin:0">
                <?= $task['description']
                    ? nl2br(htmlspecialchars($task['description']))
                    : '<span style="color:#D1D5DB">No description provided.</span>' ?>
            </p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Task details
            </div>
            <?php
            $rows = [
                ['label'=>'Status',      'val'=> ucfirst(str_replace('_',' ',$task['status']))],
                ['label'=>'Priority',    'val'=> ucfirst($task['priority'])],
                ['label'=>'Due date',    'val'=> $task['due_date'] ? formatDate($task['due_date']) : '—'],
            ];
            foreach ($rows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500"><?= htmlspecialchars((string)$r['val']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';