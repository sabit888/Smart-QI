<?php
$score = (float)$result['score_percentage'];
$correctAnswers = (int)$result['correct_answers'];
$totalQuestions = (int)$result['total_questions'];
$timeTaken = gmdate("i:s", (int)$result['time_taken_seconds']);

$rawDate = !empty($result['attempted_at']) ? strtotime($result['attempted_at']) : time();
$formattedDate = date('m/d/Y', $rawDate); // Exactly like 04/09/2018 in reference
$certNumber = htmlspecialchars($result['certificate_id'] ?? ('CERT' . str_pad((string)$result['id'], 8, '0', STR_PAD_LEFT) . '-SQI'));
$studentName = htmlspecialchars($result['student_name'] ?? 'Candidate');
$quizTitle = htmlspecialchars($result['quiz_title'] ?? 'Examination');
$verifyUrl = BASE_URL . '/certificate?code=' . urlencode($result['certificate_id'] ?? '');
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800;900&family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=UnifrakturMaguntia&display=swap" rel="stylesheet">

<!-- Action Bar (no-print) -->
<div class="cert-action-bar no-print">
    <div style="display: flex; gap: 0.6rem; align-items: center; flex-wrap: wrap;">
        <a href="<?= BASE_URL ?>/student/results/view?id=<?= (int)$result['id'] ?>" class="btn btn-outline btn-sm">
            &larr; Back to Scorecard
        </a>
        <a href="<?= BASE_URL ?>/certificate" class="btn btn-secondary btn-sm">
            Verification Registry
        </a>
    </div>
    <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
        <button type="button" class="btn btn-secondary btn-sm" onclick="copyVerifyLink()">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            Copy Verification Link
        </button>
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print / Save as PDF
        </button>
    </div>
</div>

<!-- Verified Credential Ribbon / Banner -->
<div class="verified-credential-banner no-print">
    <div class="verified-badge-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <polyline points="9 12 11 14 15 10"/>
        </svg>
    </div>
    <div>
        <div style="font-weight: 800; color: #065f46; font-size: 0.95rem; display: flex; align-items: center; gap: 0.45rem;">
            <span>OFFICIAL VERIFIED CREDENTIAL</span>
            <span style="font-size: 0.75rem; background: #10b981; color: #ffffff; padding: 0.1rem 0.45rem; border-radius: var(--radius-full);">Authentic</span>
        </div>
        <div style="font-size: 0.8rem; color: #047857; margin-top: 0.15rem;">
            Credential ID: <strong class="font-mono"><?= $certNumber ?></strong> &bull; Authenticity confirmed by SMART QI Examination Registry
        </div>
    </div>
</div>

<!-- =============================================================
     EXACT MATCH TO REFERENCE CERTIFICATE DESIGN WITH VERIFIED QR
     ============================================================= -->
<div class="certificate-wrapper-ref">
    <div class="certificate-container-ref">

        <!-- Outer Guilloche Security Lace Border -->
        <div class="guilloche-border-outer">
            <div class="guilloche-border-inner">

                <!-- Inner Thin Frame with Corner Accents -->
                <div class="cert-content-box">
                    
                    <!-- Decorative Corner Flourishes -->
                    <div class="corner-flourish corner-tl">
                        <svg viewBox="0 0 32 32" width="26" height="26" fill="none" stroke="#256b8a" stroke-width="1.8">
                            <path d="M2,2 L14,2 M2,2 L2,14 M6,6 L12,6 M6,6 L6,12 M2,2 Q16,16 30,2 M2,2 Q16,16 2,30"/>
                        </svg>
                    </div>
                    <div class="corner-flourish corner-tr">
                        <svg viewBox="0 0 32 32" width="26" height="26" fill="none" stroke="#256b8a" stroke-width="1.8">
                            <path d="M30,2 L18,2 M30,2 L30,14 M26,6 L20,6 M26,6 L26,12 M30,2 Q16,16 2,2 M30,2 Q16,16 30,30"/>
                        </svg>
                    </div>
                    <div class="corner-flourish corner-bl">
                        <svg viewBox="0 0 32 32" width="26" height="26" fill="none" stroke="#256b8a" stroke-width="1.8">
                            <path d="M2,30 L14,30 M2,30 L2,18 M6,26 L12,26 M6,26 L6,20 M2,30 Q16,16 30,30 M2,30 Q16,16 2,2"/>
                        </svg>
                    </div>
                    <div class="corner-flourish corner-br">
                        <svg viewBox="0 0 32 32" width="26" height="26" fill="none" stroke="#256b8a" stroke-width="1.8">
                            <path d="M30,30 L18,30 M30,30 L30,18 M26,26 L20,26 M26,26 L26,20 M30,30 Q16,16 2,30 M30,30 Q16,16 30,2"/>
                        </svg>
                    </div>

                    <!-- 1. Main Blackletter / Gothic Heading -->
                    <div class="cert-title-gothic">
                        Certificate of Completion
                    </div>

                    <!-- 2. Awarding Subtitle -->
                    <div class="cert-subtitle-serif">
                        This certificate is awarded to
                    </div>

                    <!-- 3. Student Name (Italic Serif with Underline) -->
                    <div class="cert-student-name-box">
                        <span class="cert-student-name"><?= $studentName ?></span>
                    </div>

                    <!-- 4. Recognition Paragraph -->
                    <p class="cert-body-statement">
                        For successfully completing the SMART QI online course and<br>
                        examination on the topic of
                    </p>

                    <!-- 5. Exam / Topic Title (Terracotta / Rust Color) -->
                    <div class="cert-topic-title">
                        <?= $quizTitle ?>
                    </div>

                    <!-- 6. Bottom Information Section: Seal & Brand on Left, Meta Box with QR on Right -->
                    <div class="cert-bottom-row">

                        <!-- Left: Golden Badge & SMART QI Brand Logo -->
                        <div class="cert-brand-seal-group">
                            <!-- Golden Embossed Rosette Seal -->
                            <div class="gold-seal-wrapper" title="Official SMART QI Certified Credential">
                                <svg class="gold-badge-svg" viewBox="0 0 100 100" width="86" height="86">
                                    <defs>
                                        <radialGradient id="goldGradient" cx="38%" cy="32%" r="68%">
                                            <stop offset="0%" stop-color="#fffbeb" />
                                            <stop offset="25%" stop-color="#fde047" />
                                            <stop offset="55%" stop-color="#d97706" />
                                            <stop offset="85%" stop-color="#92400e" />
                                            <stop offset="100%" stop-color="#713f12" />
                                        </radialGradient>
                                        <radialGradient id="innerGold" cx="50%" cy="50%" r="50%">
                                            <stop offset="0%" stop-color="#fef9c3" />
                                            <stop offset="65%" stop-color="#fbbf24" />
                                            <stop offset="100%" stop-color="#d97706" />
                                        </radialGradient>
                                        <filter id="sealShadow" x="-10%" y="-10%" width="125%" height="125%">
                                            <feDropShadow dx="0" dy="2.5" stdDeviation="2" flood-color="#713f12" flood-opacity="0.35"/>
                                        </filter>
                                    </defs>
                                    
                                    <!-- Authentic 36-teeth Serrated Fluted Seal Edge -->
                                    <path filter="url(#sealShadow)" fill="url(#goldGradient)" stroke="#78350f" stroke-width="0.75" d="
                                        M 50,2 
                                        L 53,6 L 58,4 L 60,9 L 66,8 L 67,13 L 73,13 L 73,19 L 79,20 L 78,26 L 83,28 L 81,34 L 86,37 L 83,42 L 87,47 L 83,51 L 86,56 L 81,60 L 83,65 L 77,68 L 78,74 L 72,76 L 72,82 L 66,83 L 64,88 L 58,88 L 56,93 L 50,92 L 44,93 L 42,88 L 36,88 L 34,83 L 28,82 L 28,76 L 22,74 L 23,68 L 17,65 L 19,60 L 14,56 L 17,51 L 13,47 L 17,42 L 14,37 L 19,34 L 17,28 L 22,26 L 21,20 L 27,19 L 27,13 L 33,13 L 34,8 L 40,9 L 42,4 L 47,6 Z
                                    " />
                                    
                                    <!-- Concentric Embossed Rings -->
                                    <circle cx="50" cy="50" r="39" fill="none" stroke="#78350f" stroke-width="1.2" />
                                    <circle cx="50" cy="50" r="36" fill="none" stroke="#fef08a" stroke-width="0.8" stroke-dasharray="1.5,1.5" />
                                    
                                    <!-- Inner Gold Core -->
                                    <circle cx="50" cy="50" r="33" fill="url(#innerGold)" stroke="#78350f" stroke-width="1" />
                                    <circle cx="50" cy="50" r="29" fill="none" stroke="#92400e" stroke-width="0.75" />
                                    
                                    <!-- Seal Header Text -->
                                    <text x="50" y="32" font-family="'Arial', sans-serif" font-size="6.8" font-weight="900" fill="#713f12" text-anchor="middle" letter-spacing="1">SMART QI</text>
                                    
                                    <!-- Center Graduation Cap Icon -->
                                    <g transform="translate(37, 36) scale(1.1)">
                                        <polygon points="12,2 22,7 12,12 2,7" fill="#0f172a" stroke="#78350f" stroke-width="0.5"/>
                                        <path d="M6,9.5 L6,14.5 C6,14.5 9,17.5 12,17.5 C15,17.5 18,14.5 18,14.5 L18,9.5" fill="#0f172a" stroke="#78350f" stroke-width="0.5"/>
                                        <path d="M20,8 L20,16 L21.5,17" fill="none" stroke="#b45309" stroke-width="0.9"/>
                                    </g>
                                    
                                    <!-- Seal Footer Text -->
                                    <text x="50" y="69" font-family="'Arial', sans-serif" font-size="5.6" font-weight="900" fill="#713f12" text-anchor="middle" letter-spacing="1.1">CERTIFIED</text>
                                    <text x="50" y="75" font-family="'Arial', sans-serif" font-size="4.2" font-weight="800" fill="#92400e" text-anchor="middle" letter-spacing="0.6">ASSESSMENT</text>
                                </svg>
                            </div>

                            <!-- Official SMART QI Brand Block -->
                            <div class="brand-text-block">
                                <div class="brand-line-primary">
                                    <span class="brand-main">SMART</span>
                                    <span class="brand-bold">QI</span>
                                </div>
                                <div class="brand-line-sub">ONLINE EXAMINATION SYSTEM</div>
                            </div>
                        </div>

                        <!-- Right: Clean Meta Detail Box WITH VERIFIED QR CODE -->
                        <div class="cert-meta-box">
                            <div class="cert-meta-inner-flex">
                                <table class="cert-meta-table">
                                    <tr>
                                        <td class="meta-lbl">Issued on:</td>
                                        <td class="meta-val"><?= $formattedDate ?></td>
                                    </tr>
                                    <tr>
                                        <td class="meta-lbl">Certificate number:</td>
                                        <td class="meta-val font-mono"><?= $certNumber ?></td>
                                    </tr>
                                    <tr>
                                        <td class="meta-lbl">Exam name:</td>
                                        <td class="meta-val font-bold"><?= $quizTitle ?></td>
                                    </tr>
                                </table>

                                <!-- FEATURE 3: SCANNABLE VERIFICATION QR CODE -->
                                <div class="cert-qr-container" title="Scan with camera to verify this certificate's authenticity online">
                                    <div id="certQrCanvas"></div>
                                    <img id="certQrFallback" class="cert-qr-img" src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&amp;margin=0&amp;data=<?= urlencode($verifyUrl) ?>" alt="QR Verification Code">
                                    <span class="cert-qr-caption">SCAN TO VERIFY</span>
                                </div>
                            </div>
                        </div>

                    </div> <!-- /.cert-bottom-row -->

                </div> <!-- /.cert-content-box -->
            </div> <!-- /.guilloche-border-inner -->
        </div> <!-- /.guilloche-border-outer -->

    </div> <!-- /.certificate-container-ref -->
</div> <!-- /.certificate-wrapper-ref -->

<script src="<?= BASE_URL ?>/js/qrcode.min.js"></script>
<script>
function copyVerifyLink() {
    navigator.clipboard.writeText('<?= $verifyUrl ?>').then(function() {
        alert('Verification link copied to clipboard:\n<?= $verifyUrl ?>');
    });
}

// Generate high-resolution local vector QR code
document.addEventListener('DOMContentLoaded', function() {
    var qrContainer = document.getElementById("certQrCanvas");
    if (qrContainer && typeof QRCode !== 'undefined') {
        try {
            new QRCode(qrContainer, {
                text: "<?= $verifyUrl ?>",
                width: 64,
                height: 64,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
            // Hide the remote fallback image once local Canvas renders
            var canvas = qrContainer.querySelector('canvas');
            var fallback = document.getElementById('certQrFallback');
            if (canvas && fallback) {
                fallback.style.display = 'none';
            }
        } catch (e) {
            console.warn("Local QR generation fallback to cloud API:", e);
        }
    }
});
</script>

<style>
/* =====================================================================
   REFERENCE-EXACT CERTIFICATE OF COMPLETION STYLES
   ===================================================================== */

.certificate-wrapper-ref {
    display: flex;
    justify-content: center;
    margin: 1.5rem auto 3.5rem;
    padding: 0 1rem;
    font-family: 'EB Garamond', 'Georgia', 'Times New Roman', serif;
}

.certificate-container-ref {
    width: 100%;
    max-width: 950px;
    background: #ffffff;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
    border-radius: 4px;
    overflow: hidden;
    position: relative;
}

/* 1. Outer Guilloche Security Lace Border */
.guilloche-border-outer {
    padding: 22px;
    background: repeating-linear-gradient(
        45deg,
        #1b5978,
        #1b5978 4px,
        #2b7ea6 4px,
        #2b7ea6 8px,
        #14435b 8px,
        #14435b 12px,
        #3b9ec8 12px,
        #3b9ec8 14px
    );
    box-shadow: inset 0 0 0 3px #0c2d3d, inset 0 0 16px rgba(0, 0, 0, 0.35);
    position: relative;
}

/* 2. Inner White Matting / Separation Border */
.guilloche-border-inner {
    padding: 12px;
    background: #ffffff;
    border: 3px solid #0d384c;
    box-shadow: inset 0 0 0 1.5px #256b8a;
}

/* 3. Certificate Parchment Content Canvas */
.cert-content-box {
    background: #ffffff;
    border: 1.5px solid #256b8a;
    padding: 3.5rem 3.5rem 2.5rem;
    text-align: center;
    position: relative;
    box-shadow: inset 0 0 0 1px #a4c7d7;
}

/* Corner Accents */
.corner-flourish {
    position: absolute;
    width: 26px;
    height: 26px;
    pointer-events: none;
}
.corner-tl { top: 8px; left: 8px; }
.corner-tr { top: 8px; right: 8px; }
.corner-bl { bottom: 8px; left: 8px; }
.corner-br { bottom: 8px; right: 8px; }

/* Gothic / Old English Header */
.cert-title-gothic {
    font-family: 'UnifrakturMaguntia', 'Old English Text MT', 'Cinzel', serif;
    font-size: 3.5rem;
    font-weight: 400;
    color: #111827;
    line-height: 1.05;
    margin-bottom: 0.9rem;
    letter-spacing: 0.02em;
    -webkit-font-smoothing: antialiased;
}

/* Subtitle */
.cert-subtitle-serif {
    font-family: 'EB Garamond', 'Georgia', serif;
    font-size: 1.55rem;
    font-weight: 500;
    color: #1f2937;
    margin-bottom: 1.25rem;
    letter-spacing: 0.02em;
}

/* Student Name Box */
.cert-student-name-box {
    margin: 1.1rem auto 1.4rem;
    display: inline-block;
}

.cert-student-name {
    font-family: 'EB Garamond', 'Georgia', serif;
    font-size: 1.95rem;
    font-style: italic;
    font-weight: 700;
    color: #0f172a;
    border-bottom: 1.8px solid #0f172a;
    padding: 0 1.5rem 0.25rem;
    letter-spacing: 0.04em;
    display: inline-block;
}

/* Statement Body */
.cert-body-statement {
    font-family: 'EB Garamond', 'Georgia', serif;
    font-size: 1.05rem;
    line-height: 1.5;
    color: #334155;
    margin: 0 auto 1.15rem;
    max-width: 680px;
    letter-spacing: 0.015em;
}

/* Topic Title (Terracotta / Rust Color) */
.cert-topic-title {
    font-family: 'EB Garamond', 'Georgia', serif;
    font-size: 1.9rem;
    font-weight: 600;
    color: #c85a32;
    margin-bottom: 2.2rem;
    letter-spacing: 0.02em;
}

/* Bottom Row Layout */
.cert-bottom-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-top: 1.25rem;
    padding-top: 0.75rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

/* Left: Rosette Seal & Brand Group */
.cert-brand-seal-group {
    display: flex;
    align-items: center;
    gap: 1.15rem;
}

.gold-seal-wrapper {
    flex-shrink: 0;
    cursor: default;
    transition: transform 0.25s ease;
}

.gold-seal-wrapper:hover {
    transform: scale(1.04);
}

.gold-badge-svg {
    display: block;
    filter: drop-shadow(0 4px 10px rgba(161, 98, 7, 0.28));
}

/* Official SMART QI Brand Text Block */
.brand-text-block {
    text-align: left;
}

.brand-line-primary {
    display: flex;
    align-items: baseline;
    font-family: 'Arial', 'Helvetica', sans-serif;
    line-height: 1;
}

.brand-main {
    font-size: 1.7rem;
    font-weight: 800;
    color: #1e6280;
    letter-spacing: 0.04em;
}

.brand-bold {
    font-size: 1.7rem;
    font-weight: 900;
    color: #0c394d;
    letter-spacing: 0.04em;
    margin-left: 4px;
}

.brand-line-sub {
    font-family: 'Arial', 'Helvetica', sans-serif;
    font-size: 0.65rem;
    font-weight: 800;
    color: #357694;
    letter-spacing: 0.16em;
    margin-top: 0.45rem;
    text-transform: uppercase;
}

/* Right: Meta Details Box with Scannable QR */
.cert-meta-box {
    border: 1px solid #71717a;
    padding: 0.55rem 0.75rem;
    background: #ffffff;
    min-width: 360px;
    box-sizing: border-box;
}

.cert-meta-inner-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.85rem;
}

.cert-meta-table {
    flex: 1;
    border-collapse: collapse;
    font-family: 'Arial', sans-serif;
    font-size: 0.72rem;
    color: #000000;
    line-height: 1.45;
}

.cert-meta-table tr td {
    padding: 1.5px 0;
    vertical-align: top;
}

.cert-meta-table .meta-lbl {
    font-weight: 700;
    width: 110px;
    color: #18181b;
    white-space: nowrap;
    padding-right: 0.5rem;
}

.cert-meta-table .meta-val {
    font-weight: 400;
    color: #18181b;
}

.cert-meta-table .meta-val.font-mono {
    font-family: 'Courier New', monospace;
    letter-spacing: 0.02em;
}

.cert-meta-table .meta-val.font-bold {
    font-weight: 600;
}

/* Feature 3: Scannable QR Code Styles */
.cert-qr-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 0.25rem 0.35rem;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    border-radius: 3px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}

.cert-qr-img,
#certQrCanvas canvas {
    width: 64px !important;
    height: 64px !important;
    display: block;
}

.cert-qr-caption {
    font-family: 'Arial', sans-serif;
    font-size: 0.52rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    color: #475569;
    margin-top: 3px;
    text-transform: uppercase;
}

/* Action Bar */
.cert-action-bar {
    max-width: 950px;
    margin: 0 auto 0.75rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
}

/* Verified Credential Banner */
.verified-credential-banner {
    max-width: 950px;
    margin: 0 auto 1.25rem;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    border-radius: var(--radius-lg);
    padding: 0.85rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.85rem;
    box-shadow: var(--shadow-sm);
}

.verified-badge-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #d1fae5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* =====================================================================
   PRINT OPTIMIZATION — Clean A4 Landscape Output
   ===================================================================== */
@media print {
    @page {
        size: A4 landscape;
        margin: 0.6cm;
    }

    body, html {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .no-print,
    nav,
    footer,
    .navbar,
    .site-footer,
    .cert-action-bar,
    .verified-credential-banner {
        display: none !important;
    }

    .certificate-wrapper-ref {
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
    }

    .certificate-container-ref {
        box-shadow: none !important;
        max-width: 100% !important;
        width: 100% !important;
    }

    .guilloche-border-outer {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .gold-badge-svg,
    .cert-qr-container,
    .cert-qr-img,
    #certQrCanvas canvas {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>
