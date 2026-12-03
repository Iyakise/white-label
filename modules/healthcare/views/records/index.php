<?php ob_start();
$typeColors = [
    'consultation' => ['bg'=>'#EEF2FF','color'=>'#3730A3','icon'=>'ti-stethoscope'],
    'diagnosis'    => ['bg'=>'#FEF2F2','color'=>'#B91C1C','icon'=>'ti-clipboard-heart'],
    'prescription' => ['bg'=>'#F0FDF4','color'=>'#15803D','icon'=>'ti-pill'],
    'lab_result'   => ['bg'=>'#FFFBEB','color'=>'#B45309','icon'=>'ti-test-pipe'],
    'surgery'      => ['bg'=>'#FFF7ED','color'=>'#C2410C','icon'=>'ti-scalpel'],
    'vaccination'  => ['bg'=>'#F0F9FF','color'=>'#0369A1','icon'=>'ti-vaccine'],
    'other'        => ['bg'=>'#F9FAFB','color'=>'#6B7280','icon'=>'ti-file-text'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Medical records</h1>
        <p class="nx-page-sub">All patient medical documentation</p>
    </div>
    <a href="<?= publicUrl('records/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New record
    </a>
</div>

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($records)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-file-text" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No medical records yet.
            <a href="<?= publicUrl('records/create') ?>">Create the first record</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Record</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Patient</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Doctor</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Type</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Date</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($records as $r):
            $tc = $typeColors[$r['record_type']] ?? $typeColors['other'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <div style="display:flex; align-items:center; gap:10px">
                    <div style="width:32px; height:32px; border-radius:8px; flex-shrink:0;
                                 background:<?= $tc['bg'] ?>; color:<?= $tc['color'] ?>;
                                 display:flex; align-items:center; justify-content:center; font-size:0.9rem">
                        <i class="ti <?= $tc['icon'] ?>"></i>
                    </div>
                    <a href="<?= publicUrl('records/'.$r['id']) ?>"
                       style="font-weight:500; color:#111827; text-decoration:none">
                        <?= htmlspecialchars($r['title']) ?>
                    </a>
                </div>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($r['patient_name'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= $r['doctor_name'] ? 'Dr. '.htmlspecialchars($r['doctor_name']) : '—' ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:<?= $tc['bg'] ?>; color:<?= $tc['color'] ?>;
                              padding:3px 10px; border-radius:99px; font-size:0.75rem; font-weight:500">
                    <?= ucfirst(str_replace('_',' ',$r['record_type'])) ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#9CA3AF; font-size:0.82rem">
                <?= $r['record_date'] ? formatDate($r['record_date']) : '—' ?>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('records/'.$r['id'].'/edit') ?>"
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