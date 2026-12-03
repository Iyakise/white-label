<?php ob_start();
$docTypeIcons = [
    'contract'      => ['icon'=>'ti-file-text',     'color'=>'#4F46E5','bg'=>'#EEF2FF'],
    'affidavit'     => ['icon'=>'ti-file-certificate','color'=>'#7E22CE','bg'=>'#FDF4FF'],
    'court_filing'  => ['icon'=>'ti-gavel',          'color'=>'#DC2626','bg'=>'#FEF2F2'],
    'evidence'      => ['icon'=>'ti-file-search',    'color'=>'#D97706','bg'=>'#FFFBEB'],
    'correspondence'=> ['icon'=>'ti-mail',            'color'=>'#0369A1','bg'=>'#F0F9FF'],
    'invoice'       => ['icon'=>'ti-receipt',         'color'=>'#16A34A','bg'=>'#F0FDF4'],
    'receipt'       => ['icon'=>'ti-receipt-2',       'color'=>'#16A34A','bg'=>'#F0FDF4'],
    'other'         => ['icon'=>'ti-file',            'color'=>'#6B7280','bg'=>'#F9FAFB'],
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Documents</h1>
        <p class="nx-page-sub">All legal documents and case files</p>
    </div>
    <a href="<?= publicUrl('documents/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> Add document
    </a>
</div>

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($documents)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-file-text" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No documents yet. <a href="<?= publicUrl('documents/create') ?>">Add your first document</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Document</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Case</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Client</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Date</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">File</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($documents as $d):
            $di = $docTypeIcons[$d['doc_type']] ?? $docTypeIcons['other'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <div style="display:flex; align-items:center; gap:10px">
                    <div style="width:32px; height:32px; border-radius:8px; flex-shrink:0;
                                 background:<?= $di['bg'] ?>; color:<?= $di['color'] ?>;
                                 display:flex; align-items:center; justify-content:center; font-size:0.9rem">
                        <i class="ti <?= $di['icon'] ?>"></i>
                    </div>
                    <div>
                        <a href="<?= publicUrl('documents/'.$d['id']) ?>"
                           style="font-weight:500; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($d['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF">
                            <?= ucfirst(str_replace('_',' ',$d['doc_type'])) ?>
                        </div>
                    </div>
                </div>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= htmlspecialchars($d['case_title'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= htmlspecialchars($d['client_name'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#9CA3AF; font-size:0.8rem">
                <?= $d['doc_date'] ? formatDate($d['doc_date']) : '—' ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <?php if ($d['filename']): ?>
                <a href="<?= publicUrl('uploads/legal/'.htmlspecialchars($d['filename'])) ?>"
                   target="_blank"
                   style="font-size:0.8rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-download"></i> Download
                </a>
                <?php else: ?>
                <span style="font-size:0.8rem; color:#9CA3AF">No file</span>
                <?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('documents/'.$d['id'].'/edit') ?>"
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