<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?> — Nexora</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        :root { --nx-primary: #4F46E5; --nx-primary-dark: #3730A3; }
        body {
            background: #F8F7FF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .auth-wrap {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 520px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(79,70,229,0.10);
        }
        .auth-brand {
            flex: 1;
            background: var(--nx-primary);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
        }
        .auth-brand h1 {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }
        .auth-brand p { opacity: 0.8; font-size: 0.95rem; line-height: 1.7; }
        .auth-feature {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 1.5rem;
            font-size: 0.875rem;
            opacity: 0.9;
        }
        .auth-feature i { font-size: 1.1rem; }
        .auth-form {
            flex: 1;
            background: #fff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .auth-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 0.3rem;
        }
        .auth-sub {
            font-size: 0.875rem;
            color: #6B7280;
            margin-bottom: 2rem;
        }
        .form-label { font-size: 0.85rem; font-weight: 500; color: #374151; }
        .form-control {
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            font-size: 0.9rem;
            padding: 0.6rem 0.85rem;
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
            padding: 0.65rem 1.4rem;
            font-size: 0.9rem;
            font-weight: 500;
            width: 100%;
            transition: background 0.2s;
        }
        .btn-nexora:hover { background: var(--nx-primary-dark); color: #fff; }
        .alert { border-radius: 8px; font-size: 0.875rem; }
        .forgot-link {
            font-size: 0.825rem;
            color: var(--nx-primary);
            text-decoration: none;
            float: right;
            margin-top: 2px;
        }
        .forgot-link:hover { text-decoration: underline; }
        @media (max-width: 640px) {
            .auth-brand { display: none; }
            .auth-form  { padding: 2rem 1.5rem; border-radius: 20px; }
            .auth-wrap  { border-radius: 20px; max-width: 420px; }
        }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-brand">
        <div>
            <h1><i class="ti ti-layers-intersect"></i> Nexora</h1>
            <p>Your all-in-one vertical business platform — built for the way your industry works.</p>
        </div>
        <div>
            <div class="auth-feature"><i class="ti ti-check"></i> Industry-specific workflows</div>
            <div class="auth-feature"><i class="ti ti-check"></i> Real-time project tracking</div>
            <div class="auth-feature"><i class="ti ti-check"></i> Team collaboration tools</div>
            <div class="auth-feature"><i class="ti ti-check"></i> Powerful reports & analytics</div>
        </div>
    </div>
    <div class="auth-form">
        <?php if (hasFlash('error')): ?>
            <div class="alert alert-danger"><?= flash('error') ?></div>
        <?php endif; ?>
        <?php if (hasFlash('success')): ?>
            <div class="alert alert-success"><?= flash('success') ?></div>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>