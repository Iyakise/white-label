<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Doctors</h1>
        <p class="nx-page-sub">Medical staff directory</p>
    </div>
    <a href="<?= publicUrl('doctors/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> Add doctor
    </a>
</div>

<?php if (empty($doctors)): ?>
    <div class="nx-card" style="text-align:center; padding:3rem; color:#9CA3AF">
        <i class="ti ti-stethoscope" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
        No doctors registered yet.
        <a href="<?= publicUrl('doctors/create') ?>">Add your first doctor</a>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($doctors as $d): ?>
    <div class="col-md-6 col-xl-4">
        <div class="nx-card">
            <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:0.75rem">
                <div style="width:44px; height:44px; border-radius:50%; flex-shrink:0;
                             background:#4F46E5; color:#fff; display:flex;
                             align-items:center; justify-content:center;
                             font-size:0.9rem; font-weight:600">
                    Dr
                </div>
                <div style="flex:1">
                    <div style="font-weight:600; font-size:0.95rem; color:#111827">
                        Dr. <?= htmlspecialchars($d['name']) ?>
                    </div>
                    <?php if ($d['specialization']): ?>
                    <div style="font-size:0.8rem; color:#4F46E5; margin-top:1px">
                        <?= htmlspecialchars($d['specialization']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if (!$d['is_active']): ?>
                <span style="font-size:0.7rem; background:#FEF2F2; color:#B91C1C;
                              padding:2px 8px; border-radius:99px; font-weight:500">
                    Inactive
                </span>
                <?php endif; ?>
            </div>

            <?php if ($d['email'] || $d['phone']): ?>
            <div style="font-size:0.8rem; color:#6B7280; margin-bottom:0.75rem">
                <?php if ($d['email']): ?>
                <div><i class="ti ti-mail" style="font-size:0.75rem"></i>
                    <?= htmlspecialchars($d['email']) ?>
                </div>
                <?php endif; ?>
                <?php if ($d['phone']): ?>
                <div style="margin-top:2px"><i class="ti ti-phone" style="font-size:0.75rem"></i>
                    <?= htmlspecialchars($d['phone']) ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div style="display:flex; gap:8px; padding-top:0.75rem;
                         border-top:1px solid #F3F4F6; font-size:0.78rem">
                <span style="color:#9CA3AF">
                    <i class="ti ti-users"></i> <?= $d['patient_count'] ?> patients
                </span>
                <span style="color:#9CA3AF; margin-left:8px">
                    <i class="ti ti-calendar"></i> <?= $d['appointment_count'] ?> appointments
                </span>
                <a href="<?= publicUrl('doctors/'.$d['id'].'/edit') ?>"
                   style="margin-left:auto; color:#4F46E5; text-decoration:none">
                    Edit
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';