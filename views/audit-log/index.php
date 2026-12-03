<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Audit log</h1>
        <p class="nx-page-sub">
            <?= number_format($total) ?> total events recorded
        </p>
    </div>
</div>

<!-- Filters -->
<div class="nx-card mb-3" style="padding:0.75rem 1rem">
    <form method="GET" action="<?= publicUrl('audit-log') ?>">
        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center">
            <input type="text" name="search" class="form-control form-control-sm"
                   style="max-width:220px" placeholder="Search user, action, IP..."
                   value="<?= htmlspecialchars($search) ?>">
            <select name="action" class="form-select form-select-sm" style="max-width:160px">
                <option value="">All actions</option>
                <?php foreach ($actions as $a): ?>
                <option value="<?= $a ?>" <?= $action === $a ? 'selected' : '' ?>>
                    <?= ucfirst($a) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm" style="
                background:#4F46E5; color:#fff; border:none;
                border-radius:6px; padding:0.35rem 1rem; font-size:0.825rem">
                Filter
            </button>
            <?php if ($search || $action): ?>
            <a href="<?= publicUrl('audit-log') ?>"
               style="font-size:0.825rem; color:#6B7280; text-decoration:none">
                Clear
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Log table -->
<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($logs)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-list-search" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No log entries found.
        </div>
    <?php else: ?>
    <div style="overflow-x:auto">
        <table class="table table-hover mb-0">
            <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                          letter-spacing:0.05em; color:#6B7280">
                <tr>
                    <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">User</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Action</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Description</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">IP address</th>
                    <th style="padding:0.85rem 1rem; font-weight:600; border:none">Time</th>
                </tr>
            </thead>
            <tbody style="font-size:0.875rem">
            <?php
            $actionColors = [
                'login'    => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                'logout'   => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                'create'   => ['bg'=>'#F0FDF4','color'=>'#15803D'],
                'update'   => ['bg'=>'#FFFBEB','color'=>'#B45309'],
                'delete'   => ['bg'=>'#FEF2F2','color'=>'#B91C1C'],
                'download' => ['bg'=>'#F0F9FF','color'=>'#0369A1'],
            ];
            foreach ($logs as $log):
                $ac = $actionColors[$log['action']] ?? ['bg'=>'#F9FAFB','color'=>'#6B7280'];
            ?>
            <tr>
                <td style="padding:0.85rem 1.25rem; vertical-align:middle">
                    <div style="font-weight:500; color:#111827; font-size:0.85rem">
                        <?= htmlspecialchars($log['user_name'] ?? 'System') ?>
                    </div>
                    <div style="font-size:0.75rem; color:#9CA3AF">
                        <?= htmlspecialchars($log['user_email'] ?? '') ?>
                    </div>
                </td>
                <td style="padding:0.85rem 1rem; vertical-align:middle">
                    <span style="background:<?= $ac['bg'] ?>; color:<?= $ac['color'] ?>;
                                  padding:3px 10px; border-radius:99px;
                                  font-size:0.75rem; font-weight:500">
                        <?= ucfirst(htmlspecialchars($log['action'])) ?>
                    </span>
                </td>
                <td style="padding:0.85rem 1rem; vertical-align:middle;
                            color:#6B7280; font-size:0.825rem; max-width:280px">
                    <?= htmlspecialchars($log['description'] ?? '—') ?>
                </td>
                <td style="padding:0.85rem 1rem; vertical-align:middle;
                            color:#9CA3AF; font-size:0.8rem; font-family:monospace">
                    <?= htmlspecialchars($log['ip_address'] ?? '—') ?>
                </td>
                <td style="padding:0.85rem 1rem; vertical-align:middle;
                            color:#9CA3AF; font-size:0.8rem; white-space:nowrap">
                    <?= timeAgo($log['created_at']) ?>
                    <div style="font-size:0.72rem">
                        <?= formatDate($log['created_at'], 'M j, Y H:i') ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($lastPage > 1): ?>
    <div style="padding:0.75rem 1.25rem; border-top:1px solid #F3F4F6;
                 display:flex; align-items:center; justify-content:space-between;
                 font-size:0.825rem">
        <span style="color:#6B7280">
            Showing <?= number_format(($page-1)*$per+1) ?>–<?= number_format(min($page*$per,$total)) ?>
            of <?= number_format($total) ?>
        </span>
        <div style="display:flex; gap:4px">
            <?php if ($page > 1): ?>
            <a href="?page=<?= $page-1 ?>&action=<?= urlencode($action) ?>&search=<?= urlencode($search) ?>"
               style="padding:4px 10px; border:1px solid #E5E7EB; border-radius:6px;
                       color:#374151; text-decoration:none; font-size:0.8rem">
                ← Prev
            </a>
            <?php endif; ?>
            <?php if ($page < $lastPage): ?>
            <a href="?page=<?= $page+1 ?>&action=<?= urlencode($action) ?>&search=<?= urlencode($search) ?>"
               style="padding:4px 10px; border:1px solid #E5E7EB; border-radius:6px;
                       color:#374151; text-decoration:none; font-size:0.8rem">
                Next →
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';