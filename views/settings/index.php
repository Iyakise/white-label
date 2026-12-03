<?php ob_start(); ?>

<div class="nx-page-header">
    <div>
        <h1 class="nx-page-title">Settings</h1>
        <p class="nx-page-sub">Configure your Nexora platform</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <form method="POST" action="<?= publicUrl('settings') ?>"
              enctype="multipart/form-data">
            <?= csrfField() ?>

            <!-- BRANDING -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    <i class="ti ti-palette" style="color:#4F46E5"></i>
                    Company branding
                    <span style="font-size:0.75rem; color:#9CA3AF; font-weight:400; margin-left:6px">
                        Shown on the public portal
                    </span>
                </div>

                <!-- Logo -->
                <div class="mb-3">
                    <label class="form-label">Company logo</label>
                    <?php
                    $logo = $settings['company_logo'] ?? '';
                    if ($logo): ?>
                    <div style="margin-bottom:0.75rem; display:flex; align-items:center; gap:12px">
                        <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($logo)) ?>"
                             style="height:50px; max-width:200px; object-fit:contain;
                                    border:1px solid #E5E7EB; border-radius:8px; padding:4px"
                             alt="Current logo">
                        <span style="font-size:0.78rem; color:#9CA3AF">Current logo</span>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="company_logo" class="form-control"
                           accept="image/*">
                    <div class="form-text">
                        PNG, JPG, SVG or WebP — max 2MB.
                        Recommended: transparent PNG, at least 200px wide.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Company name</label>
                    <input type="text" name="company_name" class="form-control"
                           value="<?= htmlspecialchars($settings['company_name'] ?? 'Nexora') ?>"
                           placeholder="Your company name">
                    <div class="form-text">
                        This replaces "Nexora" on the public portal, landing page and emails.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Company tagline</label>
                    <input type="text" name="company_tagline" class="form-control"
                           value="<?= htmlspecialchars($settings['company_tagline'] ?? '') ?>"
                           placeholder="e.g. Your trusted property partner in Lagos">
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Company email</label>
                        <input type="email" name="company_email" class="form-control"
                               value="<?= htmlspecialchars($settings['company_email'] ?? '') ?>"
                               placeholder="info@yourcompany.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company phone</label>
                        <input type="text" name="company_phone" class="form-control"
                               value="<?= htmlspecialchars($settings['company_phone'] ?? '') ?>"
                               placeholder="+234 800 000 0000">
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Company address</label>
                    <input type="text" name="company_address" class="form-control"
                           value="<?= htmlspecialchars($settings['company_address'] ?? '') ?>"
                           placeholder="298 Nwaniba Road Uyo, Akwa Ibom, Nigeria">
                </div>
            </div>

            <!-- GENERAL -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    General
                </div>
                <div class="mb-3">
                    <label class="form-label">Platform name</label>
                    <input type="text" name="app_name" class="form-control"
                           value="<?= htmlspecialchars($settings['app_name'] ?? 'Nexora') ?>">
                    <div class="form-text">Shown in the browser tab and admin sidebar.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="app_tagline" class="form-control"
                           value="<?= htmlspecialchars($settings['app_tagline'] ?? '') ?>">
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Timezone</label>
                        <select name="timezone" class="form-select">
                            <?php
                            $zones = ['UTC','Africa/Lagos','Africa/Nairobi',
                                      'Africa/Johannesburg','Europe/London',
                                      'America/New_York','America/Los_Angeles',
                                      'Asia/Dubai','Asia/Singapore'];
                            foreach ($zones as $z): ?>
                            <option value="<?= $z ?>"
                                <?= ($settings['timezone'] ?? 'UTC') === $z ? 'selected' : '' ?>>
                                <?= $z ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date format</label>
                        <select name="date_format" class="form-select">
                            <?php
                            $formats = [
                                'M j, Y' => 'Jan 1, 2026',
                                'd/m/Y'  => '01/01/2026',
                                'm/d/Y'  => '01/01/2026',
                                'Y-m-d'  => '2026-01-01',
                            ];
                            foreach ($formats as $val => $label): ?>
                            <option value="<?= $val ?>"
                                <?= ($settings['date_format'] ?? 'M j, Y') === $val ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- REGISTRATION -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    User registration
                </div>
                <div>
                    <label class="form-label">Allow public registration</label>
                    <select name="allow_register" class="form-select">
                        <option value="0"
                            <?= ($settings['allow_register'] ?? '0') === '0' ? 'selected' : '' ?>>
                            No — admin creates accounts only
                        </option>
                        <option value="1"
                            <?= ($settings['allow_register'] ?? '0') === '1' ? 'selected' : '' ?>>
                            Yes — anyone can register
                        </option>
                    </select>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                             padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    Email
                </div>
                <div class="mb-3">
                    <label class="form-label">From email</label>
                    <input type="email" name="mail_from" class="form-control"
                           value="<?= htmlspecialchars($settings['mail_from'] ?? '') ?>"
                           placeholder="noreply@yourcompany.com">
                </div>
                <div>
                    <label class="form-label">From name</label>
                    <input type="text" name="mail_name" class="form-control"
                           value="<?= htmlspecialchars($settings['mail_name'] ?? '') ?>">
                </div>
            </div>

            <!-- mailer data -->
            <!-- EMAIL CONFIGURATION -->
            <div class="nx-card mb-3">
                <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                            padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                    <i class="ti ti-mail" style="color:#4F46E5"></i>
                    Email notifications (SMTP)
                    <span style="font-size:0.75rem; color:#9CA3AF; font-weight:400; margin-left:6px">
                        Powers all system emails
                    </span>
                </div>

                <!-- Enable toggle -->
                <div style="display:flex; align-items:center; justify-content:space-between;
                            background:#F9FAFB; border-radius:8px; padding:0.85rem 1rem; margin-bottom:1rem">
                    <div>
                        <div style="font-size:0.875rem; font-weight:500; color:#111827">
                            Enable email notifications
                        </div>
                        <div style="font-size:0.78rem; color:#9CA3AF; margin-top:2px">
                            System will send real emails when enabled
                        </div>
                    </div>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer">
                        <input type="hidden" name="mail_enabled" value="0">
                        <input type="checkbox" name="mail_enabled" value="1"
                            <?= ($settings['mail_enabled'] ?? '0') === '1' ? 'checked' : '' ?>
                            style="width:18px; height:18px; accent-color:#4F46E5; cursor:pointer">
                        <span style="font-size:0.85rem; color:#374151">Enabled</span>
                    </label>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">SMTP host</label>
                        <input type="text" name="mail_host" class="form-control"
                            value="<?= htmlspecialchars($settings['mail_host'] ?? 'smtp.gmail.com') ?>"
                            placeholder="smtp.gmail.com">
                        <div class="form-text">
                            Gmail: smtp.gmail.com &nbsp;·&nbsp;
                            Outlook: smtp.office365.com
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Port</label>
                        <select name="mail_port" class="form-select">
                            <option value="587"
                                <?= ($settings['mail_port'] ?? '587') === '587' ? 'selected' : '' ?>>
                                587 (TLS)
                            </option>
                            <option value="465"
                                <?= ($settings['mail_port'] ?? '') === '465' ? 'selected' : '' ?>>
                                465 (SSL)
                            </option>
                            <option value="25"
                                <?= ($settings['mail_port'] ?? '') === '25' ? 'selected' : '' ?>>
                                25
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Encryption</label>
                        <select name="mail_encryption" class="form-select">
                            <option value="tls"
                                <?= ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>
                                TLS
                            </option>
                            <option value="ssl"
                                <?= ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>
                                SSL
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">SMTP username</label>
                        <input type="email" name="mail_username" class="form-control"
                            value="<?= htmlspecialchars($settings['mail_username'] ?? '') ?>"
                            placeholder="yourname@gmail.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            SMTP password / App password
                            <a href="https://myaccount.google.com/apppasswords"
                            target="_blank"
                            style="font-size:0.72rem; color:#4F46E5; text-decoration:none; margin-left:4px">
                                Get Gmail app password ↗
                            </a>
                        </label>
                        <div style="position:relative">
                            <input type="password" name="mail_password" id="mail-pwd"
                                class="form-control"
                                value="<?= htmlspecialchars($settings['mail_password'] ?? '') ?>"
                                placeholder="••••••••••••••••"
                                autocomplete="new-password">
                            <span onclick="toggleMailPwd()"
                                style="position:absolute; right:10px; top:50%;
                                        transform:translateY(-50%); cursor:pointer;
                                        color:#9CA3AF; font-size:1rem">
                                <i class="ti ti-eye" id="mail-pwd-icon"></i>
                            </span>
                        </div>
                        <div class="form-text">
                            For Gmail — use an App Password, not your account password.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">From name</label>
                        <input type="text" name="mail_from_name" class="form-control"
                            value="<?= htmlspecialchars($settings['mail_from_name'] ?? '') ?>"
                            placeholder="Your Company Name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">From email</label>
                        <input type="email" name="mail_from_email" class="form-control"
                            value="<?= htmlspecialchars($settings['mail_from_email'] ?? '') ?>"
                            placeholder="noreply@yourcompany.com">
                    </div>
                </div>

                <!-- Test email button -->
                <div style="margin-top:1rem; padding-top:1rem; border-top:1px solid #F3F4F6">
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap">
                        <input type="email" id="test-email" class="form-control"
                            style="max-width:260px"
                            placeholder="Send test to: your@email.com">
                        <button type="button" onclick="sendTestEmail()"
                                style="background:#F3F4F6; color:#374151; border:1px solid #E5E7EB;
                                    border-radius:8px; padding:0.5rem 1rem;
                                    font-size:0.85rem; cursor:pointer">
                            <i class="ti ti-send"></i> Send test email
                        </button>
                        <span id="test-result" style="font-size:0.82rem; display:none"></span>
                    </div>
                </div>
            </div>
            <!-- mailer data end -->

            <button type="submit" class="btn" style="
                background:#4F46E5; color:#fff; border-radius:8px;
                padding:0.55rem 1.4rem; font-size:0.9rem; border:none">
                <i class="ti ti-check"></i> Save settings
            </button>

            
        </form>
    </div>

    <!-- Info sidebar -->
    <div class="col-lg-5">
        <!-- Live branding preview -->
        <div class="nx-card mb-3">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Branding preview
            </div>
            <div style="background:#1E1B4B; border-radius:10px; padding:1rem;
                         display:flex; align-items:center; gap:10px">
                <?php if (!empty($settings['company_logo'])): ?>
                <img src="<?= publicUrl('uploads/logos/'.htmlspecialchars($settings['company_logo'])) ?>"
                     style="height:36px; max-width:120px; object-fit:contain" alt="Logo">
                <?php else: ?>
                <div style="font-size:1.1rem; font-weight:700; color:#A5B4FC">
                    <i class="ti ti-layers-intersect"></i>
                    <?= htmlspecialchars($settings['company_name'] ?? 'Your Company') ?>
                </div>
                <?php endif; ?>
            </div>
            <div style="font-size:0.78rem; color:#9CA3AF; margin-top:0.5rem">
                This is how your brand appears on the public portal navigation.
            </div>
        </div>

        <!-- Platform info -->
        <div class="nx-card">
            <div style="font-weight:600; font-size:0.9rem; margin-bottom:1rem;
                         padding-bottom:0.75rem; border-bottom:1px solid #F3F4F6">
                Platform info
            </div>
            <?php
            $info = [
                ['label'=>'Version',  'val'=> '1.0.0'],
                ['label'=>'Industry', 'val'=> ucfirst(ModuleLoader::getActive() ?? '—')],
                ['label'=>'Module',   'val'=> ModuleLoader::getName()],
                ['label'=>'PHP',      'val'=> phpversion()],
                ['label'=>'Database', 'val'=> 'MySQL / MariaDB'],
            ];
            foreach ($info as $r): ?>
            <div style="display:flex; justify-content:space-between; padding:0.55rem 0;
                         font-size:0.85rem; border-bottom:1px solid #F9FAFB">
                <span style="color:#6B7280"><?= $r['label'] ?></span>
                <span style="font-weight:500"><?= htmlspecialchars($r['val']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- mail js populate by Iyakise Raphael Etim -->
<script>
    function toggleMailPwd() {
        const input = document.getElementById('mail-pwd');
        const icon  = document.getElementById('mail-pwd-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'ti ti-eye-off';
        } else {
            input.type = 'password';
            icon.className = 'ti ti-eye';
        }
    }

    function sendTestEmail() {
        const email  = document.getElementById('test-email').value.trim();
        const result = document.getElementById('test-result');

        if (!email) {
            result.style.display = 'inline';
            result.style.color   = '#DC2626';
            result.textContent   = 'Please enter an email address first.';
            return;
        }

        result.style.display = 'inline';
        result.style.color   = '#9CA3AF';
        result.textContent   = 'Sending...';

        fetch('<?= publicUrl('settings/test-email') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'email=' + encodeURIComponent(email)
                + '&csrf_token=<?= csrfToken() ?>'
        })
        .then(r => r.json())
        .then(data => {
            result.style.color   = data.success ? '#16A34A' : '#DC2626';
            result.textContent   = data.message;
        })
        .catch(() => {
            result.style.color   = '#DC2626';
            result.textContent   = 'Request failed. Try again.';
        });
    }
</script>
<!-- mail js populate by Iyakise end -->
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/main.php';