<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Users</h1>
        <p class="nx-page-sub">Manage team members and their access levels</p>
    </div>
    <a href="<?= publicUrl('users/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New user
    </a>
</div>

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($users)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-users" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No users found.
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">User</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Role</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Status</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Joined</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($users as $u):
            $roleColors = [
                'superadmin' => ['bg'=>'#FDF4FF','color'=>'#7E22CE'],
                'admin'      => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                'user'       => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
            ];
            $rc = $roleColors[$u['role']] ?? $roleColors['user'];
        ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <div style="display:flex; align-items:center; gap:10px">
                    <div style="width:34px; height:34px; border-radius:50%;
                                 background:#4F46E5; color:#fff; display:flex;
                                 align-items:center; justify-content:center;
                                 font-size:0.75rem; font-weight:600; flex-shrink:0">
                        <?= strtoupper(substr($u['name'], 0, 2)) ?>
                    </div>
                    <div>
                        <div style="font-weight:500; color:#111827">
                            <?= htmlspecialchars($u['name']) ?>
                            <?php if ($u['id'] == Auth::id()): ?>
                                <span style="font-size:0.7rem; color:#9CA3AF">(you)</span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size:0.78rem; color:#9CA3AF">
                            <?= htmlspecialchars($u['email']) ?>
                        </div>
                    </div>
                </div>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:<?= $rc['bg'] ?>; color:<?= $rc['color'] ?>;
                              padding:3px 10px; border-radius:99px;
                              font-size:0.75rem; font-weight:500">
                    <?= ucfirst($u['role']) ?>
                </span>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <?php if ($u['is_active']): ?>
                    <span style="background:#F0FDF4; color:#15803D; padding:3px 10px;
                                  border-radius:99px; font-size:0.75rem; font-weight:500">
                        Active
                    </span>
                <?php else: ?>
                    <span style="background:#FEF2F2; color:#B91C1C; padding:3px 10px;
                                  border-radius:99px; font-size:0.75rem; font-weight:500">
                        Inactive
                    </span>
                <?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle;
                        color:#6B7280; font-size:0.82rem">
                <?= formatDate($u['created_at']) ?>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('users/'.$u['id'].'/edit') ?>"
                   style="font-size:0.78rem; color:#374151; text-decoration:none;
                           border:1px solid #E5E7EB; border-radius:6px;
                           padding:3px 10px; margin-right:4px">
                    Edit
                </a>
                <?php if ($u['id'] != Auth::id()): ?>
                <form method="POST"
                      action="<?= publicUrl('users/delete/'.$u['id']) ?>"
                      style="display:inline"
                      onsubmit="return confirm('Delete <?= htmlspecialchars($u['name']) ?>?')">
                    <?= csrfField() ?>
                    <button type="submit" style="font-size:0.78rem; color:#DC2626;
                        background:none; border:1px solid #FECACA; border-radius:6px;
                        padding:3px 10px; cursor:pointer">
                        Delete
                    </button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';