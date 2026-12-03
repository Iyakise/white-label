<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($site['name']) ?></h1>
        <p class="nx-page-sub">
            <?= htmlspecialchars(implode(', ', array_filter([
                $site['city'], $site['country']
            ]))) ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('sites/'.$site['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('sites') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none; display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:580px">
    <div class="nx-card">
        <?php
        $rows = [
            ['label'=>'Address', 'val'=> $site['address'] ?? '—'],
            ['label'=>'City',    'val'=> $site['city']    ?? '—'],
            ['label'=>'Country', 'val'=> $site['country'] ?? '—'],
            ['label'=>'Notes',   'val'=> $site['notes']   ?? '—'],
            ['label'=>'Added',   'val'=> formatDate($site['created_at'])],
        ];
        foreach ($rows as $r): ?>
        <div style="display:flex; justify-content:space-between; padding:0.65rem 0;
                     border-bottom:1px solid #F9FAFB; font-size:0.875rem">
            <span style="color:#6B7280"><?= $r['label'] ?></span>
            <span style="font-weight:500; max-width:65%; text-align:right">
                <?= htmlspecialchars((string)$r['val']) ?>
            </span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';