<?php ob_start();
$genderColors = [
    'male'   => ['bg'=>'#EFF6FF','color'=>'#1D4ED8'],
    'female' => ['bg'=>'#FDF4FF','color'=>'#7E22CE'],
    'other'  => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Patients</h1>
        <p class="nx-page-sub">All registered patients</p>
    </div>
    <a href="<?= publicUrl('patients/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New patient
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total patients', 'val'=>$stats['total'],  'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-users'],
        ['label'=>'Active',         'val'=>$stats['active'], 'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-user-check'],
        ['label'=>'Male',           'val'=>$stats['male'],   'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-gender-male'],
        ['label'=>'Female',         'val'=>$stats['female'], 'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-gender-female'],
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

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($patients)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-users" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No patients registered yet.
            <a href="<?= publicUrl('patients/create') ?>">Register your first patient</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Patient</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Age</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Gender</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Blood group</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Phone</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Registered</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($patients as $p):
            $gc = $genderColors[$p['gender'] ?? 'other'] ?? $genderColors['other'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <div style="display:flex; align-items:center; gap:10px">
                    <div style="width:34px; height:34px; border-radius:50%;
                                 background:#4F46E5; color:#fff; display:flex;
                                 align-items:center; justify-content:center;
                                 font-size:0.75rem; font-weight:600; flex-shrink:0">
                        <?= strtoupper(substr($p['first_name'],0,1).substr($p['last_name'],0,1)) ?>
                    </div>
                    <div>
                        <a href="<?= publicUrl('patients/'.$p['id']) ?>"
                           style="font-weight:500; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($p['full_name']) ?>
                        </a>
                        <?php if ($p['email']): ?>
                        <div style="font-size:0.75rem; color:#9CA3AF">
                            <?= htmlspecialchars($p['email']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= $p['age'] ? $p['age'].' yrs' : '—' ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <?php if ($p['gender']): ?>
                <span style="background:<?= $gc['bg'] ?>; color:<?= $gc['color'] ?>;
                              padding:3px 10px; border-radius:99px;
                              font-size:0.75rem; font-weight:500">
                    <?= ucfirst($p['gender']) ?>
                </span>
                <?php else: ?>—<?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($p['blood_group'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= htmlspecialchars($p['phone'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#9CA3AF; font-size:0.8rem">
                <?= timeAgo($p['created_at']) ?>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('patients/'.$p['id']) ?>"
                   style="font-size:0.78rem; color:#374151; text-decoration:none;
                           border:1px solid #E5E7EB; border-radius:6px; padding:3px 10px">
                    View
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