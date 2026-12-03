<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexora — The All-in-One Vertical Business Platform</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root {
            --nx-primary:      #4F46E5;
            --nx-primary-dark: #3730A3;
            --nx-dark:         #0F0E1A;
            --nx-dark-2:       #1A1830;
            --nx-accent:       #A5B4FC;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #fff;
            color: #111827;
        }

        /* NAV */
        .nx-nav {
            position: fixed; top: 0; left: 0; right: 0;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #F3F4F6;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 100;
        }
        .nx-nav-logo {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--nx-primary);
            letter-spacing: -0.3px;
            text-decoration: none;
        }
        .nx-nav-logo i { font-size: 1.4rem; }
        .nx-nav-links { display: flex; gap: 2rem; align-items: center; }
        .nx-nav-links a {
            font-size: 0.875rem;
            color: #6B7280;
            text-decoration: none;
            transition: color 0.15s;
        }
        .nx-nav-links a:hover { color: #111827; }
        .btn-nav {
            background: var(--nx-primary);
            color: #fff !important;
            padding: 0.45rem 1.2rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-nav:hover { background: var(--nx-primary-dark) !important; }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, var(--nx-dark) 0%, var(--nx-dark-2) 60%, #2D1B69 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 8rem 2rem 5rem;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(79,70,229,0.3) 0%, transparent 70%);
            top: -100px; right: -100px;
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(165,180,252,0.15) 0%, transparent 70%);
            bottom: 50px; left: 100px;
            pointer-events: none;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(165,180,252,0.15);
            border: 1px solid rgba(165,180,252,0.3);
            color: var(--nx-accent);
            padding: 5px 14px;
            border-radius: 99px;
            font-size: 0.78rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            letter-spacing: 0.03em;
        }
        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            font-weight: 700;
            color: #fff;
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 1.5rem;
        }
        .hero h1 span { color: var(--nx-accent); }
        .hero p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.65);
            line-height: 1.7;
            max-width: 520px;
            margin-bottom: 2.5rem;
        }
        .hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-primary-hero {
            background: var(--nx-primary);
            color: #fff;
            padding: 0.75rem 1.8rem;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, transform 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary-hero:hover {
            background: var(--nx-primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-ghost-hero {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.85);
            padding: 0.75rem 1.8rem;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.15);
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-ghost-hero:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        /* INDUSTRY PILLS in hero */
        .industry-pills {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 3rem;
        }
        .industry-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.75);
            padding: 8px 16px;
            border-radius: 99px;
            font-size: 0.82rem;
        }
        .industry-pill i { font-size: 1rem; color: var(--nx-accent); }

        /* STATS BAND */
        .stats-band {
            background: #F9FAFB;
            border-top: 1px solid #F3F4F6;
            border-bottom: 1px solid #F3F4F6;
            padding: 3rem 2rem;
        }
        .stat-item { text-align: center; }
        .stat-num {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--nx-primary);
            display: block;
        }
        .stat-lbl {
            font-size: 0.875rem;
            color: #6B7280;
            margin-top: 4px;
        }

        /* SECTIONS */
        section { padding: 5rem 2rem; }
        .section-badge {
            display: inline-block;
            background: #EEF2FF;
            color: var(--nx-primary);
            padding: 4px 14px;
            border-radius: 99px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }
        .section-title {
            font-size: clamp(1.6rem, 3vw, 2.4rem);
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.5px;
            margin-bottom: 1rem;
        }
        .section-sub {
            font-size: 1rem;
            color: #6B7280;
            line-height: 1.7;
            max-width: 560px;
        }

        /* FEATURES GRID */
        .feature-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 14px;
            padding: 1.75rem;
            height: 100%;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .feature-card:hover {
            box-shadow: 0 8px 30px rgba(79,70,229,0.1);
            transform: translateY(-2px);
        }
        .feature-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }
        .feature-title {
            font-size: 1rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.5rem;
        }
        .feature-desc {
            font-size: 0.875rem;
            color: #6B7280;
            line-height: 1.6;
        }

        /* INDUSTRIES */
        .industry-card {
            background: var(--nx-dark);
            border-radius: 16px;
            padding: 2rem;
            color: #fff;
            height: 100%;
            transition: transform 0.2s;
        }
        .industry-card:hover { transform: translateY(-3px); }
        .industry-icon {
            font-size: 2rem;
            color: var(--nx-accent);
            margin-bottom: 1rem;
            display: block;
        }
        .industry-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .industry-desc {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        .industry-features {
            list-style: none;
            padding: 0;
        }
        .industry-features li {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
            padding: 3px 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .industry-features li i { color: var(--nx-accent); font-size: 0.85rem; }

        /* HOW IT WORKS */
        .step-number {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: var(--nx-primary);
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        .step-title {
            font-size: 1rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.5rem;
        }
        .step-desc {
            font-size: 0.875rem;
            color: #6B7280;
            line-height: 1.6;
        }

        /* CTA */
        .cta-section {
            background: linear-gradient(135deg, var(--nx-primary) 0%, #6D28D9 100%);
            padding: 5rem 2rem;
            text-align: center;
            color: #fff;
        }
        .cta-section h2 {
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 700;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }
        .cta-section p {
            font-size: 1rem;
            opacity: 0.8;
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        /* FOOTER */
        footer {
            background: var(--nx-dark);
            color: rgba(255,255,255,0.5);
            padding: 2rem;
            text-align: center;
            font-size: 0.85rem;
        }
        footer a { color: var(--nx-accent); text-decoration: none; }

        /* MOBILE */
        @media (max-width: 768px) {
            .nx-nav-links .hide-mobile { display: none; }
            .hero { padding: 7rem 1.25rem 4rem; }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="nx-nav">
    <a href="#" class="nx-nav-logo">
        <i class="ti ti-layers-intersect"></i> Nexora
    </a>
    <div class="nx-nav-links">
        <a href="#features" class="hide-mobile">Features</a>
        <a href="#industries" class="hide-mobile">Industries</a>
        <a href="#how-it-works" class="hide-mobile">How it works</a>
        <a href="index.php?url=login" class="hide-mobile">Sign in</a>
        <a href="index.php?url=login" class="btn-nav">
            Get started <i class="ti ti-arrow-right"></i>
        </a>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="ti ti-sparkles"></i>
                    Multi-industry platform — one install
                </div>
                <h1>
                    The business platform that <span>fits your industry</span>
                </h1>
                <p>
                    Nexora is a self-hosted, all-in-one management platform that transforms
                    itself to match your industry — Construction, Healthcare, Real Estate,
                    Legal and more. One install. Your tools.
                </p>
                <div class="hero-btns">
                    <a href="index.php?url=login" class="btn-primary-hero">
                        <i class="ti ti-rocket"></i> Get started free
                    </a>
                    <a href="#how-it-works" class="btn-ghost-hero">
                        <i class="ti ti-play"></i> See how it works
                    </a>
                </div>
                <div class="industry-pills">
                    <div class="industry-pill">
                        <i class="ti ti-building-factory-2"></i> Construction
                    </div>
                    <div class="industry-pill">
                        <i class="ti ti-heart-rate-monitor"></i> Healthcare
                    </div>
                    <div class="industry-pill">
                        <i class="ti ti-home-2"></i> Real estate
                    </div>
                    <div class="industry-pill">
                        <i class="ti ti-scale"></i> Legal
                    </div>
                    <div class="industry-pill">
                        <i class="ti ti-dots"></i> And more
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center" style="margin-top:2rem">
                <!-- Dashboard mockup -->
                <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);
                             border-radius:16px; padding:1.5rem; width:100%; max-width:400px">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:1.2rem">
                        <div style="width:10px; height:10px; border-radius:50%; background:#EF4444"></div>
                        <div style="width:10px; height:10px; border-radius:50%; background:#F59E0B"></div>
                        <div style="width:10px; height:10px; border-radius:50%; background:#22C55E"></div>
                        <div style="flex:1; height:8px; background:rgba(255,255,255,0.05);
                                     border-radius:4px; margin-left:6px"></div>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:12px">
                        <?php
                        $mockCards = [
                            ['icon'=>'ti-briefcase','label'=>'Projects','val'=>'12','color'=>'#4F46E5'],
                            ['icon'=>'ti-circle-check','label'=>'Completed','val'=>'8','color'=>'#22C55E'],
                            ['icon'=>'ti-progress','label'=>'In progress','val'=>'3','color'=>'#F59E0B'],
                            ['icon'=>'ti-users','label'=>'Team','val'=>'6','color'=>'#A855F7'],
                        ];
                        foreach ($mockCards as $mc): ?>
                        <div style="background:rgba(255,255,255,0.06); border-radius:10px;
                                     padding:0.85rem; display:flex; align-items:center; gap:10px">
                            <div style="width:32px; height:32px; border-radius:8px;
                                         background:rgba(255,255,255,0.08); display:flex;
                                         align-items:center; justify-content:center;
                                         color:<?= $mc['color'] ?>; font-size:1rem">
                                <i class="ti <?= $mc['icon'] ?>"></i>
                            </div>
                            <div>
                                <div style="font-size:1.1rem; font-weight:700; color:#fff">
                                    <?= $mc['val'] ?>
                                </div>
                                <div style="font-size:0.7rem; color:rgba(255,255,255,0.4)">
                                    <?= $mc['label'] ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Mini chart bars -->
                    <div style="background:rgba(255,255,255,0.04); border-radius:8px; padding:1rem">
                        <div style="font-size:0.72rem; color:rgba(255,255,255,0.35); margin-bottom:0.75rem">
                            Project activity
                        </div>
                        <div style="display:flex; align-items:flex-end; gap:4px; height:50px">
                            <?php
                            $bars = [30,55,40,70,45,80,60,75,50,90,65,85];
                            foreach ($bars as $h): ?>
                            <div style="flex:1; height:<?= $h ?>%; background:rgba(79,70,229,0.6);
                                         border-radius:3px 3px 0 0; transition:height 0.3s"></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats band -->
<div class="stats-band">
    <div class="container-xl">
        <div class="row g-4">
            <?php
            $stats = [
                ['num'=>'3+',  'lbl'=>'Industry modules'],
                ['num'=>'100+','lbl'=>'Files & components'],
                ['num'=>'Self-hosted','lbl'=>'Your data, your server'],
                ['num'=>'PHP + MySQL','lbl'=>'Universal stack'],
            ];
            foreach ($stats as $s): ?>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-num"><?= $s['num'] ?></span>
                    <span class="stat-lbl"><?= $s['lbl'] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Features -->
<section id="features" style="background:#fff">
    <div class="container-xl">
        <div class="text-center mb-5">
            <span class="section-badge">Platform features</span>
            <h2 class="section-title">Everything your business needs</h2>
            <p class="section-sub mx-auto">
                Built from the ground up with the tools that matter most —
                no bloat, no unnecessary complexity.
            </p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['icon'=>'ti-layers-intersect','color'=>'#4F46E5','bg'=>'#EEF2FF',
                 'title'=>'Multi-industry modules',
                 'desc'=>'One install runs Construction, Healthcare, Real Estate, Legal and more. Switch industries from the admin dashboard.'],
                ['icon'=>'ti-shield-lock','color'=>'#16A34A','bg'=>'#F0FDF4',
                 'title'=>'Roles & permissions',
                 'desc'=>'Superadmin, Admin and User roles built in. Full audit logging of every action on the platform.'],
                ['icon'=>'ti-chart-bar','color'=>'#D97706','bg'=>'#FFFBEB',
                 'title'=>'Real-time dashboards',
                 'desc'=>'Industry-specific KPI dashboards that update live. Know exactly what is happening in your business.'],
                ['icon'=>'ti-paperclip','color'=>'#0369A1','bg'=>'#F0F9FF',
                 'title'=>'File attachments',
                 'desc'=>'Attach PDFs, images, Word docs and spreadsheets directly to projects, patients or cases. Drag and drop supported.'],
                ['icon'=>'ti-bell','color'=>'#7E22CE','bg'=>'#FDF4FF',
                 'title'=>'Notifications',
                 'desc'=>'In-app notification system keeps your team updated on important events, assignments and deadlines.'],
                ['icon'=>'ti-server','color'=>'#DC2626','bg'=>'#FEF2F2',
                 'title'=>'Self-hosted & private',
                 'desc'=>'Install on your own server. Your data never leaves your infrastructure — ideal for regulated industries.'],
            ];
            foreach ($features as $f): ?>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:<?= $f['bg'] ?>; color:<?= $f['color'] ?>">
                        <i class="ti <?= $f['icon'] ?>"></i>
                    </div>
                    <div class="feature-title"><?= $f['title'] ?></div>
                    <div class="feature-desc"><?= $f['desc'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Industries -->
<section id="industries" style="background:#F9FAFB">
    <div class="container-xl">
        <div class="text-center mb-5">
            <span class="section-badge">Industries</span>
            <h2 class="section-title">Built for your vertical</h2>
            <p class="section-sub mx-auto">
                Each industry module loads the exact workflows, terminology,
                and tools your team needs — nothing else.
            </p>
        </div>
        <div class="row g-4">
            <?php
            $industries = [
                [
                    'icon'  => 'ti-building-factory-2',
                    'name'  => 'Construction',
                    'desc'  => 'Full project and site management for construction companies of any size.',
                    'items' => ['Project tracking & milestones','Task management & assignments','Site & client management','Budget tracking','Document attachments','Progress reports'],
                ],
                [
                    'icon'  => 'ti-heart-rate-monitor',
                    'name'  => 'Healthcare',
                    'desc'  => 'Patient management, appointments and medical records for clinics and hospitals.',
                    'items' => ['Patient registration','Appointment scheduling','Medical records & diagnoses','Doctor directory','Prescription management','Clinical reports'],
                ],
                [
                    'icon'  => 'ti-home-2',
                    'name'  => 'Real estate',
                    'desc'  => 'Listings, client CRM and transaction management for agencies.',
                    'items' => ['Property listings','Client & lead tracking','Transaction pipeline','Viewing appointments','Document management','Revenue reports'],
                ],
                [
                    'icon'  => 'ti-scale',
                    'name'  => 'Legal',
                    'desc'  => 'Case management, client files and billing for law firms.',
                    'items' => ['Case management','Client database','Document storage','Time tracking','Billing & invoicing','Court date calendar'],
                ],
            ];
            foreach ($industries as $ind): ?>
            <div class="col-md-6 col-xl-3">
                <div class="industry-card">
                    <i class="ti <?= $ind['icon'] ?> industry-icon"></i>
                    <div class="industry-name"><?= $ind['name'] ?></div>
                    <div class="industry-desc"><?= $ind['desc'] ?></div>
                    <ul class="industry-features">
                        <?php foreach ($ind['items'] as $item): ?>
                        <li><i class="ti ti-check"></i> <?= $item ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How it works -->
<section id="how-it-works" style="background:#fff">
    <div class="container-xl">
        <div class="text-center mb-5">
            <span class="section-badge">How it works</span>
            <h2 class="section-title">Up and running in minutes</h2>
            <p class="section-sub mx-auto">
                Nexora installs on any PHP server in four simple steps.
                No cloud dependency, no subscription required.
            </p>
        </div>
        <div class="row g-4">
            <?php
            $steps = [
                ['num'=>'1','title'=>'Upload to your server',
                 'desc'=>'Upload the Nexora files to your PHP/MySQL server or localhost. Works on any shared hosting or VPS.'],
                ['num'=>'2','title'=>'Connect your database',
                 'desc'=>'Enter your MySQL credentials in the setup wizard. Nexora creates all tables automatically.'],
                ['num'=>'3','title'=>'Choose your industry',
                 'desc'=>'Select your industry from the installer. Nexora loads the right module, nav, workflows and database schema.'],
                ['num'=>'4','title'=>'Create your admin & go',
                 'desc'=>'Set your superadmin account and you\'re live. Invite your team, add your data and start working.'],
            ];
            foreach ($steps as $step): ?>
            <div class="col-md-6 col-lg-3 text-center">
                <div class="step-number"><?= $step['num'] ?></div>
                <div class="step-title"><?= $step['title'] ?></div>
                <div class="step-desc"><?= $step['desc'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container-xl">
        <h2>Ready to run Nexora in your business?</h2>
        <p>
            Self-hosted, industry-specific, and fully yours.
            Get started in minutes on your own server.
        </p>
        <a href="index.php?url=login" class="btn-primary-hero" style="font-size:1rem; padding:0.85rem 2.2rem">
            <i class="ti ti-rocket"></i> Launch Nexora now
        </a>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container-xl">
        <div style="margin-bottom:0.5rem">
            <strong style="color:rgba(255,255,255,0.7)">
                <i class="ti ti-layers-intersect"></i> Nexora
            </strong>
            &nbsp;—&nbsp; The all-in-one vertical business platform
        </div>
        <div>
            Built with PHP &amp; MySQL &nbsp;·&nbsp;
            Self-hosted &nbsp;·&nbsp;
            <a href="index.php?url=login">Sign in</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Nav shadow on scroll
window.addEventListener('scroll', () => {
    document.querySelector('.nx-nav').style.boxShadow =
        window.scrollY > 20 ? '0 2px 20px rgba(0,0,0,0.08)' : 'none';
});
</script>
</body>
</html>