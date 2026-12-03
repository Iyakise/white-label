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
    <title>Browse Properties — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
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
        .filter-sidebar {
            background:#fff; border-radius:14px; border:1px solid #E5E7EB;
            padding:1.25rem; position:sticky; top:74px;
        }
        .filter-title { font-weight:600; font-size:0.9rem; color:#111827; margin-bottom:1rem;
            padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6; }
        .filter-label { font-size:0.8rem; font-weight:500; color:#374151; margin-bottom:4px; display:block; }
        .form-control, .form-select {
            border:1px solid #D1D5DB; border-radius:8px; font-size:0.85rem; padding:0.5rem 0.75rem;
        }
        .form-control:focus, .form-select:focus {
            border-color:var(--nx); box-shadow:0 0 0 3px rgba(79,70,229,0.1);
        }
        .btn-filter {
            background:var(--nx); color:#fff; border:none; border-radius:8px;
            padding:0.55rem 1rem; font-size:0.85rem; font-weight:500; width:100%;
        }
        .btn-clear {
            background:#F3F4F6; color:#6B7280; border:none; border-radius:8px;
            padding:0.55rem 1rem; font-size:0.85rem; font-weight:500; width:100%;
            text-decoration:none; display:block; text-align:center; margin-top:6px;
        }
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
            height:190px; background:linear-gradient(135deg,#E0E7FF,#C7D2FE);
            display:flex; align-items:center; justify-content:center;
            font-size:2.5rem; color:#6366F1; position:relative; overflow:hidden;
        }
        .prop-badge {
            position:absolute; top:10px; left:10px; font-size:0.7rem; font-weight:600;
            padding:3px 10px; border-radius:99px;
        }
        .prop-price-badge {
            position:absolute; bottom:10px; right:10px;
            background:rgba(0,0,0,0.72); color:#fff;
            font-size:0.82rem; font-weight:700; padding:4px 12px; border-radius:8px;
        }
        .prop-body { padding:1rem; }
        .prop-title {
            font-weight:600; font-size:0.875rem; color:#111827; margin-bottom:0.25rem;
            white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
        }
        .prop-loc { font-size:0.75rem; color:#9CA3AF; margin-bottom:0.65rem; }
        .prop-specs {
            display:flex; gap:10px; font-size:0.75rem; color:#6B7280;
            padding-top:0.6rem; border-top:1px solid #F3F4F6; flex-wrap:wrap;
        }
        .results-header {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:1.25rem;
        }
        .results-count { font-size:0.875rem; color:#6B7280; }
        .pagination-wrap { display:flex; gap:6px; justify-content:center; margin-top:2rem; }
        .page-btn {
            padding:6px 12px; border-radius:8px; border:1px solid #E5E7EB;
            background:#fff; color:#374151; font-size:0.82rem; text-decoration:none;
        }
        .page-btn.active { background:var(--nx); color:#fff; border-color:var(--nx); }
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
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                style="height:36px; max-width:160px; object-fit:contain"
                alt="<?= htmlspecialchars($companyName) ?>">
        <?php else: ?>
            <i class="ti ti-layers-intersect"></i> <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    <div class="portal-nav-links">
        <a href="<?= publicUrl('portal/properties') ?>">All properties</a>
        <a href="<?= publicUrl('portal/properties?listing_type=sale') ?>">For sale</a>
        <a href="<?= publicUrl('portal/properties?listing_type=rent') ?>">For rent</a>
        <a href="<?= publicUrl('login') ?>" class="btn-portal-login">Agent login</a>
    </div>
</nav>

<div class="container-xl" style="padding:2rem 1rem">
    <div class="row g-4">

        <!-- Filters sidebar -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <div class="filter-title">
                    <i class="ti ti-filter" style="color:var(--nx)"></i> Filter properties
                </div>
                <form method="GET" action="<?= publicUrl('portal/properties') ?>">
                    <div class="mb-3">
                        <label class="filter-label">Search</label>
                        <input type="text" name="search" class="form-control"
                               placeholder="Keywords..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="filter-label">Listing type</label>
                        <select name="listing_type" class="form-select">
                            <option value="">Any</option>
                            <option value="sale"  <?= $listingType==='sale'  ?'selected':'' ?>>For sale</option>
                            <option value="rent"  <?= $listingType==='rent'  ?'selected':'' ?>>For rent</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="filter-label">Property type</label>
                        <select name="type" class="form-select">
                            <option value="">Any type</option>
                            <?php foreach (['house'=>'House','apartment'=>'Apartment','land'=>'Land',
                                           'commercial'=>'Commercial','villa'=>'Villa'] as $v=>$l): ?>
                            <option value="<?= $v ?>" <?= $type===$v?'selected':'' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="filter-label">City</label>
                        <select name="city" class="form-select">
                            <option value="">Any city</option>
                            <?php foreach ($cities as $c): ?>
                            <option value="<?= htmlspecialchars($c) ?>"
                                <?= $city===$c?'selected':'' ?>>
                                <?= htmlspecialchars($c) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="filter-label">Min bedrooms</label>
                        <select name="bedrooms" class="form-select">
                            <option value="">Any</option>
                            <?php foreach ([1,2,3,4,5] as $b): ?>
                            <option value="<?= $b ?>" <?= $bedrooms==$b?'selected':'' ?>>
                                <?= $b ?>+
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="filter-label">Min price ($)</label>
                        <input type="number" name="min_price" class="form-control"
                               placeholder="0" value="<?= htmlspecialchars($minPrice) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="filter-label">Max price ($)</label>
                        <input type="number" name="max_price" class="form-control"
                               placeholder="Any" value="<?= htmlspecialchars($maxPrice) ?>">
                    </div>
                    <button type="submit" class="btn-filter">
                        <i class="ti ti-search"></i> Apply filters
                    </button>
                    <a href="<?= publicUrl('portal/properties') ?>" class="btn-clear">
                        Clear all
                    </a>
                </form>
            </div>
        </div>

        <!-- Results -->
        <div class="col-lg-9">
            <div class="results-header">
                <div class="results-count">
                    <strong><?= number_format($total) ?></strong>
                    propert<?= $total === 1 ? 'y' : 'ies' ?> found
                    <?php if ($search || $type || $city || $listingType): ?>
                        <span style="color:var(--nx)">— filtered</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (empty($properties)): ?>
                <div style="background:#fff; border-radius:14px; border:1px solid #E5E7EB;
                             text-align:center; padding:4rem 2rem; color:#9CA3AF">
                    <i class="ti ti-home-search" style="font-size:3rem; display:block; margin-bottom:1rem"></i>
                    <div style="font-weight:500; font-size:1rem; color:#374151; margin-bottom:0.4rem">
                        No properties found
                    </div>
                    <p style="font-size:0.875rem">Try adjusting your filters or
                        <a href="<?= publicUrl('portal/properties') ?>" style="color:var(--nx)">
                            view all listings
                        </a>
                    </p>
                </div>
            <?php else: ?>
            <div class="row g-3">
                <?php
                $statusColors = [
                    'available'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'under_offer' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'sold'        => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                    'rented'      => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
                ];
                foreach ($properties as $p):
                    $sc = $statusColors[$p['status']] ?? $statusColors['available'];
                    $imgs = $p['images'] ? json_decode($p['images'], true) : [];
                ?>
                <div class="col-sm-6 col-xl-4">
                    <a href="<?= publicUrl('portal/properties/'.$p['id']) ?>" class="prop-card">
                        <div class="prop-img">
                            <?php if (!empty($imgs)): ?>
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
                            <div class="prop-loc">
                                <i class="ti ti-map-pin" style="font-size:0.7rem"></i>
                                <?= htmlspecialchars(implode(', ', array_filter([$p['address'], $p['city']]))) ?: '—' ?>
                            </div>
                            <div class="prop-specs">
                                <?php if ($p['bedrooms']): ?>
                                <span><i class="ti ti-bed"></i> <?= $p['bedrooms'] ?> bed</span>
                                <?php endif; ?>
                                <?php if ($p['bathrooms']): ?>
                                <span><i class="ti ti-bath"></i> <?= $p['bathrooms'] ?> bath</span>
                                <?php endif; ?>
                                <?php if ($p['area_sqm']): ?>
                                <span><i class="ti ti-ruler-measure"></i> <?= number_format($p['area_sqm']) ?>m²</span>
                                <?php endif; ?>
                                <span style="margin-left:auto; color:#9CA3AF">
                                    <?= ucfirst($p['type']) ?>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($lastPage > 1): ?>
            <div class="pagination-wrap">
                <?php if ($page > 1): ?>
                <a href="?page=<?= $page-1 ?>&<?= http_build_query(array_filter(compact('search','type','listingType','city','bedrooms','minPrice','maxPrice'))) ?>"
                   class="page-btn">← Prev</a>
                <?php endif; ?>
                <?php for ($i = max(1,$page-2); $i <= min($lastPage,$page+2); $i++): ?>
                <a href="?page=<?= $i ?>&<?= http_build_query(array_filter(compact('search','type','listingType','city','bedrooms','minPrice','maxPrice'))) ?>"
                   class="page-btn <?= $i===$page?'active':'' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $lastPage): ?>
                <a href="?page=<?= $page+1 ?>&<?= http_build_query(array_filter(compact('search','type','listingType','city','bedrooms','minPrice','maxPrice'))) ?>"
                   class="page-btn">Next →</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<footer class="portal-footer">
    <a href="<?= publicUrl('portal') ?>">
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                style="height:24px; max-width:100px; object-fit:contain; opacity:0.7"
                alt="<?= htmlspecialchars($companyName) ?>">
        <?php else: ?>
            <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    &nbsp;·&nbsp;
    <a href="<?= publicUrl('portal/properties') ?>">Browse properties</a>
    &nbsp;·&nbsp;
    <a href="<?= publicUrl('login') ?>">Agent login</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>