<?php ob_start();
$docTypeIcons = [
    'contract'      => ['icon'=>'ti-file-text',     'color'=>'#4F46E5'],
    'affidavit'     => ['icon'=>'ti-file-certificate','color'=>'#7E22CE'],
    'court_filing'  => ['icon'=>'ti-gavel',          'color'=>'#DC2626'],
    'evidence'      => ['icon'=>'ti-file-search',    'color'=>'#D97706'],
    'correspondence'=> ['icon'=>'ti-mail',            'color'=>'#0369A1'],
    'invoice'       => ['icon'=>'ti-receipt',         'color'=>'#16A34A'],
    'other'         => ['icon'=>'ti-file',            'color'=>'#6B7280'],
];
$di = $docTypeIcons[$document['doc_type']] ?? $docTypeIcons['other'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($document['title']) ?></h1>
        <p class="nx-page-sub">
            <?= ucfirst(str_replace('_',' ',$document['doc_type'])) ?>
            <?= $document['doc_date'] ? '&nbsp;·&nbsp; '.formatDate($document['doc_date']) : '' ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('documents/'.$document['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('documents') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div style="max-width:600px">
    <div class="nx-card mb-3">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:1rem;
                     padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
            <div style="width:44px; height:44px; border-radius:10px; flex-shrink:0;
                         background:#F3F4F6; color:<?= $di['color'] ?>;
                         display:flex; align-items:center; justify-content:center; font-size:1.3rem">
                <i class="ti <?= $di['icon'] ?>"></i>
            </div>
            <div>
                <div style="font-weight:600; font-size:0.95rem; color:#111827">
                    <?= ucfirst(str_replace('_',' ',$document['doc_type'])) ?>
                </div>
                <div style="font-size:0.8rem; color:#9CA3AF">
                    <?= $document['doc_date'] ? formatDate($document['doc_date']) : 'No date' ?>
                </div>
            </div>
            <?php if ($document['filename']): ?>
            <a href="<?= publicUrl('uploads/legal/'.htmlspecialchars($document['filename'])) ?>"
               target="_blank" class="btn" style="margin-left:auto; background:#4F46E5; color:#fff;
               border:none; border-radius:8px; padding:0.45rem 1rem; font-size:0.85rem; text-decoration:none">
                <i class="ti ti-download"></i> Download
            </a>
            <?php endif; ?>
        </div>

        <?php if ($document['description']): ?>
        <p style="font-size:0.875rem; color:#6B7280; line-height:1.7; margin-bottom:1rem">
            <?= nl2br(htmlspecialchars($document['description'])) ?>
        </p>
        <?php endif; ?>

        <?php
        $rows = [
            ['label'=>'Type',     'val'=> ucfirst(str_replace('_',' ',$document['doc_type']))],
            ['label'=>'Date',     'val'=> $document['doc_date'] ? formatDate($document['doc_date']) : '—'],
            ['label'=>'File',     'val'=> $document['original_name'] ?? 'No file attached'],
            ['label'=>'Added',    'val'=> timeAgo($document['created_at'])],
        ];
        foreach ($rows as $r): ?>
        <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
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