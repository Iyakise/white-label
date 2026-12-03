<?php ob_start();
$statusColors = [
    'scheduled'  => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'confirmed'  => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'completed'  => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'cancelled'  => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
    'no_show'    => ['bg'=>'#FFF7ED','color'=>'#C2410C'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($patient['full_name']) ?></h1>
        <p class="nx-page-sub">
            Patient ID #<?= $patient['id'] ?>
            <?= $patient['age'] ? '&nbsp;·&nbsp; '.$patient['age'].' years old' : '' ?>
            <?= $patient['blood_group'] ? '&nbsp;·&nbsp; Blood: '.$patient['blood_group'] : '' ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('patients/'.$patient['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('patients') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">

        <!-- Appointments -->
        <div class="nx-card mb-3">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">
                    Appointments
                    <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
                        (<?= count($appointments) ?>)
                    </span>
                </div>
                <a href="<?= publicUrl('appointments/create?patient_id='.$patient['id']) ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Schedule
                </a>
            </div>
            <?php if (empty($appointments)): ?>
                <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
                    No appointments yet.
                </div>
            <?php else: ?>
                <?php foreach ($appointments as $a):
                    $sc = $statusColors[$a['status']] ?? $statusColors['scheduled'];
                ?>
                <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                             border-bottom:1px solid #F9FAFB">
                    <div style="flex:1">
                        <a href="<?= publicUrl('appointments/'.$a['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($a['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                            <?= $a['doctor_name'] ? 'Dr. '.htmlspecialchars($a['doctor_name']) : '' ?>
                            <?= $a['appointment_date'] ? '&nbsp;·&nbsp;'.formatDate($a['appointment_date']) : '' ?>
                        </div>
                    </div>
                    <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                                  padding:2px 8px; border-radius:99px;
                                  font-size:0.72rem; font-weight:500">
                        <?= ucfirst($a['status']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Medical records -->
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">
                    Medical records
                    <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
                        (<?= count($records) ?>)
                    </span>
                </div>
                <a href="<?= publicUrl('records/create?patient_id='.$patient['id']) ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Add record
                </a>
            </div>
            <?php if (empty($records)): ?>
                <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
                    No records yet.
                </div>
            <?php else: ?>
                <?php
                $typeColors = [
                    'consultation' => ['bg'=>'#EEF2FF','color'=>'#3730A3','icon'=>'ti-stethoscope'],
                    'diagnosis'    => ['bg'=>'#FEF2F2','color'=>'#B91C1C','icon'=>'ti-clipboard-heart'],
                    'prescription' => ['bg'=>'#F0FDF4','color'=>'#15803D','icon'=>'ti-pill'],
                    'lab_result'   => ['bg'=>'#FFFBEB','color'=>'#B45309','icon'=>'ti-test-pipe'],
                    'surgery'      => ['bg'=>'#FFF7ED','color'=>'#C2410C','icon'=>'ti-scalpel'],
                    'vaccination'  => ['bg'=>'#F0F9FF','color'=>'#0369A1','icon'=>'ti-vaccine'],
                    'other'        => ['bg'=>'#F9FAFB','color'=>'#6B7280','icon'=>'ti-file-text'],
                ];
                foreach ($records as $r):
                    $tc = $typeColors[$r['record_type']] ?? $typeColors['other'];
                ?>
                <div style="display:flex; align-items:flex-start; gap:12px; padding:0.65rem 0;
                             border-bottom:1px solid #F9FAFB">
                    <div style="width:32px; height:32px; border-radius:8px; flex-shrink:0;
                                 background:<?= $tc['bg'] ?>; color:<?= $tc['color'] ?>;
                                 display:flex; align-items:center; justify-content:center; font-size:0.9rem">
                        <i class="ti <?= $tc['icon'] ?>"></i>
                    </div>
                    <div style="flex:1">
                        <a href="<?= publicUrl('records/'.$r['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($r['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                            <?= ucfirst(str_replace('_',' ',$r['record_type'])) ?>
                            <?= $r['doctor_name'] ? '&nbsp;·&nbsp; Dr. '.htmlspecialchars($r['doctor_name']) : '' ?>
                            <?= $r['record_date'] ? '&nbsp;·&nbsp;'.formatDate($r['record_date']) : '' ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Patient info sidebar -->
    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Patient details
            </div>
            <?php
            $rows = [
                ['label'=>'Phone',       'val'=> $patient['phone']           ?? '—'],
                ['label'=>'Email',       'val'=> $patient['email']           ?? '—'],
                ['label'=>'Gender',      'val'=> ucfirst($patient['gender']  ?? '—')],
                ['label'=>'Blood group', 'val'=> $patient['blood_group']     ?? '—'],
                ['label'=>'Date of birth','val'=> $patient['date_of_birth'] ? formatDate($patient['date_of_birth']) : '—'],
                ['label'=>'Address',     'val'=> $patient['address']         ?? '—'],
            ];
            foreach ($rows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500; max-width:60%; text-align:right">
                    <?= htmlspecialchars((string)$r['val']) ?>
                </span>
            </div>
            <?php endforeach; ?>

            <?php if ($patient['emergency_contact']): ?>
            <div style="margin-top:1rem; padding:0.75rem; background:#FFF7ED;
                         border-radius:8px; font-size:0.825rem">
                <div style="font-weight:600; color:#C2410C; margin-bottom:4px">
                    <i class="ti ti-alert-triangle"></i> Emergency contact
                </div>
                <div style="color:#374151">
                    <?= htmlspecialchars($patient['emergency_contact']) ?>
                    <?php if ($patient['emergency_phone']): ?>
                    <div style="color:#6B7280; margin-top:2px">
                        <?= htmlspecialchars($patient['emergency_phone']) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($patient['notes']): ?>
            <div style="margin-top:0.75rem">
                <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                             text-transform:uppercase; letter-spacing:0.04em; margin-bottom:4px">
                    Notes
                </div>
                <p style="font-size:0.825rem; color:#374151; margin:0; line-height:1.6">
                    <?= nl2br(htmlspecialchars($patient['notes'])) ?>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';