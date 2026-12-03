<?php
$companyName = $settings['company_name'] ?? 'Nexora';
$companyLogo = $settings['company_logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed — <?= htmlspecialchars($companyName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root { --nx:#4F46E5; }
        body { font-family:'Segoe UI',system-ui,sans-serif; background:#F3F4F6; color:#111827; margin:0; }
        .book-nav {
            background:#fff; border-bottom:1px solid #E5E7EB;
            padding:0 2rem; height:60px; display:flex;
            align-items:center; justify-content:space-between;
        }
        .book-logo { font-size:1.2rem; font-weight:700; color:var(--nx); text-decoration:none; }
        .btn-login { background:var(--nx); color:#fff !important; padding:0.4rem 1rem; border-radius:7px; font-size:0.85rem; text-decoration:none; }
        .confirm-card {
            background:#fff; border-radius:16px; border:1px solid #E5E7EB;
            padding:2.5rem; max-width:560px; margin:3rem auto; text-align:center;
        }
        .success-icon {
            width:80px; height:80px; border-radius:50%; background:#F0FDF4;
            display:flex; align-items:center; justify-content:center;
            font-size:2.5rem; color:#16A34A; margin:0 auto 1.5rem;
        }
        .detail-row {
            display:flex; justify-content:space-between; padding:0.65rem 0;
            border-bottom:1px solid #F9FAFB; font-size:0.875rem; text-align:left;
        }
        .book-footer {
            background:#1E1B4B; color:rgba(255,255,255,0.5);
            padding:1.5rem; text-align:center; font-size:0.85rem; margin-top:3rem;
        }
        .book-footer a { color:#A5B4FC; text-decoration:none; }
    </style>
</head>
<body>

<nav class="book-nav">
    <a href="<?= publicUrl('book') ?>" class="book-logo">
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                 style="height:36px; max-width:160px; object-fit:contain"
                 alt="<?= htmlspecialchars($companyName) ?>">
        <?php else: ?>
            <i class="ti ti-heart-rate-monitor"></i>
            <?= htmlspecialchars($companyName) ?>
        <?php endif; ?>
    </a>
    <a href="<?= publicUrl('login') ?>" class="btn-login">Staff login</a>
</nav>

<div style="padding:1rem">
    <div class="confirm-card">

        <!-- Success icon -->
        <div class="success-icon">
            <i class="ti ti-circle-check"></i>
        </div>

        <h1 style="font-size:1.5rem; font-weight:700; color:#111827; margin-bottom:0.4rem">
            Appointment confirmed!
        </h1>
        <p style="color:#6B7280; font-size:0.9rem; margin-bottom:2rem">
            Your booking has been received. A confirmation has been sent to
            <strong><?= htmlspecialchars($appointment['booked_by_email'] ?? '') ?></strong>
        </p>

        <!-- Booking details -->
        <div style="background:#F9FAFB; border-radius:12px; padding:1.25rem; margin-bottom:1.5rem; text-align:left">
            <div style="font-weight:600; font-size:0.875rem; color:#374151; margin-bottom:0.75rem">
                Booking details
            </div>

            <?php
            $rows = [
                ['label'=>'Booking ref',   'val'=> '#' . str_pad($appointment['id'], 6, '0', STR_PAD_LEFT)],
                ['label'=>'Patient',       'val'=> $appointment['booked_by_name']    ?? '—'],
                ['label'=>'Doctor',        'val'=> 'Dr. ' . ($appointment['doctor_name'] ?? '—')],
                ['label'=>'Specialization','val'=> $appointment['specialization']    ?? '—'],
                ['label'=>'Date',          'val'=> $appointment['appointment_date']
                    ? date('l, F j, Y', strtotime($appointment['appointment_date'])) : '—'],
                ['label'=>'Time',          'val'=> $appointment['appointment_time']
                    ? date('g:i A', strtotime($appointment['appointment_time'])) : '—'],
                ['label'=>'Duration',      'val'=> '30 minutes'],
                ['label'=>'Status',        'val'=> 'Scheduled'],
            ];
            foreach ($rows as $r): ?>
            <div class="detail-row">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500; color:<?= $r['label']==='Status'?'#16A34A':'#111827' ?>">
                    <?= htmlspecialchars((string)$r['val']) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Instructions -->
        <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:8px;
                     padding:0.85rem 1rem; font-size:0.825rem; color:#92400E;
                     text-align:left; margin-bottom:1.5rem">
            <div style="font-weight:600; margin-bottom:4px">
                <i class="ti ti-info-circle"></i> Please note
            </div>
            <ul style="margin:0; padding-left:1.25rem; line-height:1.8">
                <li>Please arrive <strong>10 minutes early</strong></li>
                <li>Bring a valid ID and any previous medical records</li>
                <li>To cancel or reschedule, contact us as soon as possible</li>
            </ul>
        </div>

        <!-- Actions -->
        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap">
            <a href="<?= publicUrl('book') ?>"
               style="background:var(--nx); color:#fff; padding:0.65rem 1.5rem;
                       border-radius:8px; text-decoration:none; font-size:0.9rem;
                       font-weight:500; display:inline-flex; align-items:center; gap:6px">
                <i class="ti ti-calendar-plus"></i> Book another appointment
            </a>
            <button onclick="window.print()"
                    style="background:#F3F4F6; color:#374151; border:none; padding:0.65rem 1.5rem;
                            border-radius:8px; font-size:0.9rem; cursor:pointer;
                            display:inline-flex; align-items:center; gap:6px">
                <i class="ti ti-printer"></i> Print this page
            </button>
        </div>
    </div>
</div>

<footer class="book-footer">
    <div>
        <?php if ($companyLogo): ?>
            <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($companyLogo)) ?>"
                 style="height:24px; max-width:100px; object-fit:contain; opacity:0.6" alt="">
        <?php else: ?>
            <strong style="color:rgba(255,255,255,0.6)"><?= htmlspecialchars($companyName) ?></strong>
        <?php endif; ?>
        — Online Appointment Booking
    </div>
    <div style="margin-top:0.4rem">
        <a href="<?= publicUrl('book') ?>">Book appointment</a>
        &nbsp;·&nbsp;
        <a href="<?= publicUrl('login') ?>">Staff login</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>