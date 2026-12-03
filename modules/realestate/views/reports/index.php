<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Reports</h1>
        <p class="nx-page-sub">Real estate platform overview</p>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total listings',  'val'=>$propertyStats['total']     ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-home-2'],
        ['label'=>'Available',       'val'=>$propertyStats['available'] ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-home-check'],
        ['label'=>'Total leads',     'val'=>$leadStats['total']         ?? 0,'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-users'],
        ['label'=>'Closed deals',    'val'=>$leadStats['closed']        ?? 0,'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-trophy'],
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

<div class="row g-3 mb-4">
    <!-- Portfolio value -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Portfolio overview
            </div>
            <?php
            $portRows = [
                ['label'=>'Total portfolio value', 'val'=>'$'.number_format($propertyStats['total_value'] ?? 0), 'color'=>'#4F46E5'],
                ['label'=>'Average price',         'val'=>'$'.number_format($propertyStats['avg_price'] ?? 0),   'color'=>'#374151'],
                ['label'=>'For sale',              'val'=>$propertyStats['for_sale']     ?? 0,                   'color'=>'#16A34A'],
                ['label'=>'For rent',              'val'=>$propertyStats['for_rent']     ?? 0,                   'color'=>'#0369A1'],
                ['label'=>'Sold',                  'val'=>$propertyStats['sold']         ?? 0,                   'color'=>'#7E22CE'],
                ['label'=>'Under offer',           'val'=>$propertyStats['under_offer']  ?? 0,                   'color'=>'#B45309'],
            ];
            foreach ($portRows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:600; color:<?= $r['color'] ?>"><?= $r['val'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Lead pipeline -->
    <div class="col-md-6">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Lead pipeline
            </div>
            <?php
            $pipeRows = [
                ['label'=>'New leads',    'val'=>$leadStats['new_leads']  ?? 0,'color'=>'#3730A3'],
                ['label'=>'Qualified',    'val'=>$leadStats['qualified']  ?? 0,'color'=>'#16A34A'],
                ['label'=>'Negotiating', 'val'=>$leadStats['negotiating'] ?? 0,'color'=>'#B45309'],
                ['label'=>'Closed',      'val'=>$leadStats['closed']      ?? 0,'color'=>'#7E22CE'],
                ['label'=>'Lost',        'val'=>$leadStats['lost']        ?? 0,'color'=>'#B91C1C'],
                ['label'=>'Buyers',      'val'=>$leadStats['buyers']      ?? 0,'color'=>'#0369A1'],
                ['label'=>'Renters',     'val'=>$leadStats['renters']     ?? 0,'color'=>'#D97706'],
            ];
            foreach ($pipeRows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:600; color:<?= $r['color'] ?>"><?= $r['val'] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Top agents -->
<?php if (!empty($topAgents)): ?>
<div class="nx-card mb-4">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">Top agents</div>
    <table class="table mb-0" style="font-size:0.875rem">
        <thead style="font-size:0.78rem; color:#6B7280; text-transform:uppercase; letter-spacing:0.04em">
            <tr>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Agent</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Properties</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Leads</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($topAgents as $a): ?>
        <tr>
            <td style="border-color:#F3F4F6; padding:0.65rem 0; font-weight:500; color:#111827">
                <?= htmlspecialchars($a['name']) ?>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= $a['property_count'] ?>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= $a['lead_count'] ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<!-- Recent listings -->
<div class="nx-card">
    <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">Recent listings</div>
    <?php if (empty($recentProperties)): ?>
        <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
            No properties listed yet.
        </div>
    <?php else: ?>
    <table class="table mb-0" style="font-size:0.875rem">
        <thead style="font-size:0.78rem; color:#6B7280; text-transform:uppercase; letter-spacing:0.04em">
            <tr>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Property</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Type</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Price</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Status</th>
                <th style="border:none; padding:0.5rem 0; font-weight:600">Agent</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sc = [
            'available'   => '#16A34A',
            'under_offer' => '#B45309',
            'sold'        => '#7E22CE',
            'rented'      => '#0369A1',
            'off_market'  => '#6B7280',
        ];
        foreach ($recentProperties as $p): ?>
        <tr>
            <td style="border-color:#F3F4F6; padding:0.65rem 0">
                <a href="<?= publicUrl('properties/'.$p['id']) ?>"
                   style="color:#111827; font-weight:500; text-decoration:none">
                    <?= htmlspecialchars($p['title']) ?>
                </a>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0">
                <?= ucfirst($p['type']) ?>
            </td>
            <td style="border-color:#F3F4F6; font-weight:500; color:#4F46E5; padding:0.65rem 0">
                <?= $p['price'] ? '$'.number_format($p['price']) : 'POA' ?>
            </td>
            <td style="border-color:#F3F4F6; padding:0.65rem 0">
                <span style="color:<?= $sc[$p['status']] ?? '#6B7280' ?>; font-size:0.82rem; font-weight:500">
                    <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                </span>
            </td>
            <td style="border-color:#F3F4F6; color:#6B7280; padding:0.65rem 0; font-size:0.82rem">
                <?= htmlspecialchars($p['agent_name'] ?? '—') ?>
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