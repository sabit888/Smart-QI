<div style="max-width: 480px; margin: 3rem auto;">
    <div class="card" style="box-shadow: var(--shadow-xl); border-radius: var(--radius-xl); padding: 2.25rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div class="brand-icon-wrapper" style="margin: 0 auto 1rem; width: 48px; height: 48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
            </div>
            <h1 class="card-title" style="font-size: 1.65rem;">Enter Verification Code</h1>
            <p style="color: var(--text-muted); font-size: 0.92rem; margin-top: 0.35rem;">
                We sent a 6-digit verification code to <strong><?= htmlspecialchars($email) ?></strong>
            </p>
        </div>

        <?php if (!empty($codePreview)): ?>
            <div style="margin-bottom: 1.5rem; padding: 0.85rem 1rem; background: var(--surface-hover); border: 1px dashed var(--surface-border); border-radius: var(--radius-md); font-size: 0.85rem; color: var(--text-secondary); text-align: center;">
                <span>Dispatched to inbox. Testing on localhost? Your code is: <strong style="font-family: var(--font-mono); font-size: 1.1rem; color: var(--primary); letter-spacing: 0.1em;"><?= htmlspecialchars($codePreview) ?></strong></span>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/verify-reset-code" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">

            <div class="form-group">
                <label class="form-label" for="verify-code" style="text-align: center; display: block;">6-Digit Security Code</label>
                <input type="text" id="verify-code" name="code" class="form-control" placeholder="123456" maxlength="6" pattern="[0-9]{6}" style="font-size: 1.5rem; letter-spacing: 0.3em; text-align: center; font-family: var(--font-mono); font-weight: 700; max-width: 240px; margin: 0 auto;" required autofocus>
                <small style="color: var(--text-muted); font-size: 0.8rem; text-align: center; margin-top: 0.5rem; display: block;">
                    Code is valid for 15 minutes.
                </small>
            </div>

            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1rem;">
                Verify Code &amp; Continue
            </button>
        </form>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.75rem; font-size: 0.88rem;">
            <a href="<?= BASE_URL ?>/forgot-password" style="color: var(--text-secondary); text-decoration: none;">
                &larr; Resend Code
            </a>
            <a href="<?= BASE_URL ?>/login" style="color: var(--text-secondary); text-decoration: none;">
                Cancel
            </a>
        </div>
    </div>
</div>
