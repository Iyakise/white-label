<?php
$db       = getDB();
$rows     = $db->query("SELECT key_name, value FROM settings")->fetchAll();
$settings = [];
foreach ($rows as $row) {
    $settings[$row['key_name']] = $row['value'];
}
$companyName    = $settings['company_name']    ?? 'Nexora';
$companyTagline = $settings['company_tagline'] ?? 'Find your perfect property';
$companyLogo    = $settings['company_logo']    ?? '';
$companyPhone   = $settings['company_phone']   ?? '';
$companyEmail   = $settings['company_email']   ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root { --nx:#4F46E5; --nx-dark:#3730A3; }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:#F9FAFB; color:#111827; }

        /* NAV */
        .portal-nav {
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:0 2rem; height:60px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:100;
        }
        .portal-logo { font-size:1.2rem; font-weight:700; color:var(--nx); text-decoration:none; }
        .portal-nav-links { display:flex; gap:1.5rem; align-items:center; }
        .portal-nav-links a { font-size:0.875rem; color:#6B7280; text-decoration:none; }
        .portal-nav-links a:hover { color:#111827; }
        .btn-portal-login {
            background:var(--nx); color:#fff; padding:0.4rem 1rem;
            border-radius:7px; font-size:0.85rem; text-decoration:none;
        }

        .btn-portal-login{
            color:#fff !important;
        }

        /* HERO */
        .portal-hero {
            background:linear-gradient(135deg, #1E1B4B 0%, #312E81 60%, #4F46E5 100%);
            padding:4rem 2rem 3rem; text-align:center; color:#fff;
        }
        .portal-hero h1 {
            font-size:clamp(1.8rem,4vw,3rem); font-weight:700;
            letter-spacing:-0.5px; margin-bottom:0.75rem;
        }
        .portal-hero p { font-size:1rem; opacity:0.75; margin-bottom:2rem; }

        /* SEARCH BOX */
        .search-box {
            background:#fff; border-radius:14px; padding:1.25rem 1.5rem;
            max-width:720px; margin:0 auto; box-shadow:0 4px 30px rgba(0,0,0,0.15);
        }
        .search-box .form-control, .search-box .form-select {
            border:1px solid #E5E7EB; font-size:0.875rem; border-radius:8px;
        }
        .search-box .form-control:focus, .search-box .form-select:focus {
            border-color:var(--nx); box-shadow:0 0 0 3px rgba(79,70,229,0.12);
        }
        .btn-search {
            background:var(--nx); color:#fff; border:none; border-radius:8px;
            padding:0.55rem 1.4rem; font-size:0.9rem; font-weight:500; width:100%;
            transition:background 0.2s;
        }
        .btn-search:hover { background:var(--nx-dark); }

        /* STATS BAND */
        .stat-band { background:#fff; border-bottom:1px solid #E5E7EB; padding:1.25rem 2rem; }
        .stat-num { font-size:1.4rem; font-weight:700; color:var(--nx); }
        .stat-lbl { font-size:0.78rem; color:#6B7280; }

        /* SECTION */
        .portal-section { padding:3rem 2rem; }
        .section-title { font-size:1.4rem; font-weight:700; color:#111827; margin-bottom:0.3rem; }
        .section-sub { font-size:0.875rem; color:#6B7280; margin-bottom:1.5rem; }

        /* PROPERTY CARD */
        .prop-card {
            background:#fff; border-radius:14px; border:1px solid #E5E7EB;
            overflow:hidden; height:100%; transition:box-shadow 0.2s, transform 0.2s;
            text-decoration:none; color:inherit; display:block;
        }
        .prop-card:hover {
            box-shadow:0 8px 30px rgba(79,70,229,0.12);
            transform:translateY(-3px); color:inherit;
        }
        .prop-img {
            height:200px; background:linear-gradient(135deg,#E0E7FF,#C7D2FE);
            display:flex; align-items:center; justify-content:center;
            font-size:3rem; color:#6366F1; position:relative;
        }
        .prop-badge {
            position:absolute; top:10px; left:10px;
            font-size:0.72rem; font-weight:600; padding:3px 10px;
            border-radius:99px;
        }
        .prop-price-badge {
            position:absolute; bottom:10px; right:10px;
            background:rgba(0,0,0,0.7); color:#fff;
            font-size:0.85rem; font-weight:700; padding:4px 12px;
            border-radius:8px;
        }
        .prop-body { padding:1rem 1.1rem; }
        .prop-title {
            font-weight:600; font-size:0.95rem; color:#111827;
            margin-bottom:0.3rem; white-space:nowrap;
            overflow:hidden; text-overflow:ellipsis;
        }
        .prop-location {
            font-size:0.78rem; color:#9CA3AF; margin-bottom:0.75rem;
            display:flex; align-items:center; gap:4px;
        }
        .prop-specs {
            display:flex; gap:10px; font-size:0.78rem; color:#6B7280;
            padding-top:0.65rem; border-top:1px solid #F3F4F6;
        }
        .prop-spec { display:flex; align-items:center; gap:4px; }

        /* CITY CARDS */
        .city-card {
            background:#fff; border:1px solid #E5E7EB; border-radius:12px;
            padding:1.25rem; text-align:center; cursor:pointer;
            transition:all 0.2s; text-decoration:none; display:block; color:inherit;
        }
        .city-card:hover {
            border-color:var(--nx); background:#F5F3FF; color:inherit;
            transform:translateY(-2px); box-shadow:0 4px 15px rgba(79,70,229,0.1);
        }
        .city-icon { font-size:1.8rem; color:var(--nx); display:block; margin-bottom:0.4rem; }
        .city-name { font-weight:600; font-size:0.9rem; color:#111827; }
        .city-count { font-size:0.75rem; color:#9CA3AF; margin-top:2px; }

        /* FOOTER */
        .portal-footer {
            background:#1E1B4B; color:rgba(255,255,255,0.5);
            padding:2rem; text-align:center; font-size:0.85rem;
        }
        .portal-footer a { color:#A5B4FC; text-decoration:none; }
    </style>
</head>
<body>

<!-- Nav -->
<nav class="portal-nav">
    <a href="<?= publicUrl('portal') ?>" class="portal-logo">
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                style="height:36px; max-width:160px; object-fit:contain" alt="<?= htmlspecialchars($companyName) ?>">
        <?php else: ?>
            <i class="ti ti-layers-intersect"></i> <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    <div class="portal-nav-links">
        <a href="<?= publicUrl('portal/properties') ?>">Properties</a>
        <a href="<?= publicUrl('portal/properties?listing_type=sale') ?>">For sale</a>
        <a href="<?= publicUrl('portal/properties?listing_type=rent') ?>">For rent</a>
        <a href="<?= publicUrl('login') ?>" class="btn-portal-login">
            Agent login
        </a>
    </div>
</nav>

<!-- Hero -->
<div class="portal-hero">
    <h1><?= htmlspecialchars($companyTagline ?: 'Find your perfect property') ?></h1>
    <p>Browse our verified listings — houses, apartments, land and commercial spaces</p>

    <div class="search-box">
        <form method="GET" action="<?= publicUrl('portal/properties') ?>">
            <div class="row g-2">
                <div class="col-12 col-md-5">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search by location, title or keyword..."
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                </div>
                <div class="col-6 col-md-2">
                    <select name="listing_type" class="form-select">
                        <option value="">Buy or rent</option>
                        <option value="sale">For sale</option>
                        <option value="rent">For rent</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="type" class="form-select">
                        <option value="">Any type</option>
                        <option value="house">House</option>
                        <option value="apartment">Apartment</option>
                        <option value="land">Land</option>
                        <option value="commercial">Commercial</option>
                        <option value="villa">Villa</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn-search">
                        <i class="ti ti-search"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Stats band -->
<div class="stat-band">
    <div class="container-xl">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['total'] ?? 0) ?>+</div>
                <div class="stat-lbl">Total listings</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['for_sale'] ?? 0) ?>+</div>
                <div class="stat-lbl">For sale</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['for_rent'] ?? 0) ?>+</div>
                <div class="stat-lbl">For rent</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['sold'] ?? 0) ?>+</div>
                <div class="stat-lbl">Sold</div>
            </div>
        </div>
    </div>
</div>

<!-- Featured listings -->
<?php if (!empty($featured)): ?>
<section class="portal-section">
    <div class="container-xl">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem">
            <div>
                <div class="section-title">Featured properties</div>
                <div class="section-sub">Hand-picked listings available right now</div>
            </div>
            <a href="<?= publicUrl('portal/properties') ?>"
               style="font-size:0.875rem; color:var(--nx); text-decoration:none; font-weight:500">
                View all <i class="ti ti-arrow-right"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $p):
                $statusColors = [
                    'available'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'under_offer' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'sold'        => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                ];
                $sc = $statusColors[$p['status']] ?? $statusColors['available'];
            ?>
            <div class="col-md-6 col-lg-4">
                <a href="<?= publicUrl('portal/properties/'.$p['id']) ?>" class="prop-card">
                    <div class="prop-img">
                        <?php
                        $imgs = $p['images'] ? json_decode($p['images'], true) : [];
                        if (!empty($imgs)): ?>
                            <img src="<?= publicUrl('uploads/properties/'.htmlspecialchars($imgs[0])) ?>"
                                 style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0"
                                 alt="<?= htmlspecialchars($p['title']) ?>">
                        <?php else: ?>
                            <i class="ti ti-home-2"></i>
                        <?php endif; ?>
                        <span class="prop-badge"
                              style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>">
                            <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                        </span>
                        <span class="prop-price-badge">
                            <?= $p['price'] ? '$'.number_format($p['price']) : 'POA' ?>
                            <?= $p['listing_type'] === 'rent' ? '/mo' : '' ?>
                        </span>
                    </div>
                    <div class="prop-body">
                        <div class="prop-title"><?= htmlspecialchars($p['title']) ?></div>
                        <div class="prop-location">
                            <i class="ti ti-map-pin"></i>
                            <?= htmlspecialchars(implode(', ', array_filter([$p['address'], $p['city']]))) ?: 'Location not specified' ?>
                        </div>
                        <div class="prop-specs">
                            <?php if ($p['bedrooms']): ?>
                            <div class="prop-spec">
                                <i class="ti ti-bed"></i> <?= $p['bedrooms'] ?> bed
                            </div>
                            <?php endif; ?>
                            <?php if ($p['bathrooms']): ?>
                            <div class="prop-spec">
                                <i class="ti ti-bath"></i> <?= $p['bathrooms'] ?> bath
                            </div>
                            <?php endif; ?>
                            <?php if ($p['area_sqm']): ?>
                            <div class="prop-spec">
                                <i class="ti ti-ruler-measure"></i> <?= number_format($p['area_sqm']) ?>m²
                            </div>
                            <?php endif; ?>
                            <div class="prop-spec" style="margin-left:auto; color:#9CA3AF">
                                <?= ucfirst($p['type']) ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Browse by city -->
<?php if (!empty($cities)): ?>
<section class="portal-section" style="background:#fff; padding-top:2rem; padding-bottom:3rem">
    <div class="container-xl">
        <div class="section-title">Browse by city</div>
        <div class="section-sub">Find properties in your preferred location</div>
        <div class="row g-3">
            <?php foreach ($cities as $city): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <a href="<?= publicUrl('portal/properties?city='.urlencode($city['city'])) ?>"
                   class="city-card">
                    <i class="ti ti-building city-icon"></i>
                    <div class="city-name"><?= htmlspecialchars($city['city']) ?></div>
                    <div class="city-count"><?= $city['count'] ?> listing<?= $city['count']>1?'s':'' ?></div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why us -->
<section class="portal-section">
    <div class="container-xl">
        <div class="text-center mb-4">
            <div class="section-title">Why find your property with us</div>
        </div>
        <div class="row g-4">
            <?php
            $why = [
                ['icon'=>'ti-shield-check','color'=>'#4F46E5','bg'=>'#EEF2FF',
                 'title'=>'Verified listings','desc'=>'Every property is verified by our agents before being listed.'],
                ['icon'=>'ti-user-check','color'=>'#16A34A','bg'=>'#F0FDF4',
                 'title'=>'Expert agents','desc'=>'Our licensed agents guide you through every step of the process.'],
                ['icon'=>'ti-clock','color'=>'#D97706','bg'=>'#FFFBEB',
                 'title'=>'Fast response','desc'=>'Enquire online and get a response from an agent within 24 hours.'],
                ['icon'=>'ti-currency-dollar','color'=>'#7E22CE','bg'=>'#FDF4FF',
                 'title'=>'Best prices','desc'=>'We negotiate the best deals for both buyers and sellers.'],
            ];
            foreach ($why as $w): ?>
            <div class="col-md-6 col-lg-3">
                <div style="text-align:center; padding:1rem">
                    <div style="width:56px; height:56px; border-radius:14px; margin:0 auto 1rem;
                                 background:<?= $w['bg'] ?>; color:<?= $w['color'] ?>;
                                 display:flex; align-items:center; justify-content:center; font-size:1.4rem">
                        <i class="ti <?= $w['icon'] ?>"></i>
                    </div>
                    <div style="font-weight:600; font-size:0.95rem; margin-bottom:0.4rem">
                        <?= $w['title'] ?>
                    </div>
                    <div style="font-size:0.85rem; color:#6B7280; line-height:1.6">
                        <?= $w['desc'] ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer class="portal-footer">
    <div>
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                style="height:28px; max-width:120px; object-fit:contain; opacity:0.7" alt="">
        <?php else: ?>
            <strong style="color:rgba(255,255,255,0.7)">
                <?= htmlspecialchars($companyName) ?>
            </strong>
        <?php endif; ?>
        — Real Estate Portal
    </div>
    <div style="margin-top:0.4rem">
        <?php if ($companyEmail): ?>
            <a href="mailto:<?= htmlspecialchars($companyEmail) ?>">
                <?= htmlspecialchars($companyEmail) ?>
            </a> &nbsp;·&nbsp;
        <?php endif; ?>
        <?php if ($companyPhone): ?>
            <?= htmlspecialchars($companyPhone) ?> &nbsp;·&nbsp;
        <?php endif; ?>
        <a href="<?= publicUrl('login') ?>">Agent login</a>
    </div>
    <div style="margin-top:0.4rem">
        <a href="<?= publicUrl('portal/properties') ?>">Browse properties</a>
        &nbsp;·&nbsp;
        <a href="<?= publicUrl('login') ?>">Agent login</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>