<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Setup' ?> — Nexora</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root {
            --nx-primary: #4F46E5;
            --nx-primary-dark: #3730A3;
            --nx-surface: #F8F7FF;
        }
        body {
            background: var(--nx-surface);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .setup-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            padding: 2.5rem;
            width: 100%;
            max-width: 560px;
        }
        .setup-logo {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--nx-primary);
            letter-spacing: -0.5px;
            margin-bottom: 1.5rem;
        }
        .step-indicator {
            display: flex;
            gap: 8px;
            margin-bottom: 2rem;
        }
        .step-dot {
            height: 4px;
            flex: 1;
            border-radius: 99px;
            background: #E5E7EB;
        }
        .step-dot.active { background: var(--nx-primary); }
        .step-dot.done   { background: #A5B4FC; }
        .setup-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.3rem;
        }
        .setup-sub {
            font-size: 0.9rem;
            color: #6B7280;
            margin-bottom: 1.8rem;
        }
        .form-label { font-size: 0.85rem; font-weight: 500; color: #374151; }
        .form-control {
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            font-size: 0.9rem;
            padding: 0.55rem 0.85rem;
        }
        .form-control:focus {
            border-color: var(--nx-primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.12);
        }
        .btn-nexora {
            background: var(--nx-primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.4rem;
            font-size: 0.9rem;
            font-weight: 500;
            width: 100%;
            transition: background 0.2s;
        }
        .btn-nexora:hover { background: var(--nx-primary-dark); color: #fff; }
        .alert { border-radius: 8px; font-size: 0.875rem; }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="setup-logo">
            <i class="ti ti-layers-intersect"></i> Nexora
        </div>
        <?php if (hasFlash('error')): ?>
            <div class="alert alert-danger"><?= flash('error') ?></div>
        <?php endif; ?>
        <?php if (hasFlash('success')): ?>
            <div class="alert alert-success"><?= flash('success') ?></div>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>