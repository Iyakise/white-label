<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($agent['name']) ?></h1>
        <p class="nx-page-sub">Real estate agent</p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('agents/'.$agent['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('agents') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:500px">
    <div class="nx-card">
        <?php
        $rows = [
            ['label'=>'Email',      'val'=> $agent['email']      ?? '—'],
            ['label'=>'Phone',      'val'=> $agent['phone']      ?? '—'],
            ['label'=>'License',    'val'=> $agent['license_no'] ?? '—'],
            ['label'=>'Status',     'val'=> $agent['is_active'] ? 'Active' : 'Inactive'],
            ['label'=>'Joined',     'val'=> formatDate($agent['created_at'])],
        ];
        foreach ($rows as $r): ?>
        <div style="display:flex; justify-content:space-between; padding:0.6rem 0;
                     border-bottom:1px solid #F9FAFB; font-size:0.875rem">
            <span style="color:#6B7280"><?= $r['label'] ?></span>
            <span style="font-weight:500"><?= htmlspecialchars((string)$r['val']) ?></span>
        </div>
        <?php endforeach; ?>

        <?php if ($agent['bio']): ?>
        <div style="margin-top:1rem">
            <div style="font-size:0.78rem; font-weight:600; color:#6B7280;
                         text-transform:uppercase; letter-spacing:0.04em; margin-bottom:6px">Bio</div>
            <p style="font-size:0.875rem; color:#374151; margin:0; line-height:1.6">
                <?= nl2br(htmlspecialchars($agent['bio'])) ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';