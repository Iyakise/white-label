<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">My profile</h1>
        <p class="nx-page-sub">Update your personal details and password</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <form method="POST" action="<?= publicUrl('profile') ?>">
            <?= csrfField() ?>
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Personal details
                </div>
                <div class="mb-3">
                    <label class="form-label">Full name</label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($user['name']) ?>">
                </div>
                <div class="mb-0">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" required
                           value="<?= htmlspecialchars($user['email']) ?>">
                </div>
            </div>

            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Change password
                    <span style="font-size:0.78rem; color:#9CA3AF; font-weight:400; margin-left:6px">
                        optional
                    </span>
                </div>
                <div class="mb-3">
                    <label class="form-label">New password</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Leave blank to keep current password">
                </div>
                <div class="mb-0">
                    <label class="form-label">Confirm new password</label>
                    <input type="password" name="password_confirm" class="form-control"
                           placeholder="Repeat new password">
                </div>
            </div>

            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save changes
            </button>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="nx-card">
            <div style="text-align:center; padding:1rem 0">
                <div style="width:72px; height:72px; border-radius:50%; background:#4F46E5;
                             color:#fff; display:flex; align-items:center; justify-content:center;
                             font-size:1.5rem; font-weight:700; margin:0 auto 1rem">
                    <?= strtoupper(substr($user['name'], 0, 2)) ?>
                </div>
                <div style="font-weight:600; font-size:1rem; color:#111827">
                    <?= htmlspecialchars($user['name']) ?>
                </div>
                <div style="font-size:0.825rem; color:#9CA3AF; margin-top:2px">
                    <?= htmlspecialchars($user['email']) ?>
                </div>
                <div style="margin-top:0.75rem">
                    <?php
                    $roleColors = [
                        'superadmin' => ['bg'=>'#FDF4FF','color'=>'#7E22CE'],
                        'admin'      => ['bg'=>'#EEF2FF','color'=>'#3730A3'],
                        'user'       => ['bg'=>'#F9FAFB','color'=>'#6B7280'],
                    ];
                    $rc = $roleColors[$user['role']] ?? $roleColors['user'];
                    ?>
                    <span style="background:<?= $rc['bg'] ?>; color:<?= $rc['color'] ?>;
                                  padding:4px 14px; border-radius:99px;
                                  font-size:0.8rem; font-weight:500">
                        <?= ucfirst($user['role']) ?>
                    </span>
                </div>
            </div>
            <div style="border-top:1px solid #F3F4F6; margin-top:1rem; padding-top:1rem">
                <?php
                $infoRows = [
                    ['label'=>'Member since', 'val'=> formatDate($user['created_at'])],
                    ['label'=>'Status',       'val'=> $user['is_active'] ? 'Active' : 'Inactive'],
                    ['label'=>'Module',       'val'=> ucfirst(ModuleLoader::getActive() ?? '—')],
                ];
                foreach ($infoRows as $r): ?>
                <div style="display:flex; justify-content:space-between; padding:0.45rem 0;
                             font-size:0.85rem; border-bottom:1px solid #F9FAFB">
                    <span style="color:#6B7280"><?= $r['label'] ?></span>
                    <span style="font-weight:500"><?= htmlspecialchars($r['val']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';