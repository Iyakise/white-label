<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Add document</h1>
        <p class="nx-page-sub">Upload or log a legal document</p>
    </div>
    <a href="<?= publicUrl('documents') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:600px">
    <form method="POST" action="<?= publicUrl('documents/create') ?>"
          enctype="multipart/form-data">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control" required autofocus
                       placeholder="e.g. Retainer Agreement — Jon Doe">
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
                        <option value="<?= $v ?>"><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Document date</label>
                    <input type="date" name="doc_date" class="form-control"
                           value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Related case</label>
                    <select name="case_id" class="form-select">
                        <option value="">— No case —</option>
                        <?php foreach ($cases as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= isset($preCase) && $preCase == $c['id'] ? 'selected' : '' ?>>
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
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-3 mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"
                          placeholder="Brief description of this document..."></textarea>
            </div>
            <div>
                <label class="form-label">Upload file</label>
                <input type="file" name="doc_file" class="form-control"
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.jpg,.jpeg,.png">
                <div class="form-text">
                    PDF, Word, Excel, images — max 10MB
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save document
            </button>
            <a href="<?= publicUrl('documents') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';