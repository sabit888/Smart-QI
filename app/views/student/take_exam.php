<!-- =============================================================
     SMART QI Interactive Exam Console with AI Proctoring & Palette
     ============================================================= -->

<div class="exam-sticky-bar" id="examStickyBar">
    <div>
        <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.2rem; flex-wrap: wrap;">
            <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--text-primary); margin: 0;">
                <?= htmlspecialchars($quiz['title']) ?>
            </h2>
            <span class="badge badge-indigo" style="font-size: 0.75rem;">
                <?= htmlspecialchars($quiz['category'] ?? 'General') ?>
            </span>
            <!-- Live Proctoring Badge -->
            <span class="badge badge-proctor" id="proctorBadge" title="Automated proctoring monitors tab activity and window focus.">
                <span class="proctor-dot"></span>
                <span id="proctorStatusText">Proctoring Active (0/3)</span>
            </span>
        </div>
        <div style="font-size: 0.82rem; color: var(--text-muted); display: flex; gap: 0.85rem; flex-wrap: wrap; align-items: center;">
            <span>Pass Mark: <strong><?= (float)$quiz['pass_percentage'] ?>%</strong></span>
            <?php if ((float)($quiz['negative_marking'] ?? 0) > 0): ?>
                <span>•</span>
                <span class="badge badge-amber" style="font-size: 0.74rem; font-weight: 700; padding: 0.15rem 0.5rem;">
                    &#9888; Negative: -<?= number_format((float)$quiz['negative_marking'], 2) ?>
                </span>
            <?php endif; ?>
            <span>•</span>
            <span id="answeredCounterText">Answered: <strong>0</strong> of <?= count($questions) ?></span>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <!-- Fullscreen Button -->
        <button type="button" class="btn btn-outline btn-sm" id="fullscreenToggleBtn" onclick="toggleExamFullscreen()" title="Toggle full-screen examination mode">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/>
            </svg>
            <span id="fullscreenBtnText">Fullscreen</span>
        </button>

        <!-- Synchronized Countdown Timer -->
        <div class="timer-pill" id="timerPill">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            <span id="examTimer" data-duration-minutes="<?= (int)$quiz['duration_minutes'] ?>">--:--</span>
        </div>
    </div>
</div>

<!-- Progress Bar -->
<div class="progress-bar-container">
    <div class="progress-bar-fill" id="examProgressBar"></div>
</div>

<!-- Main Form -->
<form id="quizExamForm" method="POST" action="<?= BASE_URL ?>/api/quiz/submit" onsubmit="event.preventDefault(); return false;" data-quiz-id="<?= (int)$quiz['id'] ?>" data-csrf-token="<?= htmlspecialchars(Session::getCsrfToken()) ?>" data-api-url="<?= BASE_URL ?>/api/quiz/submit" style="margin-top: 1.5rem;">
    <input type="hidden" name="quiz_id" value="<?= (int)$quiz['id'] ?>">
    <input type="hidden" name="id" value="<?= (int)$quiz['id'] ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">

    <div class="exam-layout">
        <!-- Main Questions Panel -->
        <div class="exam-main-panel no-select">
            <?php $totalQ = count($questions); $qIndex = 1; foreach ($questions as $q): ?>
                <div class="question-card" id="q-card-<?= $qIndex ?>" data-q-index="<?= $qIndex ?>" data-q-id="<?= $q['id'] ?>">
                    <div class="question-card-header">
                        <div style="display: flex; align-items: center; gap: 0.65rem;">
                            <span class="question-number-badge" id="q-badge-<?= $qIndex ?>">Question <?= $qIndex ?> of <?= $totalQ ?></span>
                            <span class="badge badge-indigo" style="font-size: 0.72rem;"><?= (int)$q['marks'] ?> Mark<?= $q['marks'] > 1 ? 's' : '' ?></span>
                        </div>
                        
                        <div style="display: flex; gap: 0.45rem;">
                            <button type="button" class="btn btn-outline btn-sm flag-review-btn" id="flag-btn-<?= $qIndex ?>" onclick="toggleFlag(<?= $qIndex ?>)">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-1px; margin-right:3px;">
                                    <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/>
                                    <line x1="4" y1="22" x2="4" y2="15"/>
                                </svg>
                                <span class="flag-text">Mark for Review</span>
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="clearQuestionAnswer(<?= $qIndex ?>, <?= $q['id'] ?>)">
                                Clear
                            </button>
                        </div>
                    </div>

                    <div class="question-prompt">
                        <?= htmlspecialchars($q['question_text']) ?>
                    </div>

                    <div class="options-container" style="margin-top: 1.25rem;">
                        <label class="option-box" onclick="selectOption(this, <?= $qIndex ?>)">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="A">
                            <span class="option-letter-badge">A</span>
                            <span class="option-text"><?= htmlspecialchars($q['option_a']) ?></span>
                        </label>
                        <label class="option-box" onclick="selectOption(this, <?= $qIndex ?>)">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="B">
                            <span class="option-letter-badge">B</span>
                            <span class="option-text"><?= htmlspecialchars($q['option_b']) ?></span>
                        </label>
                        <label class="option-box" onclick="selectOption(this, <?= $qIndex ?>)">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="C">
                            <span class="option-letter-badge">C</span>
                            <span class="option-text"><?= htmlspecialchars($q['option_c']) ?></span>
                        </label>
                        <label class="option-box" onclick="selectOption(this, <?= $qIndex ?>)">
                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="D">
                            <span class="option-letter-badge">D</span>
                            <span class="option-text"><?= htmlspecialchars($q['option_d']) ?></span>
                        </label>
                    </div>

                    <!-- Question Navigation Footer -->
                    <div class="question-nav-footer">
                        <?php if ($qIndex > 1): ?>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="scrollToQuestion(<?= $qIndex - 1 ?>)">
                                &larr; Previous Question
                            </button>
                        <?php else: ?>
                            <div></div>
                        <?php endif; ?>

                        <?php if ($qIndex < $totalQ): ?>
                            <button type="button" class="btn btn-outline btn-sm" onclick="scrollToQuestion(<?= $qIndex + 1 ?>)">
                                Next Question &rarr;
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-primary btn-sm" onclick="triggerExamSubmit()">
                                Complete &amp; Submit &rarr;
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php $qIndex++; endforeach; ?>

            <!-- Final Submission Confirmation Card -->
            <div style="background: #ffffff; padding: 2rem; border-radius: var(--radius-lg); border: 1px solid var(--surface-border); text-align: center; box-shadow: var(--shadow-sm); margin-top: 1rem;">
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">
                    Ready to complete your examination?
                </h3>
                <p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1.5rem;">
                    Please review your question palette to ensure all desired questions are answered. Once submitted, your score and detailed performance scorecard will be generated immediately.
                </p>
                <button type="button" id="submitExamBtn" class="btn btn-primary btn-lg" style="min-width: 280px;" onclick="triggerExamSubmit()">
                    Submit Examination
                </button>
            </div>
        </div>

        <!-- Sticky Sidebar: Advanced Interactive Question Palette -->
        <aside class="exam-sidebar-card">
            <h3 style="font-size: 1.1rem; font-weight: 800; color: var(--text-primary); display: flex; justify-content: space-between; align-items: center; margin: 0 0 0.5rem 0;">
                <span>Question Palette</span>
                <span class="palette-ratio-badge" id="sidebarAnsweredRatio">0/<?= $totalQ ?></span>
            </h3>

            <!-- Palette Summary Counter Cards -->
            <div class="palette-stats-grid">
                <div class="palette-stat-box stat-answered">
                    <span class="stat-num" id="statAnsweredCount">0</span>
                    <span class="stat-lbl">Answered</span>
                </div>
                <div class="palette-stat-box stat-unanswered">
                    <span class="stat-num" id="statUnansweredCount"><?= $totalQ ?></span>
                    <span class="stat-lbl">Unanswered</span>
                </div>
                <div class="palette-stat-box stat-flagged">
                    <span class="stat-num" id="statFlaggedCount">0</span>
                    <span class="stat-lbl">Review</span>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="palette-filter-tabs">
                <button type="button" class="palette-tab active" onclick="filterPalette('all', this)">All</button>
                <button type="button" class="palette-tab" onclick="filterPalette('answered', this)">Answered</button>
                <button type="button" class="palette-tab" onclick="filterPalette('unanswered', this)">Unanswered</button>
                <button type="button" class="palette-tab" onclick="filterPalette('flagged', this)">Flagged</button>
            </div>

            <!-- Interactive Palette Grid -->
            <div class="palette-grid" id="questionPaletteGrid">
                <?php for ($i = 1; $i <= $totalQ; $i++): ?>
                    <button type="button" class="palette-btn" id="palette-btn-<?= $i ?>" onclick="scrollToQuestion(<?= $i ?>)" title="Jump to Question <?= $i ?>">
                        <?= $i ?>
                    </button>
                <?php endfor; ?>
            </div>

            <!-- Palette Status Legend -->
            <div class="palette-legend">
                <div class="legend-item">
                    <span class="legend-dot" style="background: #10b981;"></span>
                    <span>Answered</span>
                </div>
                <div class="legend-item">
                    <span class="legend-dot" style="background: #f59e0b;"></span>
                    <span>Marked for Review</span>
                </div>
                <div class="legend-item">
                    <span class="legend-dot" style="background: #7c3aed;"></span>
                    <span>Answered &amp; Marked for Review</span>
                </div>
                <div class="legend-item">
                    <span class="legend-dot" style="background: #ffffff; border: 1px solid var(--surface-border);"></span>
                    <span>Not Answered Yet</span>
                </div>
            </div>

            <!-- Quick Submit Action -->
            <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--surface-border-subtle);">
                <button type="button" class="btn btn-success" style="width: 100%; font-weight: 700;" onclick="triggerExamSubmit()">
                    Submit Exam (Quick)
                </button>
            </div>
        </aside>
    </div>
</form>

<!-- =============================================================
     FEATURE 1: PROCTORING VIOLATION WARNING MODAL
     ============================================================= -->
<div id="proctorWarningModal" class="modal proctor-modal">
    <div class="modal-content proctor-modal-content">
        <div class="proctor-modal-header">
            <div class="proctor-warning-icon">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <h3 style="font-size: 1.35rem; font-weight: 900; color: #b91c1c; margin: 0.6rem 0 0.25rem 0;">
                PROCTORING SECURITY VIOLATION
            </h3>
            <div class="proctor-counter-badge" id="proctorViolationBadge">
                Violation <span id="violationCountDisplay">1</span> of 3
            </div>
        </div>

        <div class="modal-body" style="padding: 1.25rem 1.75rem 1.75rem;">
            <p style="font-size: 0.95rem; color: #475569; line-height: 1.55; margin-bottom: 1rem;" id="proctorWarningText">
                You have navigated away from the active examination window or switched tabs. Leaving the examination tab is strictly prohibited under SMART QI exam integrity guidelines.
            </p>
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-md); padding: 0.85rem; font-size: 0.85rem; color: #991b1b; line-height: 1.45; text-align: left;">
                <strong>&#9888; Important Notice:</strong> Accumulating <strong>3 violations</strong> will trigger immediate disqualification and your exam will be automatically submitted with your current progress.
            </div>

            <div style="margin-top: 1.5rem;">
                <button type="button" class="btn btn-primary btn-lg" style="width: 100%; background: #b91c1c; border-color: #991b1b;" onclick="dismissProctorWarning()">
                    I Understand &amp; Resume Exam
                </button>
            </div>
        </div>
    </div>
</div>

<!-- =============================================================
     SUBMISSION FEEDBACK MODAL
     ============================================================= -->
<div id="examResultModal" class="modal">
    <div class="modal-content" style="max-width: 480px; text-align: center;">
        <div class="modal-body" style="padding: 2.75rem 2rem;">
            <div id="modalSpinnerWrapper" style="display: flex; justify-content: center; margin-bottom: 1.25rem;">
                <div id="modalSpinner" class="spinner-container">
                    <svg class="spin-animation" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                    </svg>
                </div>
            </div>
            <h3 id="modalTitle" style="font-size: 1.4rem; font-weight: 800; margin-bottom: 0.5rem;">Grading Examination...</h3>
            <p id="modalMessage" style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.5;">Please wait while your answers are being evaluated and recorded.</p>
            <div id="modalActions" style="margin-top: 1.75rem; display: none;">
                <a id="modalRedirectLink" href="#" class="btn btn-primary btn-lg" style="width: 100%;">
                    View Scorecard &amp; Analysis &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Proctor Security Floating Toast -->
<div id="proctorToast" class="proctor-toast">
    <span id="proctorToastMsg">Security Alert: Action not permitted during examination.</span>
</div>

<!-- Styles for Proctoring, Palette, and Modals -->
<style>
/* Security & Selection */
.no-select {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

/* Proctoring Badge */
.badge-proctor {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    padding: 0.2rem 0.65rem;
    font-size: 0.74rem;
    font-weight: 700;
    border-radius: var(--radius-full);
}
.badge-proctor.warning {
    background: #fffbeb;
    color: #b45309;
    border-color: #fde68a;
}
.badge-proctor.danger {
    background: #fef2f2;
    color: #b91c1c;
    border-color: #fecaca;
    animation: pulse 1s infinite;
}
.proctor-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
}
.badge-proctor.warning .proctor-dot { background: #f59e0b; }
.badge-proctor.danger .proctor-dot { background: #ef4444; }

/* Question Nav Footer */
.question-nav-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1.5rem;
    padding-top: 1.15rem;
    border-top: 1px solid var(--surface-border-subtle);
}

/* Palette Ratio Badge */
.palette-ratio-badge {
    background: #eef2ff;
    color: #4f46e5;
    font-size: 0.8rem;
    font-weight: 800;
    padding: 0.2rem 0.65rem;
    border-radius: var(--radius-full);
}

/* Palette Summary Stats Grid */
.palette-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.5rem;
    margin-bottom: 0.85rem;
}
.palette-stat-box {
    padding: 0.55rem 0.35rem;
    border-radius: var(--radius-md);
    text-align: center;
    border: 1px solid var(--surface-border);
}
.palette-stat-box .stat-num {
    display: block;
    font-size: 1.15rem;
    font-weight: 800;
    line-height: 1;
}
.palette-stat-box .stat-lbl {
    font-size: 0.68rem;
    font-weight: 600;
    text-transform: uppercase;
    color: var(--text-muted);
}
.stat-answered { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
.stat-unanswered { background: #f8fafc; border-color: #e2e8f0; color: #475569; }
.stat-flagged { background: #fffbeb; border-color: #fde68a; color: #92400e; }

/* Palette Filter Tabs */
.palette-filter-tabs {
    display: flex;
    gap: 0.25rem;
    background: #f1f5f9;
    padding: 0.25rem;
    border-radius: var(--radius-md);
    margin-bottom: 0.85rem;
}
.palette-tab {
    flex: 1;
    background: transparent;
    border: none;
    padding: 0.35rem 0.2rem;
    font-size: 0.72rem;
    font-weight: 700;
    color: #64748b;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: all 0.2s ease;
}
.palette-tab.active {
    background: #ffffff;
    color: var(--primary);
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
}

/* Palette Button Advanced States */
.palette-btn.flagged {
    background: #f59e0b !important;
    color: #ffffff !important;
    border-color: #f59e0b !important;
}
.palette-btn.answered {
    background: #10b981 !important;
    color: #ffffff !important;
    border-color: #10b981 !important;
}
.palette-btn.answered.flagged {
    background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%) !important;
    color: #ffffff !important;
    border-color: #7c3aed !important;
    box-shadow: 0 2px 4px rgba(124, 58, 237, 0.25);
}
.palette-btn.active-current {
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.45) !important;
    font-weight: 900;
}
.palette-btn.hidden-by-filter {
    display: none !important;
}

/* Proctor Warning Modal */
.proctor-modal {
    background: rgba(15, 23, 42, 0.85) !important;
    backdrop-filter: blur(8px);
}
.proctor-modal-content {
    max-width: 500px;
    border: 2px solid #ef4444;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(239, 68, 68, 0.35);
    text-align: center;
}
.proctor-modal-header {
    background: #fef2f2;
    padding: 1.75rem 1.5rem 1.25rem;
    border-bottom: 1px solid #fee2e2;
}
.proctor-warning-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #fee2e2;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    animation: shake 0.5s ease-in-out;
}
.proctor-counter-badge {
    display: inline-block;
    margin-top: 0.5rem;
    background: #b91c1c;
    color: #ffffff;
    font-weight: 800;
    font-size: 0.82rem;
    padding: 0.25rem 0.85rem;
    border-radius: var(--radius-full);
    letter-spacing: 0.5px;
}
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-6px); }
    40%, 80% { transform: translateX(6px); }
}

/* Floating Proctor Toast */
.proctor-toast {
    position: fixed;
    bottom: 24px;
    right: 24px;
    background: #1e293b;
    color: #f8fafc;
    padding: 0.75rem 1.25rem;
    border-radius: var(--radius-md);
    font-size: 0.85rem;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    border-left: 4px solid #ef4444;
    transform: translateY(100px);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 9999;
    pointer-events: none;
}
.proctor-toast.active {
    transform: translateY(0);
    opacity: 1;
}

/* Spinner Animation */
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.spin-animation {
    animation: spin 0.9s linear infinite;
}
.spinner-container {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #eef2ff;
}
</style>

<script src="<?= BASE_URL ?>/js/exam.js"></script>
