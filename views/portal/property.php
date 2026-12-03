<?php
$db       = getDB();
$rows     = $db->query("SELECT key_name, value FROM settings")->fetchAll();
$settings = [];
foreach ($rows as $row) {
    $settings[$row['key_name']] = $row['value'];
}
$companyName = $settings['company_name'] ?? 'Nexora';
$companyLogo = $settings['company_logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($property['title']) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link rel="shortcut icon" href="">
    <style>
        :root { --nx:#4F46E5; --nx-dark:#3730A3; }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:#F9FAFB; color:#111827; }
        .portal-nav {
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:0 2rem; height:60px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:100;
        }
        .portal-logo { font-size:1.2rem; font-weight:700; color:var(--nx); text-decoration:none; }
        .portal-nav-links { display:flex; gap:1.5rem; align-items:center; }
        .portal-nav-links a { font-size:0.875rem; color:#6B7280; text-decoration:none; }
        .btn-portal-login {
            background:var(--nx); color:#fff !important; padding:0.4rem 1rem;
            border-radius:7px; font-size:0.85rem;
        }

        /* Image gallery */
        .gallery-main {
            width:100%; height:380px; background:linear-gradient(135deg,#E0E7FF,#C7D2FE);
            border-radius:14px; overflow:hidden; display:flex; align-items:center;
            justify-content:center; font-size:5rem; color:#6366F1; position:relative;
            margin-bottom:8px;
        }
        .gallery-main img { width:100%; height:100%; object-fit:cover; }
        .gallery-thumbs { display:flex; gap:8px; flex-wrap:wrap; }
        .gallery-thumb {
            width:80px; height:60px; border-radius:8px; overflow:hidden;
            border:2px solid transparent; cursor:pointer; transition:border 0.15s;
            background:#E5E7EB; display:flex; align-items:center; justify-content:center;
            color:#9CA3AF;
        }
        .gallery-thumb:hover, .gallery-thumb.active { border-color:var(--nx); }
        .gallery-thumb img { width:100%; height:100%; object-fit:cover; }

        /* Info box */
        .info-card {
            background:#fff; border:1px solid #E5E7EB; border-radius:14px; padding:1.5rem;
        }
        .price-display {
            font-size:1.8rem; font-weight:700; color:var(--nx); margin-bottom:0.25rem;
        }
        .price-label { font-size:0.8rem; color:#9CA3AF; margin-bottom:1.5rem; }
        .spec-grid {
            display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:1.25rem;
        }
        .spec-item {
            background:#F9FAFB; border-radius:10px; padding:0.75rem;
            text-align:center;
        }
        .spec-val { font-size:1.1rem; font-weight:700; color:#111827; }
        .spec-lbl { font-size:0.72rem; color:#9CA3AF; margin-top:2px; }

        /* Enquiry form */
        .enquiry-card {
            background:#fff; border:1px solid #E5E7EB; border-radius:14px;
            padding:1.5rem; margin-top:1rem;
        }
        .enquiry-title { font-weight:600; font-size:1rem; margin-bottom:1rem; color:#111827; }
        .form-control, .form-select {
            border:1px solid #D1D5DB; border-radius:8px; font-size:0.875rem;
        }
        .form-control:focus { border-color:var(--nx); box-shadow:0 0 0 3px rgba(79,70,229,0.1); }
        .btn-enquire {
            background:var(--nx); color:#fff; border:none; border-radius:8px;
            padding:0.65rem 1.4rem; font-size:0.9rem; font-weight:500; width:100%;
            transition:background 0.2s;
        }
        .btn-enquire:hover { background:var(--nx-dark); }

        /* Similar */
        .similar-card {
            background:#fff; border:1px solid #E5E7EB; border-radius:12px;
            overflow:hidden; text-decoration:none; color:inherit; display:block;
            transition:box-shadow 0.2s;
        }
        .similar-card:hover { box-shadow:0 4px 20px rgba(79,70,229,0.1); color:inherit; }
        .similar-img {
            height:140px; background:linear-gradient(135deg,#E0E7FF,#C7D2FE);
            display:flex; align-items:center; justify-content:center;
            font-size:2rem; color:#6366F1; overflow:hidden; position:relative;
        }
        .portal-footer {
            background:#1E1B4B; color:rgba(255,255,255,0.5);
            padding:1.5rem; text-align:center; font-size:0.85rem; margin-top:3rem;
        }
        .portal-footer a { color:#A5B4FC; text-decoration:none; }
    </style>
</head>
<body>

<nav class="portal-nav">
    <a href="<?= publicUrl('portal') ?>" class="portal-logo">
        <i class="ti ti-layers-intersect"></i> <?= APP_NAME ?>
    </a>
    <div class="portal-nav-links">
        <a href="<?= publicUrl('portal/properties') ?>">
            <i class="ti ti-arrow-left"></i> Back to listings
        </a>
        <a href="<?= publicUrl('login') ?>" class="btn-portal-login">Agent login</a>
    </div>
</nav>

<?php
$imgs = $property['images'] ? json_decode($property['images'], true) : [];
$statusColors = [
    'available'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'under_offer' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'sold'        => ['bg'=>'#EEF2F2','color'=>'#B91C1C'],
    'rented'      => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
];
$sc = $statusColors[$property['status']] ?? $statusColors['available'];
?>

<div class="container-xl" style="padding:2rem 1rem">

    <!-- Breadcrumb -->
    <div style="font-size:0.8rem; color:#9CA3AF; margin-bottom:1.25rem">
        <a href="<?= publicUrl('portal') ?>" style="color:#9CA3AF; text-decoration:none">Home</a>
        <i class="ti ti-chevron-right" style="font-size:0.7rem"></i>
        <a href="<?= publicUrl('portal/properties') ?>" style="color:#9CA3AF; text-decoration:none">Properties</a>
        <i class="ti ti-chevron-right" style="font-size:0.7rem"></i>
        <?= htmlspecialchars($property['title']) ?>
    </div>

    <div class="row g-4">
        <!-- Left: images + details -->
        <div class="col-lg-8">

            <!-- Gallery -->
            <div class="gallery-main" id="main-img">
                <?php if (!empty($imgs)): ?>
                    <img src="<?= publicUrl('uploads/properties/'.htmlspecialchars($imgs[0])) ?>"
                         id="main-img-tag" alt="<?= htmlspecialchars($property['title']) ?>">
                <?php else: ?>
                    <i class="ti ti-home-2"></i>
                <?php endif; ?>
            </div>
            <?php if (count($imgs) > 1): ?>
            <div class="gallery-thumbs mb-3">
                <?php foreach ($imgs as $i => $img): ?>
                <div class="gallery-thumb <?= $i===0?'active':'' ?>"
                     onclick="switchImg('<?= publicUrl('uploads/properties/'.htmlspecialchars($img)) ?>', this)">
                    <img src="<?= publicUrl('uploads/properties/'.htmlspecialchars($img)) ?>"
                         alt="Image <?= $i+1 ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Title & status -->
            <div style="display:flex; align-items:flex-start; justify-content:space-between;
                         margin-bottom:0.5rem; flex-wrap:wrap; gap:8px">
                <h1 style="font-size:1.5rem; font-weight:700; color:#111827; margin:0">
                    <?= htmlspecialchars($property['title']) ?>
                </h1>
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:4px 14px; border-radius:99px; font-size:0.8rem; font-weight:600">
                    <?= ucfirst(str_replace('_',' ',$property['status'])) ?>
                </span>
            </div>

            <div style="font-size:0.875rem; color:#6B7280; margin-bottom:1.5rem;
                         display:flex; align-items:center; gap:6px">
                <i class="ti ti-map-pin"></i>
                <?= htmlspecialchars(implode(', ', array_filter([
                    $property['address'], $property['city'], $property['country']
                ]))) ?: 'Location not specified' ?>
            </div>

            <!-- Description -->
            <?php if ($property['description']): ?>
            <div style="background:#fff; border:1px solid #E5E7EB; border-radius:12px;
                         padding:1.25rem; margin-bottom:1.25rem">
                <div style="font-weight:600; font-size:0.95rem; margin-bottom:0.75rem">
                    About this property
                </div>
                <p style="font-size:0.875rem; color:#6B7280; line-height:1.8; margin:0">
                    <?= nl2br(htmlspecialchars($property['description'])) ?>
                </p>
            </div>
            <?php endif; ?>

            <!-- Features -->
            <?php if ($property['features']): ?>
            <div style="background:#fff; border:1px solid #E5E7EB; border-radius:12px;
                         padding:1.25rem; margin-bottom:1.25rem">
                <div style="font-weight:600; font-size:0.95rem; margin-bottom:0.75rem">
                    Key features
                </div>
                <div style="display:flex; flex-wrap:wrap; gap:8px">
                    <?php foreach (explode(',', $property['features']) as $feat): ?>
                    <span style="background:#F3F4F6; color:#374151; padding:5px 14px;
                                  border-radius:99px; font-size:0.82rem; font-weight:500">
                        <i class="ti ti-check" style="color:var(--nx); font-size:0.8rem"></i>
                        <?= htmlspecialchars(trim($feat)) ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Property details table -->
            <div style="background:#fff; border:1px solid #E5E7EB; border-radius:12px;
                         padding:1.25rem; margin-bottom:1.25rem">
                <div style="font-weight:600; font-size:0.95rem; margin-bottom:0.75rem">
                    Property details
                </div>
                <div class="row g-0">
                    <?php
                    $details = [
                        ['label'=>'Type',         'val'=> ucfirst($property['type'])],
                        ['label'=>'Listing',      'val'=> ucfirst($property['listing_type'])],
                        ['label'=>'Bedrooms',     'val'=> $property['bedrooms']   ?? '—'],
                        ['label'=>'Bathrooms',    'val'=> $property['bathrooms']  ?? '—'],
                        ['label'=>'Floor area',   'val'=> $property['area_sqm'] ? number_format($property['area_sqm']).' m²' : '—'],
                        ['label'=>'City',         'val'=> $property['city']       ?? '—'],
                        ['label'=>'Country',      'val'=> $property['country']    ?? '—'],
                        ['label'=>'Listed',       'val'=> timeAgo($property['created_at'])],
                    ];
                    foreach ($details as $d): ?>
                    <div class="col-6">
                        <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                                     border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                            <span style="color:#9CA3AF"><?= $d['label'] ?></span>
                            <span style="font-weight:500"><?= htmlspecialchars((string)$d['val']) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right: price + enquiry -->
        <div class="col-lg-4">

            <!-- Price card -->
            <div class="info-card mb-3">
                <div class="price-display">
                    <?= $property['price'] ? '$'.number_format($property['price']) : 'POA' ?>
                </div>
                <div class="price-label">
                    <?= $property['listing_type'] === 'rent' ? 'Per month' : 'Asking price' ?>
                    &nbsp;·&nbsp; <?= ucfirst($property['listing_type']) ?>
                </div>

                <div class="spec-grid">
                    <?php if ($property['bedrooms']): ?>
                    <div class="spec-item">
                        <div class="spec-val"><?= $property['bedrooms'] ?></div>
                        <div class="spec-lbl">Bedrooms</div>
                    </div>
                    <?php endif; ?>
                    <?php if ($property['bathrooms']): ?>
                    <div class="spec-item">
                        <div class="spec-val"><?= $property['bathrooms'] ?></div>
                        <div class="spec-lbl">Bathrooms</div>
                    </div>
                    <?php endif; ?>
                    <?php if ($property['area_sqm']): ?>
                    <div class="spec-item">
                        <div class="spec-val"><?= number_format($property['area_sqm']) ?></div>
                        <div class="spec-lbl">m²</div>
                    </div>
                    <?php endif; ?>
                    <div class="spec-item">
                        <div class="spec-val" style="font-size:0.9rem">
                            <?= ucfirst($property['type']) ?>
                        </div>
                        <div class="spec-lbl">Type</div>
                    </div>
                </div>

                <!-- Agent info -->
                <?php if ($property['agent_name']): ?>
                <div style="background:#F9FAFB; border-radius:10px; padding:0.85rem;
                             display:flex; align-items:center; gap:10px">
                    <div style="width:38px; height:38px; border-radius:50%; background:var(--nx);
                                 color:#fff; display:flex; align-items:center; justify-content:center;
                                 font-size:0.85rem; font-weight:600; flex-shrink:0">
                        <?= strtoupper(substr($property['agent_name'], 0, 2)) ?>
                    </div>
                    <div>
                        <div style="font-size:0.85rem; font-weight:500; color:#111827">
                            <?= htmlspecialchars($property['agent_name']) ?>
                        </div>
                        <div style="font-size:0.75rem; color:#9CA3AF">Listing agent</div>
                        <?php if ($property['agent_phone']): ?>
                        <div style="font-size:0.75rem; color:var(--nx); margin-top:2px">
                            <i class="ti ti-phone"></i>
                            <?= htmlspecialchars($property['agent_phone']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Enquiry form -->
            <div class="enquiry-card">
                <?php if (hasFlash('success')): ?>
                    <div style="background:#F0FDF4; color:#15803D; padding:0.75rem 1rem;
                                 border-radius:8px; font-size:0.875rem; margin-bottom:1rem;
                                 border:1px solid #BBF7D0">
                        <i class="ti ti-circle-check"></i> <?= flash('success') ?>
                    </div>
                <?php endif; ?>
                <?php if (hasFlash('error')): ?>
                    <div style="background:#FEF2F2; color:#B91C1C; padding:0.75rem 1rem;
                                 border-radius:8px; font-size:0.875rem; margin-bottom:1rem">
                        <?= flash('error') ?>
                    </div>
                <?php endif; ?>

                <div class="enquiry-title">
                    <i class="ti ti-message" style="color:var(--nx)"></i>
                    Send enquiry
                </div>
                <form method="POST" action="<?= publicUrl('portal/enquiry') ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
                    <div class="mb-2">
                        <input type="text" name="name" class="form-control"
                               placeholder="Your full name *" required>
                    </div>
                    <div class="mb-2">
                        <input type="email" name="email" class="form-control"
                               placeholder="Email address *" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="phone" class="form-control"
                               placeholder="Phone number">
                    </div>
                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="3"
                                  placeholder="I'm interested in this property. Please contact me..."><?=
                            "I'm interested in ".htmlspecialchars($property['title']).". Please send me more details."
                        ?></textarea>
                    </div>
                    <button type="submit" class="btn-enquire">
                        <i class="ti ti-send"></i> Send enquiry
                    </button>
                    <div style="font-size:0.72rem; color:#9CA3AF; text-align:center; margin-top:0.5rem">
                        Your details are sent directly to our agent
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Similar properties -->
    <?php if (!empty($similar)): ?>
    <div style="margin-top:3rem">
        <div style="font-size:1.2rem; font-weight:700; color:#111827; margin-bottom:1.25rem">
            Similar properties
        </div>
        <div class="row g-3">
            <?php foreach ($similar as $s):
                $imgs2 = $s['images'] ? json_decode($s['images'], true) : [];
            ?>
            <div class="col-md-4">
                <a href="<?= publicUrl('portal/properties/'.$s['id']) ?>" class="similar-card">
                    <div class="similar-img">
                        <?php if (!empty($imgs2)): ?>
                            <img src="<?= publicUrl('uploads/properties/'.htmlspecialchars($imgs2[0])) ?>"
                                 style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0"
                                 alt="<?= htmlspecialchars($s['title']) ?>">
                        <?php else: ?>
                            <i class="ti ti-home-2"></i>
                        <?php endif; ?>
                    </div>
                    <div style="padding:0.85rem 1rem">
                        <div style="font-weight:600; font-size:0.875rem; color:#111827;
                                     white-space:nowrap; overflow:hidden; text-overflow:ellipsis">
                            <?= htmlspecialchars($s['title']) ?>
                        </div>
                        <div style="font-size:0.875rem; font-weight:700; color:var(--nx); margin-top:4px">
                            <?= $s['price'] ? '$'.number_format($s['price']) : 'POA' ?>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<footer class="portal-footer">
    <a href="<?= publicUrl('portal') ?>" class="portal-logo">
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                style="height:36px; max-width:160px; object-fit:contain"
                alt="<?= htmlspecialchars($companyName) ?>">
        <?php else: ?>
            <i class="ti ti-layers-intersect"></i> <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    &nbsp;·&nbsp;
    <a href="<?= publicUrl('portal/properties') ?>">Browse properties</a>
    &nbsp;·&nbsp;
    <a href="<?= publicUrl('login') ?>">Agent login</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function switchImg(src, thumb) {
    document.getElementById('main-img-tag').src = src;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}
</script>
</body>
</html>

