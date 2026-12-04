<div style="max-width: 480px; margin: 3rem auto;">
    <div class="card" style="box-shadow: var(--shadow-xl); border-radius: var(--radius-xl); padding: 2.25rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div class="brand-icon-wrapper" style="margin: 0 auto 1rem; width: 48px; height: 48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h1 class="card-title" style="font-size: 1.65rem;">Reset Password</h1>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin-top: 0.35rem;">
                Enter your registered academic email address to receive a 6-digit verification code.
            </p>
        </div>

        <form action="<?= BASE_URL ?>/forgot-password" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">

            <div class="form-group">
                <label class="form-label" for="reset-email">Registered Email Address</label>
                <input type="email" id="reset-email" name="email" class="form-control" placeholder="name@example.com" required autofocus>
                <small style="color: var(--text-muted); font-size: 0.8rem; margin-top: 0.35rem; display: block;">
                    A 6-digit security verification code will be sent to this email.
                </small>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 0.75rem;">
                Send Verification Code
            </button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.92rem;">
            <a href="<?= BASE_URL ?>/login" style="color: var(--text-secondary); text-decoration: none;">
                &larr; Back to Sign In
            </a>
        </div>
    </div>
</div>
