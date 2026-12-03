<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New invoice</h1>
        <p class="nx-page-sub">Create a billing invoice for a client</p>
    </div>
    <a href="<?= publicUrl('billing') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:600px">
    <form method="POST" action="<?= publicUrl('billing/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="mb-3">
                <label class="form-label">Invoice title <span style="color:#DC2626">*</span></label>
                <input type="text" name="title" class="form-control" required autofocus
                       placeholder="e.g. Legal representation fee — Q1 2026">
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Client</label>
                    <select name="client_id" class="form-select">
                        <option value="">— Select client —</option>
                        <?php foreach ($clients as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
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
                    <label class="form-label">Billing type</label>
                    <select name="billing_type" class="form-select" id="billing-type"
                            onchange="toggleHourly(this.value)">
                        <option value="fixed">Fixed fee</option>
                        <option value="hourly">Hourly rate</option>
                        <option value="retainer">Retainer</option>
                        <option value="court_fee">Court fee</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft" selected>Draft</option>
                        <option value="sent">Sent</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>

                <!-- Fixed amount -->
                <div class="col-md-6" id="amount-field">
                    <label class="form-label">Amount ($)</label>
                    <input type="number" name="amount" class="form-control"
                           step="0.01" min="0" placeholder="0.00">
                </div>

                <!-- Hourly fields (hidden by default) -->
                <div class="col-md-3" id="hours-field" style="display:none">
                    <label class="form-label">Hours billed</label>
                    <input type="number" name="hours_billed" class="form-control"
                           step="0.5" min="0" placeholder="0.0"
                           onchange="calcTotal()">
                </div>
                <div class="col-md-3" id="rate-field" style="display:none">
                    <label class="form-label">Hourly rate ($)</label>
                    <input type="number" name="hourly_rate" class="form-control"
                           step="0.01" min="0" placeholder="0.00"
                           onchange="calcTotal()">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Due date</label>
                    <input type="date" name="due_date" class="form-control">
                </div>
            </div>
            <div class="mt-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"
                          placeholder="Details of services rendered..."></textarea>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Create invoice
            </button>
            <a href="<?= publicUrl('billing') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<script>
function toggleHourly(type) {
    const isHourly  = type === 'hourly';
    document.getElementById('amount-field').style.display  = isHourly ? 'none' : '';
    document.getElementById('hours-field').style.display   = isHourly ? '' : 'none';
    document.getElementById('rate-field').style.display    = isHourly ? '' : 'none';
}
function calcTotal() {
    const h = parseFloat(document.querySelector('[name="hours_billed"]').value) || 0;
    const r = parseFloat(document.querySelector('[name="hourly_rate"]').value)  || 0;
    const a = document.querySelector('[name="amount"]');
    if (a) a.value = (h * r).toFixed(2);
}
</script>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';