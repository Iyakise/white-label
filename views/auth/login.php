<?php ob_start(); ?>
<div class="auth-title">Welcome back</div>
<div class="auth-sub">Sign in to your Nexora account</div>

<form method="POST" action="<?= publicUrl('login') ?>">
    <?= csrfField() ?>
    <div class="mb-3">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control"
               placeholder="you@company.com" autofocus required>
    </div>
    <div class="mb-3">
        <label class="form-label">
            Password
            <a href="<?= publicUrl('forgot-password') ?>" class="forgot-link">Forgot password?</a>
        </label>
        <div style="position:relative">
            <input type="password" name="password" id="pwd" class="form-control"
                   placeholder="••••••••" required style="padding-right:2.8rem">
            <span onclick="togglePwd()" style="
                position:absolute; right:12px; top:50%; transform:translateY(-50%);
                cursor:pointer; color:#9CA3AF; font-size:1rem;">
                <i class="ti ti-eye" id="pwd-icon"></i>
            </span>
        </div>
    </div>
    <div class="mb-4 d-flex align-items-center gap-2">
        <input type="checkbox" name="remember" id="remember"
               class="form-check-input" style="margin:0">
        <label for="remember" style="font-size:0.85rem; color:#6B7280; margin:0">
            Keep me signed in for 30 days
        </label>
    </div>
    <button type="submit" class="btn btn-nexora">
        Sign in <i class="ti ti-arrow-right"></i>
    </button>
</form>

<script>
function togglePwd() {
    const input = document.getElementById('pwd');
    const icon  = document.getElementById('pwd-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ti ti-eye-off';
    } else {
        input.type = 'password';
        icon.className = 'ti ti-eye';
    }
}
</script>
<?php
$content = ob_get_clean();
require VIEW_PATH . '/layouts/auth.php';