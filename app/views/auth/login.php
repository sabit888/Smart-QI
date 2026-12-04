<div style="max-width: 480px; margin: 3rem auto;">
    <div class="card" style="box-shadow: var(--shadow-xl); border-radius: var(--radius-xl); padding: 2.25rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div class="brand-icon-wrapper" style="margin: 0 auto 1rem; width: 48px; height: 48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
                </svg>
            </div>
            <h1 class="card-title" style="font-size: 1.65rem;">Sign In</h1>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin-top: 0.35rem;">
                SMART QI Examination System
            </p>
        </div>

        <form action="<?= BASE_URL ?>/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">

            <div class="form-group">
                <label class="form-label" for="login-email">Student / User Email</label>
                <input type="email" id="login-email" name="email" class="form-control" placeholder="name@example.com" value="<?= htmlspecialchars($_COOKIE['remember_user'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="login-password">Password</label>
                <input type="password" id="login-password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-group" style="margin-top: -0.25rem; margin-bottom: 1.25rem;">
                <label style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: var(--text-secondary); cursor: pointer;">
                    <input type="checkbox" name="remember_me" value="1" <?= isset($_COOKIE['remember_user']) ? 'checked' : '' ?> style="accent-color: var(--primary); width: 16px; height: 16px;">
                    Remember Me
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 0.25rem;">
                Sign In
            </button>
        </form>

        <div style="margin-top: 2rem; padding: 1.25rem; background: var(--surface-hover); border: 1px dashed var(--surface-border); border-radius: var(--radius-md);">
            <div style="font-weight: 700; font-size: 0.82rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.65rem;">
                Demo Credentials:
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button type="button" class="btn btn-outline btn-sm" onclick="fillCredentials('admin@smartqi.com', 'Admin@123')">
                    Admin (admin@smartqi.com)
                </button>
                <button type="button" class="btn btn-outline btn-sm" onclick="fillCredentials('student@smartqi.com', 'Student@123')">
                    Student (student@smartqi.com)
                </button>
            </div>
        </div>

        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.92rem; color: var(--text-secondary);">
            Don't have an account? 
            <a href="<?= BASE_URL ?>/register" style="color: var(--primary); font-weight: 700; text-decoration: none;">Create Account</a>
        </p>
    </div>
</div>

<script>
function fillCredentials(email, password) {
    document.getElementById('login-email').value = email;
    document.getElementById('login-password').value = password;
}
</script>
