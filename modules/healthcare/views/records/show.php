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
$tc = $typeColors[$record['record_type']] ?? $typeColors['other'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($record['title']) ?></h1>
        <p class="nx-page-sub">
            <?= ucfirst(str_replace('_',' ',$record['record_type'])) ?>
            <?= $record['record_date'] ? '&nbsp;·&nbsp; '.formatDate($record['record_date']) : '' ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('records/'.$record['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('records') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <?php
        $sections = [
            ['label'=>'Description',  'val'=> $record['description']],
            ['label'=>'Diagnosis',    'val'=> $record['diagnosis']],
            ['label'=>'Prescription', 'val'=> $record['prescription']],
            ['label'=>'Notes',        'val'=> $record['notes']],
        ];
        foreach ($sections as $s):
            if (empty($s['val'])) continue;
        ?>
        <div class="nx-card mb-3">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem;
                         color:#374151">
                <?= $s['label'] ?>
            </div>
            <p style="font-size:0.875rem; color:#6B7280; margin:0; line-height:1.7">
                <?= nl2br(htmlspecialchars($s['val'])) ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Record details
            </div>
            <?php
            $rows = [
                ['label'=>'Patient',  'val'=> $record['patient_name'] ?? '—'],
                ['label'=>'Doctor',   'val'=> $record['doctor_name'] ? 'Dr. '.$record['doctor_name'] : '—'],
                ['label'=>'Type',     'val'=> ucfirst(str_replace('_',' ',$record['record_type']))],
                ['label'=>'Date',     'val'=> $record['record_date'] ? formatDate($record['record_date']) : '—'],
                ['label'=>'Created',  'val'=> timeAgo($record['created_at'])],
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