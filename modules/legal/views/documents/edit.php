<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit document</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($document['title']) ?></p>
    </div>
    <a href="<?= publicUrl('documents/'.$document['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:600px">
    <form method="POST" action="<?= publicUrl('documents/'.$document['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control" required
                       value="<?= htmlspecialchars($document['title']) ?>">
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Document type</label>
                    <select name="doc_type" class="form-select">
                        <?php foreach ([
                            'contract'=>'Contract','affidavit'=>'Affidavit',
                            'court_filing'=>'Court filing','evidence'=>'Evidence',
                            'correspondence'=>'Correspondence','invoice'=>'Invoice',
                            'receipt'=>'Receipt','other'=>'Other'
                        ] as $v=>$l): ?>
                        <option value="<?= $v ?>"
                            <?= $document['doc_type']===$v?'selected':'' ?>>
                            <?= $l ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Document date</label>
                    <input type="date" name="doc_date" class="form-control"
                           value="<?= $document['doc_date'] ?? '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Related case</label>
                    <select name="case_id" class="form-select">
                        <option value="">— No case —</option>
                        <?php foreach ($cases as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $c['id'] == $document['case_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['title']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client</label>
                    <select name="client_id" class="form-select">
                        <option value="">— No client —</option>
                        <?php foreach ($clients as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $c['id'] == $document['client_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"><?=
                    htmlspecialchars($document['description'] ?? '')
                ?></textarea>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
            <a href="<?= publicUrl('documents/'.$document['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <?php if (isAdmin()): ?>
            <form method="POST"
                  action="<?= publicUrl('documents/'.$document['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this document and its file?')">
                <?= csrfField() ?>
                <button type="submit" class="btn" style="
                    background:#FEF2F2; color:#DC2626; border-radius:8px;
                    padding:0.55rem 1rem; font-size:0.875rem; border:none">
                    <i class="ti ti-trash"></i> Delete
                </button>
            </form>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';