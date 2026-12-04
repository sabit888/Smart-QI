<!-- =============================================================
     SMART QI Official Certificate Verification Portal
     ============================================================= -->

<div style="max-width: 680px; margin: 2rem auto; padding: 0 1rem;">
    <div style="background: #ffffff; border: 1px solid var(--surface-border); border-radius: var(--radius-xl); padding: 2.75rem 2.25rem; box-shadow: var(--shadow-md); text-align: center;">
        
        <div style="width: 72px; height: 72px; border-radius: 50%; background: #ecfdf5; border: 2px solid #a7f3d0; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <polyline points="9 12 11 14 15 10"/>
            </svg>
        </div>

        <h1 style="font-size: 1.65rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.5rem;">
            Verify Academic Credential
        </h1>
        <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.5; margin-bottom: 2rem;">
            Enter the unique Certificate ID or scan the QR code printed on the official certificate to authenticate its validity in the SMART QI National Registry.
        </p>

        <?php if (!empty($errorMessage)): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-md); padding: 0.9rem 1.25rem; font-size: 0.88rem; color: #b91c1c; margin-bottom: 1.75rem; text-align: left; display: flex; align-items: center; gap: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span><?= htmlspecialchars($errorMessage) ?></span>
            </div>
        <?php endif; ?>

        <form method="GET" action="<?= BASE_URL ?>/certificate" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <input type="text" name="code" class="form-input" placeholder="e.g. SQI-2026-F120314D" value="<?= htmlspecialchars($searchedCode ?? '') ?>" required style="flex: 1; min-width: 260px; font-family: var(--font-mono); font-size: 1.05rem; text-transform: uppercase;">
            <button type="submit" class="btn btn-primary btn-lg" style="padding: 0.75rem 1.75rem;">
                Verify Credential &rarr;
            </button>
        </form>

        <div style="margin-top: 2.25rem; padding-top: 1.75rem; border-top: 1px solid var(--surface-border-subtle); display: flex; justify-content: space-around; text-align: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span style="display: block; font-size: 1.25rem; font-weight: 800; color: var(--primary);">256-bit</span>
                <span style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Cryptographic Seal</span>
            </div>
            <div>
                <span style="display: block; font-size: 1.25rem; font-weight: 800; color: #059669;">Instant</span>
                <span style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Real-time Verification</span>
            </div>
            <div>
                <span style="display: block; font-size: 1.25rem; font-weight: 800; color: #7c3aed;">Permanent</span>
                <span style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Tamper-proof Record</span>
            </div>
        </div>

    </div>
</div>
