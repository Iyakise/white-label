<?php ob_start();
$statusColors = [
    'scheduled' => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'confirmed' => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'completed' => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'cancelled' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'no_show'   => ['bg'=>'#FFF7ED','color'=>'#C2410C'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Appointments</h1>
        <p class="nx-page-sub">Schedule and manage patient appointments</p>
    </div>
    <a href="<?= publicUrl('appointments/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New appointment
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total',      'val'=>$stats['total'],     'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-calendar'],
        ['label'=>'Today',      'val'=>$stats['today'],     'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-calendar-event'],
        ['label'=>'Completed',  'val'=>$stats['completed'], 'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-circle-check'],
        ['label'=>'Cancelled',  'val'=>$stats['cancelled'], 'color'=>'#DC2626','bg'=>'#FEF2F2','icon'=>'ti-calendar-x'],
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

<!-- Today's appointments -->
<?php if (!empty($today)): ?>
<div class="nx-card mb-3" style="border-left:3px solid #4F46E5">
    <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem; color:#4F46E5">
        <i class="ti ti-calendar-event"></i> Today's appointments
    </div>
    <?php foreach ($today as $a):
        $sc = $statusColors[$a['status']] ?? $statusColors['scheduled'];
    ?>
    <div style="display:flex; align-items:center; gap:12px; padding:0.5rem 0;
                 border-bottom:1px solid #F9FAFB">
        <div style="font-size:0.8rem; font-weight:600; color:#4F46E5; min-width:50px">
            <?= $a['appointment_time'] ? date('H:i', strtotime($a['appointment_time'])) : '—' ?>
        </div>
        <div style="flex:1">
            <div style="font-size:0.875rem; font-weight:500; color:#111827">
                <?= htmlspecialchars($a['patient_name'] ?? 'Unknown patient') ?>
            </div>
            <div style="font-size:0.75rem; color:#9CA3AF">
                <?= htmlspecialchars($a['title']) ?>
                <?= $a['doctor_name'] ? '&nbsp;·&nbsp; Dr. '.htmlspecialchars($a['doctor_name']) : '' ?>
            </div>
        </div>
        <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                      padding:2px 8px; border-radius:99px; font-size:0.72rem; font-weight:500">
            <?= ucfirst($a['status']) ?>
        </span>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- All appointments -->
<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($appointments)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-calendar" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No appointments yet.
            <a href="<?= publicUrl('appointments/create') ?>">Schedule one now</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Appointment</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Patient</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Doctor</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Date & time</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($appointments as $a):
            $sc = $statusColors[$a['status']] ?? $statusColors['scheduled'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle; font-weight:500">
                <a href="<?= publicUrl('appointments/'.$a['id']) ?>"
                   style="color:#111827; text-decoration:none">
                    <?= htmlspecialchars($a['title']) ?>
                </a>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($a['patient_name'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= $a['doctor_name'] ? 'Dr. '.htmlspecialchars($a['doctor_name']) : '—' ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= $a['appointment_date'] ? formatDate($a['appointment_date']) : '—' ?>
                <?= $a['appointment_time'] ? ' '.date('H:i', strtotime($a['appointment_time'])) : '' ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:3px 10px; border-radius:99px;
                              font-size:0.75rem; font-weight:500">
                    <?= ucfirst($a['status']) ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('appointments/'.$a['id'].'/edit') ?>"
                   style="font-size:0.78rem; color:#374151; text-decoration:none;
                           border:1px solid #E5E7EB; border-radius:6px; padding:3px 10px">
                    Edit
                </a>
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