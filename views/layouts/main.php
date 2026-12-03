<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root {
            --nx-primary:      #4F46E5;
            --nx-primary-dark: #3730A3;
            --nx-sidebar-w:    240px;
            --nx-topbar-h:     60px;
            --nx-sidebar-bg:   #1E1B4B;
            --nx-sidebar-text: rgba(255,255,255,0.75);
            --nx-sidebar-active: rgba(255,255,255,0.12);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #F3F4F6;
            color: #111827;
        }

        /* Sidebar */
        .nx-sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--nx-sidebar-w);
            height: 100vh;
            background: var(--nx-sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.25s;
        }
        .nx-logo {
            padding: 1.2rem 1.4rem;
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.3px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nx-logo i { font-size: 1.4rem; color: #A5B4FC; }
        .nx-module-badge {
            font-size: 0.65rem;
            font-weight: 600;
            background: rgba(165,180,252,0.2);
            color: #A5B4FC;
            padding: 2px 8px;
            border-radius: 99px;
            margin-left: auto;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .nx-nav { flex: 1; padding: 1rem 0; overflow-y: auto; }
        .nx-nav-label {
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.35);
            padding: 0.8rem 1.4rem 0.3rem;
        }
        .nx-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.55rem 1.4rem;
            color: var(--nx-sidebar-text);
            text-decoration: none;
            font-size: 0.875rem;
            border-radius: 0;
            transition: background 0.15s, color 0.15s;
            margin: 1px 0.5rem;
            border-radius: 8px;
        }
        .nx-nav a:hover { background: var(--nx-sidebar-active); color: #fff; }
        .nx-nav a.active { background: var(--nx-primary); color: #fff; }
        .nx-nav a i { font-size: 1.1rem; flex-shrink: 0; }
        .nx-sidebar-footer {
            padding: 1rem 1.4rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .nx-user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--nx-sidebar-text);
            font-size: 0.825rem;
        }
        .nx-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--nx-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            flex-shrink: 0;
        }

        /* Topbar */
        .nx-topbar {
            position: fixed;
            top: 0;
            left: var(--nx-sidebar-w);
            right: 0;
            height: var(--nx-topbar-h);
            background: #fff;
            border-bottom: 1px solid #E5E7EB;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            gap: 1rem;
            z-index: 99;
        }
        .nx-topbar-title {
            font-size: 1rem;
            font-weight: 600;
            color: #111827;
            flex: 1;
        }
        .nx-topbar-actions { display: flex; align-items: center; gap: 8px; }
        .nx-icon-btn {
            width: 36px; height: 36px;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            background: #fff;
            color: #6B7280;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
            position: relative;
        }
        .nx-icon-btn:hover { background: #F3F4F6; color: #111827; }
        .nx-icon-btn i { font-size: 1.1rem; }
        .nx-notif-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 7px; height: 7px;
            background: #EF4444;
            border-radius: 50%;
            border: 1.5px solid #fff;
        }

        /* Main content */
        .nx-main {
            margin-left: var(--nx-sidebar-w);
            margin-top: var(--nx-topbar-h);
            padding: 1.75rem;
            min-height: calc(100vh - var(--nx-topbar-h));
        }
        .nx-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        .nx-page-title {
            font-size: 1.35rem;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }
        .nx-page-sub {
            font-size: 0.85rem;
            color: #6B7280;
            margin: 2px 0 0;
        }

        /* Cards */
        .nx-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            padding: 1.25rem;
        }
        .nx-stat-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .nx-stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .nx-stat-val {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            line-height: 1.1;
        }
        .nx-stat-label {
            font-size: 0.8rem;
            color: #6B7280;
            margin-top: 2px;
        }

        /* Alerts */
        .nx-alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        .nx-alert-success { background:#F0FDF4; color:#166534; border:1px solid #BBF7D0; }
        .nx-alert-danger  { background:#FEF2F2; color:#991B1B; border:1px solid #FECACA; }
        .nx-alert-info    { background:#EFF6FF; color:#1E40AF; border:1px solid #BFDBFE; }
        .nx-alert-warning { background:#FFFBEB; color:#92400E; border:1px solid #FDE68A; }

        /* Mobile toggle */
        .nx-mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #374151;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .nx-sidebar { transform: translateX(-100%); }
            .nx-sidebar.open { transform: translateX(0); }
            .nx-topbar { left: 0; }
            .nx-main { margin-left: 0; }
            .nx-mobile-toggle { display: block; }
        }

        /* Dropdown */
        .nx-dropdown { position: relative; }
        .nx-dropdown-menu {
            position: absolute;
            right: 0; top: calc(100% + 6px);
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            padding: 0.4rem;
            min-width: 180px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            display: none;
            z-index: 200;
        }
        .nx-dropdown-menu.show { display: block; }
        .nx-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.5rem 0.75rem;
            color: #374151;
            text-decoration: none;
            font-size: 0.85rem;
            border-radius: 6px;
        }
        .nx-dropdown-menu a:hover { background: #F3F4F6; }
        .nx-dropdown-menu a.danger { color: #DC2626; }
        .nx-dropdown-menu a.danger:hover { background: #FEF2F2; }
        .nx-dropdown-divider {
            height: 1px;
            background: #F3F4F6;
            margin: 0.3rem 0;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="nx-sidebar" id="sidebar">
    <div class="nx-logo">
        <i class="ti ti-layers-intersect"></i>
        <?= APP_NAME ?>
        <?php if (ModuleLoader::getActive()): ?>
            <span class="nx-module-badge"><?= ModuleLoader::getActive() ?></span>
        <?php endif; ?>
    </div>

    <nav class="nx-nav">
        <!-- Core nav always shown -->
        <a href="<?= publicUrl('dashboard') ?>" class="<?= activeNav('dashboard') ?>">
            <i class="ti ti-layout-dashboard"></i> Dashboard
        </a>

        <!-- Dynamic module nav -->
        <?php foreach (ModuleLoader::getNav() as $section): ?>
            <?php if (!empty($section['label'])): ?>
                <div class="nx-nav-label"><?= htmlspecialchars($section['label']) ?></div>
            <?php endif; ?>
            <?php foreach ($section['items'] as $item): ?>
                <a href="<?= publicUrl($item['path']) ?>"
                   class="<?= activeNav($item['path']) ?>">
                    <i class="ti <?= $item['icon'] ?>"></i>
                    <?= htmlspecialchars($item['label']) ?>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>

        <!-- Admin nav -->
        <?php if (isAdmin()): ?>
            <div class="nx-nav-label">Admin</div>
            <a href="<?= publicUrl('users') ?>" class="<?= activeNav('users') ?>">
                <i class="ti ti-users"></i> Users
            </a>
            <a href="<?= publicUrl('audit-log') ?>" class="<?= activeNav('audit-log') ?>">
                <i class="ti ti-list-details"></i> Audit log
            </a>
            <a href="<?= publicUrl('settings') ?>" class="<?= activeNav('settings') ?>">
                <i class="ti ti-settings"></i> Settings
            </a>
        <?php endif; ?>
    </nav>

    <div class="nx-sidebar-footer">
        <div class="nx-user-chip">
            <div class="nx-avatar">
                <?= strtoupper(substr(currentUser()['name'] ?? 'U', 0, 2)) ?>
            </div>
            <div style="min-width:0">
                <div style="color:#fff; font-size:0.825rem; font-weight:500;
                            white-space:nowrap; overflow:hidden; text-overflow:ellipsis">
                    <?= htmlspecialchars(currentUser()['name'] ?? '') ?>
                </div>
                <div style="font-size:0.72rem; opacity:0.6">
                    <?= htmlspecialchars(currentUser()['role'] ?? '') ?>
                </div>
            </div>
        </div>
    </div>
</aside>

<!-- Topbar -->
<header class="nx-topbar">
    <button class="nx-mobile-toggle" onclick="toggleSidebar()">
        <i class="ti ti-menu-2"></i>
    </button>
    <div class="nx-topbar-title"><?= $title ?? 'Dashboard' ?></div>
    <div class="nx-topbar-actions">
        <?php
// Get unread notification count
$_notifDb   = getDB();
$_notifStmt = $_notifDb->prepare(
    "SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0"
);
$_notifStmt->execute([Auth::id()]);
$_unreadCount = (int) $_notifStmt->fetchColumn();

// Get recent notifications
$_notifStmt2 = $_notifDb->prepare(
    "SELECT * FROM notifications WHERE user_id = ?
     ORDER BY created_at DESC LIMIT 8"
);
$_notifStmt2->execute([Auth::id()]);
$_notifications = $_notifStmt2->fetchAll();
?>
<div class="nx-dropdown">
    <button class="nx-icon-btn" onclick="toggleNotif()" title="Notifications"
            style="position:relative">
        <i class="ti ti-bell"></i>
        <?php if ($_unreadCount > 0): ?>
        <span style="position:absolute; top:5px; right:5px; width:8px; height:8px;
                      background:#EF4444; border-radius:50%; border:1.5px solid #fff"></span>
        <?php endif; ?>
    </button>
    <div class="nx-dropdown-menu" id="notif-dropdown"
         style="min-width:320px; max-width:340px; right:0">
        <div style="padding:0.5rem 0.75rem 0.4rem; display:flex;
                     align-items:center; justify-content:space-between;
                     border-bottom:1px solid #F3F4F6; margin-bottom:0.3rem">
            <span style="font-weight:600; font-size:0.875rem; color:#111827">
                Notifications
            </span>
            <?php if ($_unreadCount > 0): ?>
            <a href="<?= publicUrl('notifications/mark-all-read') ?>"
               style="font-size:0.75rem; color:#4F46E5; text-decoration:none">
                Mark all read
            </a>
            <?php endif; ?>
        </div>
        <?php if (empty($_notifications)): ?>
            <div style="text-align:center; padding:1.5rem 0.75rem;
                         color:#9CA3AF; font-size:0.825rem">
                <i class="ti ti-bell-off" style="font-size:1.5rem; display:block; margin-bottom:0.4rem"></i>
                No notifications yet
            </div>
        <?php else: ?>
            <?php foreach ($_notifications as $notif):
                $typeColors = [
                    'info'    => '#3B82F6',
                    'success' => '#22C55E',
                    'warning' => '#F59E0B',
                    'danger'  => '#EF4444',
                ];
                $tc = $typeColors[$notif['type']] ?? '#3B82F6';
            ?>
            <a href="<?= $notif['link'] ? publicUrl($notif['link']) : publicUrl('notifications/'.$notif['id']) ?>"
               style="display:flex; gap:10px; padding:0.6rem 0.75rem; border-radius:6px;
                       text-decoration:none; align-items:flex-start;
                       background:<?= !$notif['is_read'] ? '#F8F7FF' : 'transparent' ?>">
                <div style="width:8px; height:8px; border-radius:50%; background:<?= $tc ?>;
                             flex-shrink:0; margin-top:5px;
                             opacity:<?= !$notif['is_read'] ? '1' : '0.3' ?>"></div>
                <div style="min-width:0">
                    <div style="font-size:0.825rem; font-weight:<?= !$notif['is_read'] ? '500' : '400' ?>;
                                 color:#111827; line-height:1.4">
                        <?= htmlspecialchars($notif['title']) ?>
                    </div>
                    <div style="font-size:0.75rem; color:#6B7280; margin-top:2px;
                                 white-space:nowrap; overflow:hidden; text-overflow:ellipsis">
                        <?= htmlspecialchars($notif['message']) ?>
                    </div>
                    <div style="font-size:0.7rem; color:#9CA3AF; margin-top:2px">
                        <?= timeAgo($notif['created_at']) ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
        <div class="nx-dropdown">
            <button class="nx-icon-btn" onclick="toggleDropdown()" title="Account">
                <i class="ti ti-user-circle"></i>
            </button>
            <div class="nx-dropdown-menu" id="user-dropdown">
                <a href="<?= publicUrl('profile') ?>">
                    <i class="ti ti-user"></i> My profile
                </a>
                <a href="<?= publicUrl('settings') ?>">
                    <i class="ti ti-settings"></i> Settings
                </a>
                <div class="nx-dropdown-divider"></div>
                <a href="<?= publicUrl('logout') ?>" class="danger">
                    <i class="ti ti-logout"></i> Sign out
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Main content -->
<main class="nx-main">

    <?php if (hasFlash('success')): ?>
        <div class="nx-alert nx-alert-success">
            <i class="ti ti-circle-check"></i> <?= flash('success') ?>
        </div>
    <?php endif; ?>
    <?php if (hasFlash('error')): ?>
        <div class="nx-alert nx-alert-danger">
            <i class="ti ti-alert-circle"></i> <?= flash('error') ?>
        </div>
    <?php endif; ?>
    <?php if (hasFlash('info')): ?>
        <div class="nx-alert nx-alert-info">
            <i class="ti ti-info-circle"></i> <?= flash('info') ?>
        </div>
    <?php endif; ?>

    <?= $content ?? '' ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
function toggleDropdown() {
    document.getElementById('user-dropdown').classList.toggle('show');
    document.getElementById('notif-dropdown').classList.remove('show');
}
function toggleNotif() {
    document.getElementById('notif-dropdown').classList.toggle('show');
    document.getElementById('user-dropdown').classList.remove('show');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nx-dropdown')) {
        document.querySelectorAll('.nx-dropdown-menu').forEach(m => {
            m.classList.remove('show');
        });
    }
});
</script>
</body>
</html>