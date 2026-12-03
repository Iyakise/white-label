<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Edit invoice</h1>
        <p class="nx-page-sub"><?= htmlspecialchars($invoice['title']) ?></p>
    </div>
    <a href="<?= publicUrl('billing/'.$invoice['id']) ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:600px">
    <form method="POST" action="<?= publicUrl('billing/'.$invoice['id'].'/edit') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control" required
                       value="<?= htmlspecialchars($invoice['title']) ?>">
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Client</label>
                    <select name="client_id" class="form-select">
                        <option value="">— Select client —</option>
                        <?php foreach ($clients as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $c['id'] == $invoice['client_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Case</label>
                    <select name="case_id" class="form-select">
                        <option value="">— No case —</option>
                        <?php foreach ($cases as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= $c['id'] == $invoice['case_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['title']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Billing type</label>
                    <select name="billing_type" class="form-select">
                        <?php foreach (['fixed'=>'Fixed fee','hourly'=>'Hourly',
                                       'retainer'=>'Retainer','court_fee'=>'Court fee',
                                       'other'=>'Other'] as $v=>$l): ?>
                        <option value="<?= $v ?>"
                            <?= $invoice['billing_type']===$v?'selected':'' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (['draft','sent','paid','partial','overdue','cancelled'] as $s): ?>
                        <option value="<?= $s ?>"
                            <?= $invoice['status']===$s?'selected':'' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Amount ($)</label>
                    <input type="number" name="amount" class="form-control"
                           step="0.01" min="0" value="<?= $invoice['amount'] ?? 0 ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Amount paid ($)</label>
                    <input type="number" name="paid_amount" class="form-control"
                           step="0.01" min="0" value="<?= $invoice['paid_amount'] ?? 0 ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hours billed</label>
                    <input type="number" name="hours_billed" class="form-control"
                           step="0.5" min="0" value="<?= $invoice['hours_billed'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hourly rate ($)</label>
                    <input type="number" name="hourly_rate" class="form-control"
                           step="0.01" min="0" value="<?= $invoice['hourly_rate'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Due date</label>
                    <input type="date" name="due_date" class="form-control"
                           value="<?= $invoice['due_date'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Paid date</label>
                    <input type="date" name="paid_date" class="form-control"
                           value="<?= $invoice['paid_date'] ?? '' ?>">
                </div>
            </div>
            <div class="mt-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"><?=
                    htmlspecialchars($invoice['description'] ?? '')
                ?></textarea>
            </div>
        </div>
        <div style="display:flex; gap:10px; align-items:center">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
            <a href="<?= publicUrl('billing/'.$invoice['id']) ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
            <?php if (isAdmin()): ?>
            <form method="POST"
                  action="<?= publicUrl('billing/'.$invoice['id'].'/delete') ?>"
                  style="margin-left:auto"
                  onsubmit="return confirm('Delete this invoice?')">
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