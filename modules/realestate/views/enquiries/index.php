<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Enquiries</h1>
        <p class="nx-page-sub">Messages from the public portal</p>
    </div>
</div>

<?php if (empty($enquiries)): ?>
    <div class="nx-card" style="text-align:center; padding:3rem; color:#9CA3AF">
        <i class="ti ti-message" style="font-size:2.5rem; display:block; margin-bottom:0.75rem"></i>
        No enquiries yet. They will appear here when visitors contact you from the portal.
    </div>
<?php else: ?>
<div class="nx-card" style="padding:0; overflow:hidden">
    <table class="table table-hover mb-0">
        <thead style="background:#F9FAFB; font-size:0.78rem; text-transform:uppercase;
                      letter-spacing:0.05em; color:#6B7280">
            <tr>
                <th style="padding:0.85rem 1.25rem; font-weight:600; border:none">From</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Property</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Message</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none">Received</th>
                <th style="padding:0.85rem 1rem; font-weight:600; border:none"></th>
            </tr>
        </thead>
        <tbody style="font-size:0.875rem">
        <?php foreach ($enquiries as $e): ?>
        <tr style="<?= !$e['is_read'] ? 'background:#FAFAFE' : '' ?>">
            <td style="padding:0.9rem 1.25rem; vertical-align:middle">
                <div style="font-weight:<?= !$e['is_read'] ? '600' : '500' ?>; color:#111827">
                    <?= htmlspecialchars($e['name']) ?>
                    <?php if (!$e['is_read']): ?>
                    <span style="width:7px; height:7px; border-radius:50%; background:#4F46E5;
                                  display:inline-block; margin-left:6px; vertical-align:middle"></span>
                    <?php endif; ?>
                </div>
                <?php if ($e['email']): ?>
                <div style="font-size:0.75rem; color:#9CA3AF">
                    <?= htmlspecialchars($e['email']) ?>
                </div>
                <?php endif; ?>
                <?php if ($e['phone']): ?>
                <div style="font-size:0.75rem; color:#9CA3AF">
                    <?= htmlspecialchars($e['phone']) ?>
                </div>
                <?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#6B7280; font-size:0.82rem">
                <?= htmlspecialchars($e['property_title'] ?? '—') ?>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; max-width:240px">
                <div style="font-size:0.82rem; color:#6B7280; overflow:hidden;
                             text-overflow:ellipsis; white-space:nowrap; max-width:230px">
                    <?= htmlspecialchars($e['message'] ?? '—') ?>
                </div>
            </td>
            <td style="padding:0.9rem 1rem; vertical-align:middle; color:#9CA3AF; font-size:0.8rem; white-space:nowrap">
                <?= timeAgo($e['created_at']) ?>
            </td>
            <td style="padding:0.9rem 1rem; text-align:right; vertical-align:middle">
                <div style="display:flex; gap:6px; justify-content:flex-end">
                    <?php if (!$e['is_read']): ?>
                    <form method="POST" action="<?= publicUrl('enquiries/'.$e['id'].'/read') ?>">
                        <?= csrfField() ?>
                        <button type="submit" style="font-size:0.75rem; color:#4F46E5;
                            background:none; border:1px solid #C7D2FE; border-radius:6px;
                            padding:3px 10px; cursor:pointer; white-space:nowrap">
                            Mark read
                        </button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" action="<?= publicUrl('enquiries/'.$e['id'].'/delete') ?>"
                          onsubmit="return confirm('Delete this enquiry?')">
                        <?= csrfField() ?>
                        <button type="submit" style="font-size:0.75rem; color:#DC2626;
                            background:none; border:1px solid #FECACA; border-radius:6px;
                            padding:3px 10px; cursor:pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';