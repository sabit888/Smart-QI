<div style="max-width: 480px; margin: 3rem auto;">
    <div class="card" style="box-shadow: var(--shadow-xl); border-radius: var(--radius-xl); padding: 2.25rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div class="brand-icon-wrapper" style="margin: 0 auto 1rem; width: 48px; height: 48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <h1 class="card-title" style="font-size: 1.65rem;">Set New Password</h1>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin-top: 0.35rem;">
                Create a new secure password for <strong><?= htmlspecialchars($email) ?></strong>
            </p>
        </div>

        <form action="<?= BASE_URL ?>/reset-password" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">

            <div class="form-group">
                <label class="form-label" for="new-password">New Password</label>
                <input type="password" id="new-password" name="new_password" class="form-control" placeholder="Minimum 6 characters" required autofocus>
                <small style="color: var(--text-muted); font-size: 0.8rem; margin-top: 0.25rem; display: block;">
                    Must include letters and numbers or symbols.
                </small>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm-password">Confirm New Password</label>
                <input type="password" id="confirm-password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 0.75rem;">
                Update Password &amp; Sign In
            </button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.92rem;">
            <a href="<?= BASE_URL ?>/login" style="color: var(--text-secondary); text-decoration: none;">
                Cancel and return to Sign In
            </a>
        </div>
    </div>
</div>
