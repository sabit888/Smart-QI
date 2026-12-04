<div style="max-width: 520px; margin: 3rem auto;">
    <div class="card" style="box-shadow: var(--shadow-xl); border-radius: var(--radius-xl); padding: 2.25rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div class="brand-icon-wrapper" style="margin: 0 auto 1rem; width: 48px; height: 48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <h1 class="card-title" style="font-size: 1.65rem;">Create Account</h1>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin-top: 0.35rem;">
                SMART QI Examination System
            </p>
        </div>

        <form action="<?= BASE_URL ?>/register" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">

            <div class="form-group">
                <label class="form-label" for="reg-name">Full Name</label>
                <input type="text" id="reg-name" name="name" class="form-control" placeholder="e.g. Demo Student" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="reg-email">Student / User Email</label>
                <input type="email" id="reg-email" name="email" class="form-control" placeholder="student@example.com" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="reg-password">Password</label>
                    <input type="password" id="reg-password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="reg-confirm">Confirm Password</label>
                    <input type="password" id="reg-confirm" name="confirm_password" class="form-control" placeholder="Re-type password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 0.75rem;">
                Register Account
            </button>
        </form>

        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.92rem; color: var(--text-secondary);">
            Already have an account? 
            <a href="<?= BASE_URL ?>/login" style="color: var(--primary); font-weight: 700; text-decoration: none;">Sign In</a>
        </p>
    </div>
</div>
