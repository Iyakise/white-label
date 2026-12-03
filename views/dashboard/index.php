<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">
            Good <?= date('H') < 12 ? 'morning' : (date('H') < 17 ? 'afternoon' : 'evening') ?>,
            <?= htmlspecialchars(explode(' ', currentUser()['name'])[0]) ?>
        </h1>
        <p class="nx-page-sub">
            <?= date('l, F j, Y') ?> &nbsp;·&nbsp;
            <?= htmlspecialchars(ModuleLoader::getName()) ?> platform
        </p>
    </div>
</div>

<?php if ($active === 'construction'): ?>

<!-- Construction stat cards -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total projects', 'val'=>$stats['total']     ?? 0, 'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-briefcase'],
        ['label'=>'Completed',      'val'=>$stats['completed'] ?? 0, 'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-circle-check'],
        ['label'=>'In progress',    'val'=>$stats['active']    ?? 0, 'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-progress'],
        ['label'=>'Overdue',        'val'=>$stats['overdue']   ?? 0, 'color'=>'#DC2626','bg'=>'#FEF2F2','icon'=>'ti-alert-triangle'],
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

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">Recent projects</div>
                <a href="<?= publicUrl('projects') ?>"
                   style="font-size:0.8rem; color:#4F46E5; text-decoration:none">
                    View all <i class="ti ti-arrow-right"></i>
                </a>
            </div>
            <?php if (empty($recentItems)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    <i class="ti ti-inbox" style="font-size:2rem; display:block; margin-bottom:0.5rem"></i>
                    No projects yet.
                    <a href="<?= publicUrl('projects/create') ?>">Create your first project</a>
                </div>
            <?php else: ?>
                <?php
                $statusColors = [
                    'planning'  => ['bg'=>'#EEF2FF','color'=>'#4338CA'],
                    'active'    => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'on_hold'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'completed' => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
                    'cancelled' => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                ];
                foreach ($recentItems as $p):
                    $sc       = $statusColors[$p['status']] ?? $statusColors['planning'];
                    $progress = $p['total_tasks'] > 0
                        ? round(($p['done_tasks'] / $p['total_tasks']) * 100) : 0;
                ?>
                <div style="display:flex; align-items:center; gap:12px;
                             padding:0.75rem 0; border-bottom:1px solid #F9FAFB">
                    <div style="flex:1; min-width:0">
                        <a href="<?= publicUrl('projects/'.$p['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827;
                                   text-decoration:none; display:block; margin-bottom:4px">
                            <?= htmlspecialchars($p['name']) ?>
                        </a>
                        <div style="display:flex; align-items:center; gap:8px">
                            <div style="flex:1; height:4px; background:#E5E7EB;
                                         border-radius:99px; overflow:hidden; max-width:120px">
                                <div style="width:<?= $progress ?>%; height:100%;
                                             background:#4F46E5; border-radius:99px"></div>
                            </div>
                            <span style="font-size:0.72rem; color:#9CA3AF">
                                <?= $progress ?>%
                            </span>
                        </div>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF; white-space:nowrap">
                        <?= htmlspecialchars($p['client_name'] ?? '—') ?>
                    </div>
                    <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>;
                                  padding:2px 8px; border-radius:99px;
                                  font-size:0.72rem; font-weight:500; white-space:nowrap">
                        <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Recent activity
            </div>
            <?php if (empty($recentActivity)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    <i class="ti ti-activity" style="font-size:2rem; display:block; margin-bottom:0.5rem"></i>
                    No activity yet.
                </div>
            <?php else: ?>
                <?php
                $actionIcons = [
                    'login'    => ['icon'=>'ti-login',  'color'=>'#4F46E5'],
                    'logout'   => ['icon'=>'ti-logout', 'color'=>'#6B7280'],
                    'create'   => ['icon'=>'ti-plus',   'color'=>'#16A34A'],
                    'update'   => ['icon'=>'ti-edit',   'color'=>'#D97706'],
                    'delete'   => ['icon'=>'ti-trash',  'color'=>'#DC2626'],
                    'download' => ['icon'=>'ti-download','color'=>'#0369A1'],
                ];
                foreach ($recentActivity as $log):
                    $ic = $actionIcons[$log['action']] ?? ['icon'=>'ti-point','color'=>'#9CA3AF'];
                ?>
                <div style="display:flex; gap:10px; padding:0.6rem 0;
                             border-bottom:1px solid #F9FAFB; align-items:flex-start">
                    <div style="width:28px; height:28px; border-radius:50%; flex-shrink:0;
                                 background:#F3F4F6; display:flex; align-items:center;
                                 justify-content:center; color:<?= $ic['color'] ?>; font-size:0.85rem">
                        <i class="ti <?= $ic['icon'] ?>"></i>
                    </div>
                    <div style="min-width:0">
                        <div style="font-size:0.8rem; color:#374151; line-height:1.4">
                            <span style="font-weight:500">
                                <?= htmlspecialchars($log['user_name'] ?? 'System') ?>
                            </span>
                            — <?= htmlspecialchars($log['description'] ?? $log['action']) ?>
                        </div>
                        <div style="font-size:0.72rem; color:#9CA3AF; margin-top:2px">
                            <?= timeAgo($log['created_at']) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif ($active === 'healthcare'): ?>

<!-- Healthcare stat cards -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total patients', 'val'=>$stats['total']  ?? 0, 'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-users'],
        ['label'=>'Active',         'val'=>$stats['active'] ?? 0, 'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-user-check'],
        ['label'=>'Male',           'val'=>$stats['male']   ?? 0, 'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-gender-male'],
        ['label'=>'Female',         'val'=>$stats['female'] ?? 0, 'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-gender-female'],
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

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">Recent patients</div>
                <a href="<?= publicUrl('patients') ?>"
                   style="font-size:0.8rem; color:#4F46E5; text-decoration:none">
                    View all <i class="ti ti-arrow-right"></i>
                </a>
            </div>
            <?php if (empty($recentItems)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    <i class="ti ti-users" style="font-size:2rem; display:block; margin-bottom:0.5rem"></i>
                    No patients yet.
                    <a href="<?= publicUrl('patients/create') ?>">Register your first patient</a>
                </div>
            <?php else: ?>
                <?php foreach ($recentItems as $p): ?>
                <div style="display:flex; align-items:center; gap:12px;
                             padding:0.75rem 0; border-bottom:1px solid #F9FAFB">
                    <div style="width:34px; height:34px; border-radius:50%; flex-shrink:0;
                                 background:#4F46E5; color:#fff; display:flex;
                                 align-items:center; justify-content:center;
                                 font-size:0.75rem; font-weight:600">
                        <?= strtoupper(substr($p['first_name'],0,1).substr($p['last_name'],0,1)) ?>
                    </div>
                    <div style="flex:1; min-width:0">
                        <a href="<?= publicUrl('patients/'.$p['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827;
                                   text-decoration:none">
                            <?= htmlspecialchars($p['full_name']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                            <?= $p['age'] ? $p['age'].' yrs' : '' ?>
                            <?= $p['gender'] ? '&nbsp;·&nbsp; '.ucfirst($p['gender']) : '' ?>
                        </div>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF">
                        <?= timeAgo($p['created_at']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Recent activity
            </div>
            <?php if (empty($recentActivity)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    <i class="ti ti-activity" style="font-size:2rem; display:block; margin-bottom:0.5rem"></i>
                    No activity yet.
                </div>
            <?php else: ?>
                <?php
                $actionIcons = [
                    'login'    => ['icon'=>'ti-login',   'color'=>'#4F46E5'],
                    'logout'   => ['icon'=>'ti-logout',  'color'=>'#6B7280'],
                    'create'   => ['icon'=>'ti-plus',    'color'=>'#16A34A'],
                    'update'   => ['icon'=>'ti-edit',    'color'=>'#D97706'],
                    'delete'   => ['icon'=>'ti-trash',   'color'=>'#DC2626'],
                    'download' => ['icon'=>'ti-download','color'=>'#0369A1'],
                ];
                foreach ($recentActivity as $log):
                    $ic = $actionIcons[$log['action']] ?? ['icon'=>'ti-point','color'=>'#9CA3AF'];
                ?>
                <div style="display:flex; gap:10px; padding:0.6rem 0;
                             border-bottom:1px solid #F9FAFB; align-items:flex-start">
                    <div style="width:28px; height:28px; border-radius:50%; flex-shrink:0;
                                 background:#F3F4F6; display:flex; align-items:center;
                                 justify-content:center; color:<?= $ic['color'] ?>; font-size:0.85rem">
                        <i class="ti <?= $ic['icon'] ?>"></i>
                    </div>
                    <div style="min-width:0">
                        <div style="font-size:0.8rem; color:#374151; line-height:1.4">
                            <span style="font-weight:500">
                                <?= htmlspecialchars($log['user_name'] ?? 'System') ?>
                            </span>
                            — <?= htmlspecialchars($log['description'] ?? $log['action']) ?>
                        </div>
                        <div style="font-size:0.72rem; color:#9CA3AF; margin-top:2px">
                            <?= timeAgo($log['created_at']) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif ($active === 'realestate'): ?>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total listings', 'val'=>$stats['total']       ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-home-2'],
        ['label'=>'Available',      'val'=>$stats['available']   ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-home-check'],
        ['label'=>'Sold',           'val'=>$stats['sold']        ?? 0,'color'=>'#7E22CE','bg'=>'#FDF4FF','icon'=>'ti-home-dollar'],
        ['label'=>'Under offer',    'val'=>$stats['under_offer'] ?? 0,'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-home-search'],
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

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">Recent listings</div>
                <a href="<?= publicUrl('properties') ?>"
                   style="font-size:0.8rem; color:#4F46E5; text-decoration:none">
                    View all <i class="ti ti-arrow-right"></i>
                </a>
            </div>
            <?php if (empty($recentItems)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    <i class="ti ti-home-2" style="font-size:2rem; display:block; margin-bottom:0.5rem"></i>
                    No listings yet.
                    <a href="<?= publicUrl('properties/create') ?>">Add your first property</a>
                </div>
            <?php else: ?>
                <?php
                $sc = [
                    'available'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'under_offer' => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'sold'        => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                    'rented'      => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
                    'off_market'  => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                ];
                foreach ($recentItems as $p):
                    $s = $sc[$p['status']] ?? $sc['available'];
                ?>
                <div style="display:flex; align-items:center; gap:12px;
                             padding:0.75rem 0; border-bottom:1px solid #F9FAFB">
                    <div style="flex:1; min-width:0">
                        <a href="<?= publicUrl('properties/'.$p['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827;
                                   text-decoration:none">
                            <?= htmlspecialchars($p['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px">
                            <?= ucfirst($p['type']) ?>
                            <?= $p['city'] ? '&nbsp;·&nbsp; '.htmlspecialchars($p['city']) : '' ?>
                        </div>
                    </div>
                    <div style="font-size:0.875rem; font-weight:600; color:#4F46E5; white-space:nowrap">
                        <?= $p['price'] ? '$'.number_format($p['price']) : 'POA' ?>
                    </div>
                    <span style="background:<?= $s['bg'] ?>; color:<?= $s['color'] ?>;
                                  padding:2px 8px; border-radius:99px;
                                  font-size:0.72rem; font-weight:500; white-space:nowrap">
                        <?= ucfirst(str_replace('_',' ',$p['status'])) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">Recent activity</div>
            <?php if (empty($recentActivity)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    No activity yet.
                </div>
            <?php else: ?>
                <?php
                $ai = [
                    'login'    => ['icon'=>'ti-login',   'color'=>'#4F46E5'],
                    'logout'   => ['icon'=>'ti-logout',  'color'=>'#6B7280'],
                    'create'   => ['icon'=>'ti-plus',    'color'=>'#16A34A'],
                    'update'   => ['icon'=>'ti-edit',    'color'=>'#D97706'],
                    'delete'   => ['icon'=>'ti-trash',   'color'=>'#DC2626'],
                    'download' => ['icon'=>'ti-download','color'=>'#0369A1'],
                ];
                foreach ($recentActivity as $log):
                    $ic = $ai[$log['action']] ?? ['icon'=>'ti-point','color'=>'#9CA3AF'];
                ?>
                <div style="display:flex; gap:10px; padding:0.6rem 0;
                             border-bottom:1px solid #F9FAFB; align-items:flex-start">
                    <div style="width:28px; height:28px; border-radius:50%; flex-shrink:0;
                                 background:#F3F4F6; display:flex; align-items:center;
                                 justify-content:center; color:<?= $ic['color'] ?>; font-size:0.85rem">
                        <i class="ti <?= $ic['icon'] ?>"></i>
                    </div>
                    <div style="min-width:0">
                        <div style="font-size:0.8rem; color:#374151; line-height:1.4">
                            <span style="font-weight:500">
                                <?= htmlspecialchars($log['user_name'] ?? 'System') ?>
                            </span>
                            — <?= htmlspecialchars($log['description'] ?? $log['action']) ?>
                        </div>
                        <div style="font-size:0.72rem; color:#9CA3AF; margin-top:2px">
                            <?= timeAgo($log['created_at']) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif ($active === 'legal'): ?>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['label'=>'Total cases',  'val'=>$stats['total']       ?? 0,'color'=>'#4F46E5','bg'=>'#EEF2FF','icon'=>'ti-briefcase'],
        ['label'=>'Open',         'val'=>$stats['open']        ?? 0,'color'=>'#0369A1','bg'=>'#F0F9FF','icon'=>'ti-folder-open'],
        ['label'=>'In progress',  'val'=>$stats['in_progress'] ?? 0,'color'=>'#D97706','bg'=>'#FFFBEB','icon'=>'ti-progress'],
        ['label'=>'Won',          'val'=>$stats['won']         ?? 0,'color'=>'#16A34A','bg'=>'#F0FDF4','icon'=>'ti-trophy'],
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

<div class="row g-3">
    <div class="col-lg-8">
        <div class="nx-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
                <div style="font-weight:600; font-size:0.95rem">Recent cases</div>
                <a href="<?= publicUrl('cases') ?>"
                   style="font-size:0.8rem; color:#4F46E5; text-decoration:none">
                    View all <i class="ti ti-arrow-right"></i>
                </a>
            </div>
            <?php if (empty($recentItems)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    <i class="ti ti-briefcase" style="font-size:2rem; display:block; margin-bottom:0.5rem"></i>
                    No cases yet. <a href="<?= publicUrl('cases/create') ?>">Open your first case</a>
                </div>
            <?php else: ?>
                <?php
                $sc = [
                    'open'        => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                    'in_progress' => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
                    'pending'     => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                    'closed'      => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                    'won'         => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                    'lost'        => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                    'settled'     => ['bg'=>'#FDF4FF','color'=>'#7E22CE'],
                ];
                foreach ($recentItems as $c):
                    $s = $sc[$c['status']] ?? $sc['open'];
                ?>
                <div style="display:flex; align-items:center; gap:12px;
                             padding:0.75rem 0; border-bottom:1px solid #F9FAFB">
                    <div style="flex:1; min-width:0">
                        <a href="<?= publicUrl('cases/'.$c['id']) ?>"
                           style="font-size:0.875rem; font-weight:500; color:#111827;
                                   text-decoration:none">
                            <?= htmlspecialchars($c['title']) ?>
                        </a>
                        <div style="font-size:0.75rem; color:#9CA3AF; margin-top:2px;
                                     font-family:monospace">
                            <?= htmlspecialchars($c['case_number'] ?? '') ?>
                            &nbsp;·&nbsp; <?= htmlspecialchars($c['client_name'] ?? '—') ?>
                        </div>
                    </div>
                    <span style="background:<?= $s['bg'] ?>; color:<?= $s['color'] ?>;
                                  padding:2px 8px; border-radius:99px;
                                  font-size:0.72rem; font-weight:500; white-space:nowrap">
                        <?= ucfirst(str_replace('_',' ',$c['status'])) ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.95rem; margin-bottom:1rem">
                Recent activity
            </div>
            <?php if (empty($recentActivity)): ?>
                <div style="text-align:center; padding:2rem; color:#9CA3AF; font-size:0.875rem">
                    No activity yet.
                </div>
            <?php else: ?>
                <?php
                $ai = [
                    'login'  => ['icon'=>'ti-login','color'=>'#4F46E5'],
                    'logout' => ['icon'=>'ti-logout','color'=>'#6B7280'],
                    'create' => ['icon'=>'ti-plus','color'=>'#16A34A'],
                    'update' => ['icon'=>'ti-edit','color'=>'#D97706'],
                    'delete' => ['icon'=>'ti-trash','color'=>'#DC2626'],
                ];
                foreach ($recentActivity as $log):
                    $ic = $ai[$log['action']] ?? ['icon'=>'ti-point','color'=>'#9CA3AF'];
                ?>
                <div style="display:flex; gap:10px; padding:0.6rem 0;
                             border-bottom:1px solid #F9FAFB; align-items:flex-start">
                    <div style="width:28px; height:28px; border-radius:50%; flex-shrink:0;
                                 background:#F3F4F6; display:flex; align-items:center;
                                 justify-content:center; color:<?= $ic['color'] ?>; font-size:0.85rem">
                        <i class="ti <?= $ic['icon'] ?>"></i>
                    </div>
                    <div style="min-width:0">
                        <div style="font-size:0.8rem; color:#374151; line-height:1.4">
                            <span style="font-weight:500">
                                <?= htmlspecialchars($log['user_name'] ?? 'System') ?>
                            </span>
                            — <?= htmlspecialchars($log['description'] ?? $log['action']) ?>
                        </div>
                        <div style="font-size:0.72rem; color:#9CA3AF; margin-top:2px">
                            <?= timeAgo($log['created_at']) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>


<!-- next module will be here -->

<?php endif; ?>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';