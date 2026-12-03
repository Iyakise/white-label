<?php
$companyName = $settings['company_name'] ?? 'Nexora';
$companyLogo = $settings['company_logo'] ?? '';
$imgs        = $project['images'] ? json_decode($project['images'], true) : [];
$progress    = ($taskStats['total'] ?? 0) > 0
    ? round(($taskStats['done'] / $taskStats['total']) * 100) : 0;
$statusColors = [
    'planning'  => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
    'active'    => ['bg'=>'#F0FDF4','color'=>'#15803D'],
    'completed' => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
    'on_hold'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
    'cancelled' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
];
$sc = $statusColors[$project['status']] ?? $statusColors['planning'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($project['name']) ?> — <?= htmlspecialchars($companyName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root { --nx:#4F46E5; }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:#F9FAFB; color:#111827; margin:0; }
        .port-nav {
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:0 2rem; height:60px; display:flex; align-items:center;
            justify-content:space-between; position:sticky; top:0; z-index:100;
        }
        .port-logo { font-size:1.2rem; font-weight:700; color:var(--nx); text-decoration:none; }
        .port-nav-links { display:flex; gap:1.5rem; align-items:center; }
        .port-nav-links a { font-size:0.875rem; color:#6B7280; text-decoration:none; }
        .btn-login { background:var(--nx); color:#fff !important; padding:0.4rem 1rem; border-radius:7px; font-size:0.85rem; }
        .gallery-main {
            width:100%; height:420px; background:linear-gradient(135deg,#1E1B4B,#4F46E5);
            border-radius:14px; overflow:hidden; position:relative;
            display:flex; align-items:center; justify-content:center;
            font-size:4rem; color:rgba(255,255,255,0.2); margin-bottom:8px;
        }
        .gallery-main img { width:100%; height:100%; object-fit:cover; position:absolute; inset:0; }
        .gallery-thumbs { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:1.5rem; }
        .gallery-thumb {
            width:80px; height:60px; border-radius:8px; overflow:hidden;
            border:2px solid transparent; cursor:pointer; transition:border 0.15s;
            background:#E5E7EB; display:flex; align-items:center; justify-content:center;
            color:#9CA3AF;
        }
        .gallery-thumb:hover, .gallery-thumb.active { border-color:var(--nx); }
        .gallery-thumb img { width:100%; height:100%; object-fit:cover; }
        .info-card { background:#fff; border:1px solid #E5E7EB; border-radius:14px; padding:1.5rem; }
        .enquiry-card { background:#fff; border:1px solid #E5E7EB; border-radius:14px; padding:1.5rem; margin-top:1rem; }
        .form-control { border:1px solid #D1D5DB; border-radius:8px; font-size:0.875rem; }
        .form-control:focus { border-color:var(--nx); box-shadow:0 0 0 3px rgba(79,70,229,0.1); }
        .btn-enquire { background:var(--nx); color:#fff; border:none; border-radius:8px; padding:0.65rem 1.4rem; font-size:0.9rem; font-weight:500; width:100%; cursor:pointer; }
        .similar-card {
            background:#fff; border:1px solid #E5E7EB; border-radius:12px;
            overflow:hidden; text-decoration:none; color:inherit; display:block;
            transition:box-shadow 0.2s;
        }
        .similar-card:hover { box-shadow:0 4px 20px rgba(79,70,229,0.1); color:inherit; }
        .port-footer { background:#1E1B4B; color:rgba(255,255,255,0.5);
            padding:1.5rem; text-align:center; font-size:0.85rem; margin-top:3rem; }
        .port-footer a { color:#A5B4FC; text-decoration:none; }
    </style>
</head>
<body>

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
        <a href="<?= publicUrl('portfolio') ?>">
            <i class="ti ti-arrow-left"></i> Back to portfolio
        </a>
        <a href="<?= publicUrl('login') ?>" class="btn-login">Staff login</a>
    </div>
</nav>

<div class="container-xl" style="padding:2rem 1rem">

    <!-- Breadcrumb -->
    <div style="font-size:0.8rem; color:#9CA3AF; margin-bottom:1.25rem">
        <a href="<?= publicUrl('portfolio') ?>" style="color:#9CA3AF; text-decoration:none">Portfolio</a>
        <i class="ti ti-chevron-right" style="font-size:0.7rem"></i>
        <?= htmlspecialchars($project['name']) ?>
    </div>

    <div class="row g-4">
        <!-- Left: Gallery + details -->
        <div class="col-lg-8">

            <!-- Gallery -->
            <div class="gallery-main" id="main-img">
                <?php if (!empty($imgs)): ?>
                    <img src="<?= publicUrl('uploads/projects/'.htmlspecialchars($imgs[0])) ?>"
                         id="main-img-tag" alt="<?= htmlspecialchars($project['name']) ?>">
                <?php else: ?>
                    <i class="ti ti-building-factory-2"></i>
                <?php endif; ?>
            </div>

            <?php if (count($imgs) > 1): ?>
            <div class="gallery-thumbs">
                <?php foreach ($imgs as $i => $img): ?>
                <div class="gallery-thumb <?= $i===0?'active':'' ?>"
                     onclick="switchImg('<?= publicUrl('uploads/projects/'.htmlspecialchars($img)) ?>', this)">
                    <img src="<?= publicUrl('uploads/projects/'.htmlspecialchars($img)) ?>"
                         alt="Photo <?= $i+1 ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Title -->
            <div style="display:flex; align-items:flex-start; justify-content:space-between;
                         margin-bottom:0.5rem; flex-wrap:wrap; gap:8px">
                <h1 style="font-size:1.6rem; font-weight:700; color:#111827; margin:0">
                    <?= htmlspecialchars($project['name']) ?>
                </h1>
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                              padding:4px 14px; border-radius:99px; font-size:0.8rem; font-weight:600">
                    <?= ucfirst(str_replace('_',' ',$project['status'])) ?>
                </span>
            </div>

            <?php if ($project['site_name'] || $project['site_city']): ?>
            <div style="font-size:0.875rem; color:#6B7280; margin-bottom:1.5rem;
                         display:flex; align-items:center; gap:6px">
                <i class="ti ti-map-pin"></i>
                <?= htmlspecialchars(implode(', ', array_filter([
                    $project['site_name'],
                    $project['site_city'],
                    $project['site_country']
                ]))) ?>
            </div>
            <?php endif; ?>

            <!-- Progress bar -->
            <?php if (($taskStats['total'] ?? 0) > 0): ?>
            <div style="background:#fff; border:1px solid #E5E7EB; border-radius:12px;
                         padding:1.25rem; margin-bottom:1.25rem">
                <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;
                             font-size:0.85rem; font-weight:500; color:#111827">
                    <span>Project progress</span>
                    <span><?= $progress ?>%</span>
                </div>
                <div style="height:8px; background:#E5E7EB; border-radius:99px; overflow:hidden">
                    <div style="width:<?= $progress ?>%; height:100%;
                                 background:var(--nx); border-radius:99px;
                                 transition:width 0.5s"></div>
                </div>
                <div style="font-size:0.78rem; color:#9CA3AF; margin-top:6px">
                    <?= $taskStats['done'] ?> of <?= $taskStats['total'] ?> tasks completed
                </div>
            </div>
            <?php endif; ?>

            <!-- Description -->
            <?php if ($project['description']): ?>
            <div style="background:#fff; border:1px solid #E5E7EB; border-radius:12px;
                         padding:1.25rem; margin-bottom:1.25rem">
                <div style="font-weight:600; font-size:0.95rem; margin-bottom:0.75rem">
                    About this project
                </div>
                <p style="font-size:0.875rem; color:#6B7280; line-height:1.8; margin:0">
                    <?= nl2br(htmlspecialchars($project['description'])) ?>
                </p>
            </div>
            <?php endif; ?>

            <!-- Details grid -->
            <div style="background:#fff; border:1px solid #E5E7EB; border-radius:12px;
                         padding:1.25rem">
                <div style="font-weight:600; font-size:0.95rem; margin-bottom:0.75rem">
                    Project details
                </div>
                <div class="row g-0">
                    <?php
                    $details = [
                        ['label'=>'Client',      'val'=> $project['client_company'] ?: ($project['client_name'] ?? '—')],
                        ['label'=>'Status',      'val'=> ucfirst(str_replace('_',' ',$project['status']))],
                        ['label'=>'Location',    'val'=> implode(', ', array_filter([$project['site_city'], $project['site_country']]))],
                        ['label'=>'Start date',  'val'=> $project['start_date'] ? date('M Y', strtotime($project['start_date'])) : '—'],
                        ['label'=>'End date',    'val'=> $project['end_date']   ? date('M Y', strtotime($project['end_date']))   : '—'],
                        ['label'=>'Project value','val'=> $project['project_value'] ? '$'.number_format($project['project_value']) : '—'],
                    ];
                    foreach ($details as $d): ?>
                    <div class="col-6">
                        <div style="display:flex; justify-content:space-between; padding:0.5rem 0;
                                     border-bottom:1px solid #F9FAFB; font-size:0.85rem">
                            <span style="color:#9CA3AF"><?= $d['label'] ?></span>
                            <span style="font-weight:500"><?= htmlspecialchars((string)$d['val']) ?: '—' ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right: Info + Enquiry -->
        <div class="col-lg-4">
            <div class="info-card">
                <div style="font-weight:600; font-size:1rem; margin-bottom:1rem; color:#111827">
                    <?= htmlspecialchars($project['name']) ?>
                </div>
                <?php if ($project['project_value']): ?>
                <div style="font-size:1.5rem; font-weight:700; color:var(--nx); margin-bottom:0.25rem">
                    $<?= number_format($project['project_value']) ?>
                </div>
                <div style="font-size:0.78rem; color:#9CA3AF; margin-bottom:1rem">
                    Project value
                </div>
                <?php endif; ?>

                <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:1rem">
                    <span style="background:#EEF2FF; color:#3730A3; padding:3px 10px;
                                  border-radius:99px; font-size:0.78rem; font-weight:500">
                        <?= ucfirst(str_replace('_',' ',$project['status'])) ?>
                    </span>
                    <?php if ($project['priority']): ?>
                    <span style="background:#F9FAFB; color:#6B7280; padding:3px 10px;
                                  border-radius:99px; font-size:0.78rem; font-weight:500">
                        <?= ucfirst($project['priority']) ?> priority
                    </span>
                    <?php endif; ?>
                </div>

                <?php if ($project['start_date'] || $project['end_date']): ?>
                <div style="font-size:0.82rem; color:#6B7280; margin-bottom:0.5rem">
                    <i class="ti ti-calendar"></i>
                    <?= $project['start_date'] ? date('M Y', strtotime($project['start_date'])) : '' ?>
                    <?= $project['start_date'] && $project['end_date'] ? ' – ' : '' ?>
                    <?= $project['end_date']   ? date('M Y', strtotime($project['end_date']))   : '' ?>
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

                <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem; color:#111827">
                    <i class="ti ti-message" style="color:var(--nx)"></i> Make an enquiry
                </div>
                <form method="POST" action="<?= publicUrl('portfolio/enquiry') ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="project_id" value="<?= $project['id'] ?>">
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
                                  placeholder="I'm interested in this project...">I'm interested in the <?= htmlspecialchars($project['name']) ?> project. Please contact me.</textarea>
                    </div>
                    <button type="submit" class="btn-enquire">
                        <i class="ti ti-send"></i> Send enquiry
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Similar projects -->
    <?php if (!empty($similar)): ?>
    <div style="margin-top:3rem">
        <div style="font-size:1.2rem; font-weight:700; color:#111827; margin-bottom:1.25rem">
            More projects
        </div>
        <div class="row g-3">
            <?php foreach ($similar as $s):
                $sImgs = $s['images'] ? json_decode($s['images'], true) : [];
            ?>
            <div class="col-md-4">
                <a href="<?= publicUrl('portfolio/'.$s['id']) ?>" class="similar-card">
                    <div style="height:140px; background:linear-gradient(135deg,#1E1B4B,#4F46E5);
                                 display:flex; align-items:center; justify-content:center;
                                 font-size:2rem; color:rgba(255,255,255,0.3); position:relative; overflow:hidden">
                        <?php if (!empty($sImgs)): ?>
                            <img src="<?= publicUrl('uploads/projects/'.htmlspecialchars($sImgs[0])) ?>"
                                 style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0"
                                 alt="">
                        <?php else: ?>
                            <i class="ti ti-building-factory-2"></i>
                        <?php endif; ?>
                    </div>
                    <div style="padding:0.85rem 1rem">
                        <div style="font-weight:600; font-size:0.875rem; color:#111827">
                            <?= htmlspecialchars($s['name']) ?>
                        </div>
                        <?php if ($s['site_city']): ?>
                        <div style="font-size:0.78rem; color:#9CA3AF; margin-top:3px">
                            <i class="ti ti-map-pin" style="font-size:0.7rem"></i>
                            <?= htmlspecialchars($s['site_city']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<footer class="port-footer">
    <a href="<?= publicUrl('portfolio') ?>">
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                 style="height:24px; max-width:100px; object-fit:contain; opacity:0.6" alt="">
        <?php else: ?>
            <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    &nbsp;·&nbsp;
    <a href="<?= publicUrl('portfolio') ?>">Portfolio</a>
    &nbsp;·&nbsp;
    <a href="<?= publicUrl('login') ?>">Staff login</a>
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