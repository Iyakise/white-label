<?php ob_start();
$statusColors = [
    'available'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'under_offer' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'sold'        => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'rented'      => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'off_market'  => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
];
$typeIcons = [
    'house'      => 'ti-home-2',
    'apartment'  => 'ti-building',
    'land'       => 'ti-map',
    'commercial' => 'ti-building-factory',
    'villa'      => 'ti-home-eco',
    'other'      => 'ti-home-question',
];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Properties</h1>
        <p class="nx-page-sub">All listings — <?= number_format($stats['total'] ?? 0) ?> total</p>
    </div>
    <a href="<?= publicUrl('properties/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New listing
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total',       'val'=>$stats['total']       ?? 0, 'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-home-2'],
        ['label'=>'Available',   'val'=>$stats['available']   ?? 0, 'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-home-check'],
        ['label'=>'Sold',        'val'=>$stats['sold']        ?? 0, 'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-home-dollar'],
        ['label'=>'Under offer', 'val'=>$stats['under_offer'] ?? 0, 'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-home-search'],
    ];
    foreach ($cards as $c): ?>
    <div class="col-6 col-xl-3">
        <div class="nx-stat-card">
            <div class="nx-stat-icon" style="background:<?= $c['bg'] ?>; color:<?= $c['color'] ?>">
                <i class="ti <?= $c['icon'] ?>"></i>
            </div>
            <div>
                <div class="nx-stat-val"><?= $c['val'] ?></div>
                <div class="nx-stat-label"><?= $c['label'] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Property grid -->
<?php if (empty($properties)): ?>
    <div class="nx-card" style="text-align:center; padding:3rem; color:#9CA3AF">
        <i class="ti ti-home-2" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
        No properties listed yet.
        <a href="<?= publicUrl('properties/create') ?>">Add your first listing</a>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($properties as $p):
        $sc = $statusColors[$p['status']] ?? $statusColors['available'];
        $ti = $typeIcons[$p['type']]      ?? $typeIcons['other'];
    ?>
    <div class="col-md-6 col-xl-4">
        <div class="nx-card" style="height:100%">
            <!-- Header -->
            <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.75rem">
                <div style="display:flex; align-items:center; gap:10px">
                    <div style="width:38px; height:38px; border-radius:10px; flex-shrink:0;
                                 background:#EEF2FF; color:#4F46E5; display:flex;
                                 align-items:center; justify-content:center; font-size:1.1rem">
                        <i class="ti <?= $ti ?>"></i>
                    </div>
                    <div>
                        <a href="<?= publicUrl('properties/'.$p['id']) ?>"
                           style="font-weight:600; font-size:0.9rem; color:#111827; text-decoration:none">
                            <?= htmlspecialchars($p['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:1px">
                            <?= ucfirst($p['type']) ?>
                            <?= $p['listing_type'] === 'sale' ? '&nbsp;·&nbsp; For sale' : '&nbsp;·&nbsp; For rent' ?>
                        </div>
                    </div>
                </div>
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:3px 10px; border-radius:99px;
                              font-size:0.72rem; font-weight:500; flex-shrink:0">
                    <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                </span>
            </div>

            <!-- Location -->
            <?php if ($p['city'] || $p['address']): ?>
            <div style="font-size:0.8rem; color:#6B7280; margin-bottom:0.75rem;
                         display:flex; align-items:center; gap:5px">
                <i class="ti ti-map-pin" style="font-size:0.8rem"></i>
                <?= htmlspecialchars(implode(', ', array_filter([$p['address'], $p['city'], $p['country']]))) ?>
            </div>
            <?php endif; ?>

            <!-- Specs -->
            <div style="display:flex; gap:12px; font-size:0.8rem; color:#6B7280; margin-bottom:0.75rem">
                <?php if ($p['bedrooms']): ?>
                <span><i class="ti ti-bed"></i> <?= $p['bedrooms'] ?> bed</span>
                <?php endif; ?>
                <?php if ($p['bathrooms']): ?>
                <span><i class="ti ti-bath"></i> <?= $p['bathrooms'] ?> bath</span>
                <?php endif; ?>
                <?php if ($p['area_sqm']): ?>
                <span><i class="ti ti-ruler-measure"></i> <?= number_format($p['area_sqm']) ?> m²</span>
                <?php endif; ?>
            </div>

            <!-- Price & agent -->
            <div style="display:flex; align-items:center; justify-content:space-between;
                         padding-top:0.75rem; border-top:1px solid #F3F4F6">
                <div style="font-size:1rem; font-weight:700; color:#4F46E5">
                    <?= $p['price'] ? '$'.number_format($p['price']) : 'POA' ?>
                    <?php if ($p['listing_type'] === 'rent'): ?>
                        <span style="font-size:0.72rem; color:#9CA3AF; font-weight:400">/mo</span>
                    <?php endif; ?>
                </div>
                <?php if ($p['agent_name']): ?>
                <div style="font-size:0.75rem; color:#9CA3AF">
                    <i class="ti ti-id-badge"></i> <?= htmlspecialchars($p['agent_name']) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';