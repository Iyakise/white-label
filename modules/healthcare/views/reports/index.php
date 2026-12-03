<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Reports</h1>
        <p class="nx-page-sub">Healthcare platform overview</p>
    </div>
</div>

<!-- Patient stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total patients', 'val'=>$patientStats['total'],       'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-users'],
        ['label'=>'Active patients','val'=>$patientStats['active'],      'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-user-check'],
        ['label'=>'Appointments',  'val'=>$appointmentStats['total'],    'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-calendar'],
        ['label'=>'Records',       'val'=>$recordStats['total'],         'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-file-text'],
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
    <!-- Appointment breakdown -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Appointment breakdown
            </div>
            <?php
            $apptRows = [
                ['label'=>'Scheduled', 'val'=>$appointmentStats['scheduled'], 'color'=>'#4F46E5'],
                ['label'=>'Completed', 'val'=>$appointmentStats['completed'], 'color'=>'#16A34A'],
                ['label'=>'Cancelled', 'val'=>$appointmentStats['cancelled'], 'color'=>'#DC2626'],
                ['label'=>'Today',     'val'=>$appointmentStats['today'],     'color'=>'#D97706'],
            ];
            foreach ($apptRows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:600; color:<?= $r['color'] ?>"><?= $r['val'] ?? 0 ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Record types -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Medical record types
            </div>
            <?php
            $recRows = [
                ['label'=>'Consultations', 'val'=>$recordStats['consultations'], 'color'=>'#4F46E5'],
                ['label'=>'Diagnoses',     'val'=>$recordStats['diagnoses'],     'color'=>'#DC2626'],
                ['label'=>'Prescriptions', 'val'=>$recordStats['prescriptions'], 'color'=>'#16A34A'],
                ['label'=>'Other',         'val'=>($recordStats['total'] - $recordStats['consultations'] - $recordStats['diagnoses'] - $recordStats['prescriptions']), 'color'=>'#9CA3AF'],
            ];
            foreach ($recRows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:600; color:<?= $r['color'] ?>"><?= $r['val'] ?? 0 ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Today's appointments -->
<div class="nx-card mb-4">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
        Today's schedule
        <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
            <?= date('l, F j') ?>
        </span>
    </div>
    <?php if (empty($todayAppointments)): ?>
        <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
            No appointments scheduled for today.
        </div>
    <?php else: ?>
        <?php foreach ($todayAppointments as $a): ?>
        <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                     border-bottom:1px solid #F9FAFB; font-size:0.875rem">
            <div style="font-weight:600; color:#4F46E5; min-width:50px; font-size:0.8rem">
                <?= $a['appointment_time'] ? date('H:i', strtotime($a['appointment_time'])) : '—' ?>
            </div>
            <div style="flex:1">
                <div style="font-weight:500; color:#111827">
                    <?= htmlspecialchars($a['patient_name'] ?? '—') ?>
                </div>
                <div style="font-size:0.75rem; color:#9CA3AF">
                    <?= htmlspecialchars($a['title']) ?>
                    <?= $a['doctor_name'] ? '&nbsp;·&nbsp; Dr. '.htmlspecialchars($a['doctor_name']) : '' ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Recent patients -->
<div class="nx-card">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
        Recently registered patients
    </div>
    <?php if (empty($recentPatients)): ?>
        <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
            No patients yet.
        </div>
    <?php else: ?>
    <table class="table mb-0" style="font-size:0.875rem">
        <thead style="font-size:0.78rem; color:#6B7280; text-transform:uppercase; letter-spacing:0.04em">
            <tr>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Name</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Age</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Gender</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Registered</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($recentPatients as $p): ?>
        <tr>
            <td style="border-color:#F3F4F6; padding:0.65rem 0">
                <a href="<?= publicUrl('patients/'.$p['id']) ?>"
                   style="color:#111827; text-decoration:none; font-weight:500">
                    <?= htmlspecialchars($p['full_name']) ?>
                </a>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= $p['age'] ? $p['age'].' yrs' : '—' ?>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= ucfirst($p['gender'] ?? '—') ?>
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