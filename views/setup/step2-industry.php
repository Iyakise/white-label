<?php
$title = 'Choose Industry';
ob_start();
?>
<div class="step-indicator">
    <div class="step-dot done"></div>
    <div class="step-dot active"></div>
    <div class="step-dot"></div>
    <div class="step-dot"></div>
</div>
<div class="setup-title">Choose your industry</div>
<div class="setup-sub">Step 2 of 4 — This loads the right tools, workflows and dashboard for your business</div>

<form method="POST" action="<?= publicUrl('install/industry') ?>">
    <?= csrfField() ?>
    <div class="row g-3 mb-4">
        <?php
        $industries = [
            'construction' => ['icon' => 'ti-building-factory-2', 'label' => 'Construction',   'desc' => 'Projects, tasks, sites & reporting'],
            'healthcare'   => ['icon' => 'ti-heart-rate-monitor',  'label' => 'Healthcare',     'desc' => 'Patients, records & documentation'],
            'realestate'   => ['icon' => 'ti-home-2',              'label' => 'Real estate',    'desc' => 'Listings, clients & transactions'],
            'legal'        => ['icon' => 'ti-scale',               'label' => 'Legal',          'desc' => 'Cases, documents & billing'],
        ];
        foreach ($industries as $key => $ind): ?>
        <div class="col-6">
            <label class="industry-card" style="
                display:block; border:2px solid #E5E7EB; border-radius:12px;
                padding:1.2rem 1rem; cursor:pointer; transition:all 0.2s; text-align:center;">
                <input type="radio" name="industry" value="<?= $key ?>"
                       style="display:none" onchange="selectIndustry(this)">
                <i class="ti <?= $ind['icon'] ?>"
                   style="font-size:2rem; color:#4F46E5; display:block; margin-bottom:0.5rem"></i>
                <div style="font-weight:600; font-size:0.9rem; color:#111827">
                    <?= $ind['label'] ?>
                </div>
                <div style="font-size:0.78rem; color:#6B7280; margin-top:3px">
                    <?= $ind['desc'] ?>
                </div>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
    <button type="submit" class="btn btn-nexora" id="ind-btn" disabled>
        Continue <i class="ti ti-arrow-right"></i>
    </button>
</form>

<script>
function selectIndustry(radio) {
    document.querySelectorAll('.industry-card').forEach(c => {
        c.style.borderColor = '#E5E7EB';
        c.style.background  = '#fff';
    });
    const card = radio.closest('.industry-card');
    card.style.borderColor = '#4F46E5';
    card.style.background  = '#F5F3FF';
    document.getElementById('ind-btn').disabled = false;
}
</script>
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/setup.php';