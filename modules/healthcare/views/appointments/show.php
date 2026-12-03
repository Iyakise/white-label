<?php ob_start();
$statusColors = [
    'scheduled' => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'confirmed' => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'completed' => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'cancelled' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'no_show'   => ['bg'=>'#FFF7ED','color'=>'#C2410C'],
];
$priorityColors = [
    'low'       => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
    'normal'    => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'urgent'    => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'emergency' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
];
$sc = $statusColors[$appointment['status']]   ?? $statusColors['scheduled'];
$pc = $priorityColors[$appointment['priority']] ?? $priorityColors['normal'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($appointment['title']) ?></h1>
        <p class="nx-page-sub">
            <?= $appointment['appointment_date'] ? formatDate($appointment['appointment_date']) : '' ?>
            <?= $appointment['appointment_time'] ? ' at '.date('H:i', strtotime($appointment['appointment_time'])) : '' ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('appointments/'.$appointment['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('appointments') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:640px">
    <div class="nx-card mb-3">
        <div style="display:flex; gap:8px; margin-bottom:1rem">
            <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                          padding:3px 10px; border-radius:99px; font-size:0.8rem; font-weight:500">
                <?= ucfirst($appointment['status']) ?>
            </span>
            <span style="background:<?= $pc['bg'] ?>; color:<?= $pc['color'] ?>;
                          padding:3px 10px; border-radius:99px; font-size:0.8rem; font-weight:500">
                <?= ucfirst($appointment['priority']) ?>
            </span>
        </div>
        <?php
        $rows = [
            ['label'=>'Patient',  'val'=> $appointment['patient_name'] ?? '—'],
            ['label'=>'Doctor',   'val'=> $appointment['doctor_name'] ? 'Dr. '.$appointment['doctor_name'] : '—'],
            ['label'=>'Date',     'val'=> $appointment['appointment_date'] ? formatDate($appointment['appointment_date']) : '—'],
            ['label'=>'Time',     'val'=> $appointment['appointment_time'] ? date('H:i', strtotime($appointment['appointment_time'])) : '—'],
            ['label'=>'Duration', 'val'=> $appointment['duration_mins'].' minutes'],
        ];
        foreach ($rows as $r): ?>
        <div style="display:flex; justify-content:space-between; padding:0.55rem 0;
                     border-bottom:1px solid #F9FAFB; font-size:0.875rem">
            <span style="color:#6B7280"><?= $r['label'] ?></span>
            <span style="font-weight:500"><?= htmlspecialchars((string)$r['val']) ?></span>
        </div>
        <?php endforeach; ?>

        <?php if ($appointment['description']): ?>
        <div style="margin-top:1rem">
            <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                         text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px">
                Notes
            </div>
            <p style="font-size:0.875rem; color:#374151; margin:0; line-height:1.6">
                <?= nl2br(htmlspecialchars($appointment['description'])) ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';