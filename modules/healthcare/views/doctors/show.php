<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Dr. <?= htmlspecialchars($doctor['name']) ?></h1>
        <p class="nx-page-sub"><?= htmlspecialchars($doctor['specialization'] ?? 'General Practitioner') ?></p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('doctors/'.$doctor['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('doctors') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:540px">
    <div class="nx-card">
        <?php
        $rows = [
            ['label'=>'Specialization', 'val'=> $doctor['specialization'] ?? '—'],
            ['label'=>'Email',          'val'=> $doctor['email']          ?? '—'],
            ['label'=>'Phone',          'val'=> $doctor['phone']          ?? '—'],
            ['label'=>'License no.',    'val'=> $doctor['license_no']     ?? '—'],
            ['label'=>'Status',         'val'=> $doctor['is_active'] ? 'Active' : 'Inactive'],
            ['label'=>'Registered',     'val'=> formatDate($doctor['created_at'])],
        ];
        foreach ($rows as $r): ?>
        <div style="display:flex; justify-content:space-between; padding:0.6rem 0;
                     border-bottom:1px solid #F9FAFB; font-size:0.875rem">
            <span style="color:#6B7280"><?= $r['label'] ?></span>
            <span style="font-weight:500"><?= htmlspecialchars((string)$r['val']) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';