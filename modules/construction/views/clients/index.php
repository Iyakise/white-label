<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Clients</h1>
        <p class="nx-page-sub">All construction clients</p>
    </div>
    <a href="<?= publicUrl('clients/create') ?>" class="btn btn-sm" style="
        background:#4F46E5; color:#fff; border-radius:8px;
        padding:0.5rem 1.1rem; font-size:0.875rem; text-decoration:none">
        <i class="ti ti-plus"></i> New client
    </a>
</div>

<div class="nx-card" style="padding:0; overflow:hidden">
    <?php if (empty($clients)): ?>
        <div style="text-align:center; padding:3rem; color:#9CA3AF">
            <i class="ti ti-building" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
            No clients yet. <a href="<?= publicUrl('clients/create') ?>">Add your first client</a>
        </div>
    <?php else: ?>
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">Name</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Company</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Email</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Phone</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Projects</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($clients as $c): ?>
        <tr>
            <td style="padding:0.9rem 1.25rem; vertical-align:middle; font-weight:500">
                <?= htmlspecialchars($c['name']) ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($c['company'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= $c['email'] ? '<a href="mailto:'.htmlspecialchars($c['email']).'" style="color:#4F46E5; text-decoration:none">'.htmlspecialchars($c['email']).'</a>' : '—' ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280">
                <?= htmlspecialchars($c['phone'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle">
                <span style="background:#EEF2FF; color:#4338CA; padding:2px 10px;
                              border-radius:99px; font-size:0.75rem; font-weight:500">
                    <?= $c['project_count'] ?> projects
                </span>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <a href="<?= publicUrl('clients/'.$c['id']) ?>"
                   style="font-size:0.78rem; color:#374151; text-decoration:none;
                           border:1px solid #E5E7EB; border-radius:6px; padding:3px 10px">
                    View
                </a>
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