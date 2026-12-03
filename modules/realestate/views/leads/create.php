<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">New lead</h1>
        <p class="nx-page-sub">Add a buyer or renter enquiry</p>
    </div>
    <a href="<?= publicUrl('leads') ?>"
       style="font-size:0.875rem; color:#6B7280; text-decoration:none">
        <i class="ti ti-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:580px">
    <form method="POST" action="<?= publicUrl('leads/create') ?>">
        <?= csrfField() ?>
        <div class="nx-card mb-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full name <span style="color:#DC2626">*</span></label>
                    <input type="text" name="name" class="form-control" required autofocus>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Interest</label>
                    <select name="interest" class="form-select">
                        <option value="buying">Buying</option>
                        <option value="renting">Renting</option>
                        <option value="selling">Selling</option>
                        <option value="investing">Investing</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Source</label>
                    <select name="source" class="form-select">
                        <option value="website">Website</option>
                        <option value="referral">Referral</option>
                        <option value="walk_in">Walk in</option>
                        <option value="social_media">Social media</option>
                        <option value="advertisement">Advertisement</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Min budget</label>
                    <div style="position:relative">
                        <span style="position:absolute; left:10px; top:50%;
                                     transform:translateY(-50%); color:#9CA3AF">$</span>
                        <input type="number" name="budget_min" class="form-control"
                               style="padding-left:1.75rem" min="0">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max budget</label>
                    <div style="position:relative">
                        <span style="position:absolute; left:10px; top:50%;
                                     transform:translateY(-50%); color:#9CA3AF">$</span>
                        <input type="number" name="budget_max" class="form-control"
                               style="padding-left:1.75rem" min="0">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Preferred area</label>
                    <input type="text" name="preferred_area" class="form-control"
                           placeholder="e.g. Lekki, Victoria Island, Ikoyi">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="new" selected>New</option>
                        <option value="contacted">Contacted</option>
                        <option value="qualified">Qualified</option>
                        <option value="negotiating">Negotiating</option>
                        <option value="closed">Closed</option>
                        <option value="lost">Lost</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assigned agent</label>
                    <select name="agent_id" class="form-select">
                        <option value="">— No agent —</option>
                        <?php foreach ($agents as $a): ?>
                        <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Requirements, preferences, any special notes..."></textarea>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:10px">
            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Add lead
            </button>
            <a href="<?= publicUrl('leads') ?>" class="btn" style="
                background:#F3F4F6; color:#374151; border-radius:8px;
                padding:0.55rem 1.2rem; font-size:0.9rem; border:none;
                text-decoration:none">Cancel</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';