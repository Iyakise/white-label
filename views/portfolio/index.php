<?php
$companyName    = $settings['company_name']    ?? 'Nexora';
$companyTagline = $settings['company_tagline'] ?? 'Building excellence';
$companyLogo    = $settings['company_logo']    ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Portfolio — <?= htmlspecialchars($companyName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root { --nx:#4F46E5; --nx-dark:#3730A3; --nx-amber:#D97706; }
        * { box-sizing:border-box; }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:#F9FAFB; color:#111827; margin:0; }

        /* Nav */
        .port-nav {
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:0 2rem; height:60px; display:flex; align-items:center;
            justify-content:space-between; position:sticky; top:0; z-index:100;
        }
        .port-logo { font-size:1.2rem; font-weight:700; color:var(--nx); text-decoration:none; }
        .port-nav-links { display:flex; gap:1.5rem; align-items:center; }
        .port-nav-links a { font-size:0.875rem; color:#6B7280; text-decoration:none; }
        .btn-login { background:var(--nx); color:#fff !important; padding:0.4rem 1rem; border-radius:7px; font-size:0.85rem; }

        /* Hero */
        .port-hero {
            background:linear-gradient(135deg, #1E1B4B 0%, #2D2761 50%, #4F46E5 100%);
            padding:5rem 2rem 4rem; text-align:center; color:#fff; position:relative; overflow:hidden;
        }
        .port-hero::before {
            content:''; position:absolute; width:500px; height:500px;
            background:radial-gradient(circle, rgba(79,70,229,0.4) 0%, transparent 70%);
            top:-100px; right:-50px; pointer-events:none;
        }
        .port-hero h1 {
            font-size:clamp(2rem,4vw,3.2rem); font-weight:700;
            letter-spacing:-0.5px; margin-bottom:0.75rem;
        }
        .port-hero p { font-size:1rem; opacity:0.75; margin-bottom:0; }

        /* Stats */
        .stat-band { background:#fff; border-bottom:1px solid #E5E7EB; padding:1.5rem 2rem; }
        .stat-num { font-size:1.5rem; font-weight:700; color:var(--nx); }
        .stat-lbl { font-size:0.78rem; color:#6B7280; }

        /* Project card */
        .proj-card {
            background:#fff; border-radius:14px; border:1px solid #E5E7EB;
            overflow:hidden; height:100%; transition:box-shadow 0.2s, transform 0.2s;
            text-decoration:none; color:inherit; display:block;
        }
        .proj-card:hover { box-shadow:0 8px 30px rgba(79,70,229,0.12); transform:translateY(-3px); color:inherit; }
        .proj-img {
            height:220px; background:linear-gradient(135deg,#1E1B4B,#4F46E5);
            display:flex; align-items:center; justify-content:center;
            font-size:3rem; color:rgba(255,255,255,0.3); position:relative; overflow:hidden;
        }
        .proj-img img { width:100%; height:100%; object-fit:cover; position:absolute; inset:0; }
        .status-badge {
            position:absolute; top:10px; left:10px;
            font-size:0.72rem; font-weight:600; padding:3px 10px; border-radius:99px;
        }
        .featured-badge {
            position:absolute; top:10px; right:10px;
            background:#D97706; color:#fff;
            font-size:0.7rem; font-weight:600; padding:3px 8px; border-radius:99px;
        }
        .proj-body { padding:1.1rem; }
        .proj-title { font-weight:600; font-size:0.95rem; color:#111827; margin-bottom:0.3rem; }
        .proj-meta { font-size:0.78rem; color:#9CA3AF; margin-bottom:0.75rem; }
        .proj-specs {
            display:flex; gap:12px; font-size:0.78rem; color:#6B7280;
            padding-top:0.65rem; border-top:1px solid #F3F4F6; flex-wrap:wrap;
        }

        /* Filter bar */
        .filter-bar { background:#fff; border-bottom:1px solid #E5E7EB; padding:1rem 2rem; }
        .filter-btn {
            padding:5px 16px; border-radius:99px; border:1px solid #E5E7EB;
            background:#fff; font-size:0.825rem; color:#374151; cursor:pointer;
            transition:all 0.15s;
        }
        .filter-btn.active, .filter-btn:hover {
            background:var(--nx); color:#fff; border-color:var(--nx);
        }

        /* Footer */
        .port-footer { background:#1E1B4B; color:rgba(255,255,255,0.5);
            padding:2rem; text-align:center; font-size:0.85rem; margin-top:3rem; }
        .port-footer a { color:#A5B4FC; text-decoration:none; }
    </style>
</head>
<body>

<!-- Nav -->
<nav class="port-nav">
    <a href="<?= publicUrl('portfolio') ?>" class="port-logo">
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                 style="height:36px; max-width:160px; object-fit:contain"
                 alt="<?= htmlspecialchars($companyName) ?>">
        <?php else: ?>
            <i class="ti ti-building-factory-2"></i> <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    <div class="port-nav-links">
        <a href="<?= publicUrl('portfolio') ?>">Portfolio</a>
        <a href="#contact">Contact us</a>
        <a href="<?= publicUrl('login') ?>" class="btn-login">Staff login</a>
    </div>
</nav>

<!-- Hero -->
<div class="port-hero">
    <h1>Our Construction Portfolio</h1>
    <p>Delivering excellence across every project we undertake</p>
</div>

<!-- Stats -->
<div class="stat-band">
    <div class="container-xl">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['total'] ?? 0) ?>+</div>
                <div class="stat-lbl">Total projects</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['completed'] ?? 0) ?>+</div>
                <div class="stat-lbl">Completed</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['active'] ?? 0) ?></div>
                <div class="stat-lbl">In progress</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-num"><?= number_format($stats['planning'] ?? 0) ?></div>
                <div class="stat-lbl">Planning</div>
            </div>
        </div>
    </div>
</div>

<!-- Featured projects -->
<?php if (!empty($featured)): ?>
<section style="padding:3rem 2rem">
    <div class="container-xl">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem">
            <div>
                <h2 style="font-size:1.4rem; font-weight:700; color:#111827; margin:0">
                    Featured projects
                </h2>
                <p style="font-size:0.875rem; color:#6B7280; margin:4px 0 0">
                    Our most notable work
                </p>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $p):
                $imgs = $p['images'] ? json_decode($p['images'], true) : [];
                $statusColors = [
                    'planning'  => ['bg'=>'rgba(255,255,255,0.15)','color'=>'#fff'],
                    'active'    => ['bg'=>'#16A34A','color'=>'#fff'],
                    'completed' => ['bg'=>'#4F46E5','color'=>'#fff'],
                    'on_hold'   => ['bg'=>'#D97706','color'=>'#fff'],
                ];
                $sc = $statusColors[$p['status']] ?? $statusColors['planning'];
            ?>
            <div class="col-md-6 col-lg-4">
                <a href="<?= publicUrl('portfolio/'.$p['id']) ?>" class="proj-card">
                    <div class="proj-img">
                        <?php if (!empty($imgs)): ?>
                            <img src="<?= publicUrl('uploads/projects/'.htmlspecialchars($imgs[0])) ?>"
                                 alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                            <i class="ti ti-building-factory-2"></i>
                        <?php endif; ?>
                        <span class="status-badge"
                              style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>">
                            <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                        </span>
                        <span class="featured-badge">
                            <i class="ti ti-star" style="font-size:0.7rem"></i> Featured
                        </span>
                    </div>
                    <div class="proj-body">
                        <div class="proj-title"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="proj-meta">
                            <?php if ($p['site_name']): ?>
                            <i class="ti ti-map-pin" style="font-size:0.75rem"></i>
                            <?= htmlspecialchars($p['site_name']) ?>
                            <?php endif; ?>
                            <?php if ($p['client_name']): ?>
                            &nbsp;·&nbsp;
                            <?= htmlspecialchars($p['client_name']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="proj-specs">
                            <?php if ($p['project_value']): ?>
                            <span style="color:var(--nx); font-weight:600">
                                $<?= number_format($p['project_value']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if ($p['start_date']): ?>
                            <span>
                                <i class="ti ti-calendar"></i>
                                <?= date('Y', strtotime($p['start_date'])) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- All projects with filter -->
<section style="padding:1rem 2rem 3rem; background:#F9FAFB">
    <div class="container-xl">
        <!-- Filter -->
        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:1.5rem; align-items:center">
            <button class="filter-btn active" onclick="filterProjects('all', this)">
                All (<?= count($projects) ?>)
            </button>
            <?php foreach (['completed','active','planning','on_hold'] as $st):
                $count = count(array_filter($projects, fn($p) => $p['status'] === $st));
                if ($count === 0) continue;
            ?>
            <button class="filter-btn" onclick="filterProjects('<?= $st ?>', this)">
                <?= ucfirst(str_replace('_',' ',$st)) ?> (<?= $count ?>)
            </button>
            <?php endforeach; ?>
        </div>

        <?php if (empty($projects)): ?>
            <div style="background:#fff; border-radius:14px; border:1px solid #E5E7EB;
                         text-align:center; padding:4rem 2rem; color:#9CA3AF">
                <i class="ti ti-building-factory-2" style="font-size:3rem; display:block; margin-bottom:1rem"></i>
                No projects published yet.
            </div>
        <?php else: ?>
        <div class="row g-4" id="projects-grid">
            <?php foreach ($projects as $p):
                $imgs = $p['images'] ? json_decode($p['images'], true) : [];
                $statusColors = [
                    'planning'  => ['bg'=>'rgba(255,255,255,0.15)','color'=>'#fff'],
                    'active'    => ['bg'=>'#16A34A','color'=>'#fff'],
                    'completed' => ['bg'=>'#4F46E5','color'=>'#fff'],
                    'on_hold'   => ['bg'=>'#D97706','color'=>'#fff'],
                    'cancelled' => ['bg'=>'#DC2626','color'=>'#fff'],
                ];
                $sc = $statusColors[$p['status']] ?? $statusColors['planning'];
            ?>
            <div class="col-md-6 col-lg-4 proj-item" data-status="<?= $p['status'] ?>">
                <a href="<?= publicUrl('portfolio/'.$p['id']) ?>" class="proj-card">
                    <div class="proj-img">
                        <?php if (!empty($imgs)): ?>
                            <img src="<?= publicUrl('uploads/projects/'.htmlspecialchars($imgs[0])) ?>"
                                 alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                            <i class="ti ti-building-factory-2"></i>
                        <?php endif; ?>
                        <span class="status-badge"
                              style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>">
                            <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                        </span>
                    </div>
                    <div class="proj-body">
                        <div class="proj-title"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="proj-meta">
                            <?php if ($p['site_city'] || $p['site_name']): ?>
                            <i class="ti ti-map-pin" style="font-size:0.75rem"></i>
                            <?= htmlspecialchars($p['site_city'] ?: $p['site_name'] ?: '') ?>
                            <?php endif; ?>
                            <?php if ($p['client_name']): ?>
                            &nbsp;·&nbsp; <?= htmlspecialchars($p['client_name']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="proj-specs">
                            <?php if ($p['project_value']): ?>
                            <span style="color:var(--nx); font-weight:600">
                                $<?= number_format($p['project_value']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if ($p['start_date'] && $p['end_date']): ?>
                            <span>
                                <i class="ti ti-calendar"></i>
                                <?= date('Y', strtotime($p['start_date'])) ?>
                                – <?= date('Y', strtotime($p['end_date'])) ?>
                            </span>
                            <?php elseif ($p['start_date']): ?>
                            <span>
                                <i class="ti ti-calendar"></i>
                                <?= date('Y', strtotime($p['start_date'])) ?>
                            </span>
                            <?php endif; ?>
                            <span style="margin-left:auto; font-size:0.72rem; color:#C7D2FE">
                                View details →
                            </span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Contact section -->
<section id="contact" style="background:#1E1B4B; padding:4rem 2rem; color:#fff">
    <div class="container-xl">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 style="font-size:1.8rem; font-weight:700; margin-bottom:0.75rem">
                    Interested in working with us?
                </h2>
                <p style="opacity:0.7; font-size:0.95rem; line-height:1.7; margin-bottom:0">
                    We deliver quality construction projects on time and within budget.
                    Get in touch to discuss your project requirements.
                </p>
                <?php if (!empty($settings['company_phone'])): ?>
                <div style="margin-top:1.25rem; font-size:0.9rem; opacity:0.8">
                    <i class="ti ti-phone"></i>
                    <?= htmlspecialchars($settings['company_phone']) ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($settings['company_email'])): ?>
                <div style="margin-top:0.5rem; font-size:0.9rem; opacity:0.8">
                    <i class="ti ti-mail"></i>
                    <?= htmlspecialchars($settings['company_email']) ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
                <?php if (hasFlash('success')): ?>
                    <div style="background:rgba(34,197,94,0.15); border:1px solid rgba(34,197,94,0.3);
                                 color:#86EFAC; padding:0.85rem 1rem; border-radius:8px; margin-bottom:1rem;
                                 font-size:0.875rem">
                        <i class="ti ti-circle-check"></i> <?= flash('success') ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="<?= publicUrl('portfolio/enquiry') ?>"
                      style="background:rgba(255,255,255,0.05); border-radius:12px; padding:1.5rem">
                    <?= csrfField() ?>
                    <input type="hidden" name="project_id" value="0">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control"
                               placeholder="Your full name *" required
                               style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);
                                      color:#fff; border-radius:8px">
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control"
                               placeholder="Email address *" required
                               style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);
                                      color:#fff; border-radius:8px">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="phone" class="form-control"
                               placeholder="Phone number"
                               style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);
                                      color:#fff; border-radius:8px">
                    </div>
                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="3"
                                  placeholder="Tell us about your project..."
                                  style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);
                                         color:#fff; border-radius:8px"></textarea>
                    </div>
                    <button type="submit" style="background:var(--nx); color:#fff; border:none;
                        border-radius:8px; padding:0.65rem 1.4rem; font-size:0.9rem;
                        font-weight:500; width:100%; cursor:pointer">
                        <i class="ti ti-send"></i> Send enquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<footer class="port-footer">
    <div>
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                 style="height:28px; max-width:120px; object-fit:contain; opacity:0.6" alt="">
        <?php else: ?>
            <strong style="color:rgba(255,255,255,0.6)">
                <?= htmlspecialchars($companyName) ?>
            </strong>
        <?php endif; ?>
        &nbsp;—&nbsp; Construction Portfolio
    </div>
    <div style="margin-top:0.4rem">
        <a href="<?= publicUrl('login') ?>">Staff login</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterProjects(status, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.proj-item').forEach(item => {
        if (status === 'all' || item.dataset.status === status) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
</body>
</html>