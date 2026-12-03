<?php ob_start();
$statusColors = [
    'available'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'under_offer' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'sold'        => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'rented'      => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
    'off_market'  => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
];
$sc = $statusColors[$property['status']] ?? $statusColors['available'];
?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title"><?= htmlspecialchars($property['title']) ?></h1>
        <p class="nx-page-sub">
            <?= ucfirst($property['type']) ?>
            <?= $property['city'] ? '&nbsp;·&nbsp; '.htmlspecialchars($property['city']) : '' ?>
        </p>
    </div>
    <div style="display:flex; gap:8px">
        <a href="<?= publicUrl('properties/'.$property['id'].'/edit') ?>"
           class="btn btn-sm" style="border:1px solid #E5E7EB; border-radius:8px;
                                      color:#374151; text-decoration:none; padding:0.45rem 1rem">
            <i class="ti ti-edit"></i> Edit
        </a>
        <a href="<?= publicUrl('properties') ?>"
           style="font-size:0.875rem; color:#6B7280; text-decoration:none;
                   display:flex; align-items:center">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">

        <!-- Key stats -->
        <div class="row g-3 mb-3">
            <div class="col-sm-3">
                <div class="nx-card" style="text-align:center">
                    <div style="font-size:1.5rem; font-weight:700; color:#4F46E5">
                        <?= $property['price'] ? '$'.number_format($property['price']) : 'POA' ?>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF">
                        <?= $property['listing_type'] === 'rent' ? 'Per month' : 'Asking price' ?>
                    </div>
                </div>
            </div>
            <?php if ($property['bedrooms']): ?>
            <div class="col-sm-3">
                <div class="nx-card" style="text-align:center">
                    <div style="font-size:1.5rem; font-weight:700; color:#111827">
                        <?= $property['bedrooms'] ?>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF">Bedrooms</div>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($property['bathrooms']): ?>
            <div class="col-sm-3">
                <div class="nx-card" style="text-align:center">
                    <div style="font-size:1.5rem; font-weight:700; color:#111827">
                        <?= $property['bathrooms'] ?>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF">Bathrooms</div>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($property['area_sqm']): ?>
            <div class="col-sm-3">
                <div class="nx-card" style="text-align:center">
                    <div style="font-size:1.5rem; font-weight:700; color:#111827">
                        <?= number_format($property['area_sqm']) ?>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF">m²</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Description -->
        <?php if ($property['description']): ?>
        <div class="nx-card mb-3">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem">Description</div>
            <p style="font-size:0.875rem; color:#6B7280; line-height:1.7; margin:0">
                <?= nl2br(htmlspecialchars($property['description'])) ?>
            </p>
        </div>
        <?php endif; ?>

        <!-- Features -->
        <?php if ($property['features']): ?>
        <div class="nx-card mb-3">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:0.75rem">Features</div>
            <div style="display:flex; flex-wrap:wrap; gap:8px">
                <?php foreach (explode(',', $property['features']) as $feat): ?>
                <span style="background:#F3F4F6; color:#374151; padding:4px 12px;
                              border-radius:99px; font-size:0.8rem">
                    <?= htmlspecialchars(trim($feat)) ?>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Viewings -->
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">
                    Viewings
                    <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:4px">
                        (<?= count($viewings) ?>)
                    </span>
                </div>
                <a href="<?= publicUrl('viewings/create?property_id='.$property['id']) ?>"
                   style="font-size:0.825rem; color:#4F46E5; text-decoration:none">
                    <i class="ti ti-plus"></i> Schedule viewing
                </a>
            </div>
            <?php if (empty($viewings)): ?>
                <div style="color:#9CA3AF; font-size:0.875rem; text-align:center; padding:1.5rem">
                    No viewings scheduled yet.
                </div>
            <?php else: ?>
                <?php
                $vc = [
                    'scheduled'  => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                    'completed'  => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'cancelled'  => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                    'no_show'    => ['bg'=>'#FFF7ED','color'=>'#C2410C'],
                ];
                foreach ($viewings as $v):
                    $vs = $vc[$v['status']] ?? $vc['scheduled'];
                ?>
                <div style="display:flex; align-items:center; gap:12px; padding:0.65rem 0;
                             border-bottom:1px solid #F9FAFB">
                    <div style="flex:1">
                        <div style="font-size:0.875rem; font-weight:500; color:#111827">
                            <?= htmlspecialchars($v['lead_name'] ?? 'Unknown lead') ?>
                        </div>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                            <?= $v['viewing_date'] ? formatDate($v['viewing_date']) : '—' ?>
                            <?= $v['viewing_time'] ? ' at '.date('H:i', strtotime($v['viewing_time'])) : '' ?>
                            <?= $v['agent_name'] ? '&nbsp;·&nbsp; '.htmlspecialchars($v['agent_name']) : '' ?>
                        </div>
                    </div>
                    <span style="background:<?= $vs['bg'] ?>; color:<?= $vs['color'] ?>;
                                  padding:2px 8px; border-radius:99px; font-size:0.72rem; font-weight:500">
                        <?= ucfirst($v['status']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Property info
            </div>
            <?php
            $rows = [
                ['label'=>'Status',    'val'=> ucfirst(str_replace('_',' ',$property['status']))],
                ['label'=>'Type',      'val'=> ucfirst($property['type'])],
                ['label'=>'Listing',   'val'=> ucfirst($property['listing_type'])],
                ['label'=>'Agent',     'val'=> $property['agent_name'] ?? '—'],
                ['label'=>'Address',   'val'=> $property['address']    ?? '—'],
                ['label'=>'City',      'val'=> $property['city']       ?? '—'],
                ['label'=>'Country',   'val'=> $property['country']    ?? '—'],
                ['label'=>'Listed',    'val'=> timeAgo($property['created_at'])],
            ];
            foreach ($rows as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                         border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500; max-width:60%; text-align:right">
                    <?= htmlspecialchars((string)$r['val']) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';