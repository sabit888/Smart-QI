/**
 * SMART QI - Interactive Exam Console, AI Proctoring & Question Palette Engine
 * Features:
 *  1. Anti-Cheating & AI Proctoring (Tab switch detection, blur detection, max 3 violations auto-submit, anti-copy, anti-paste, right-click block, fullscreen mode)
 *  2. Advanced Question Palette & Mark for Review (Answered, Unanswered, Flagged, Answered & Flagged, quick filters, stat counters, next/prev navigation)
 *  3. Synchronized Timer (Anti-refresh exploit protection) & Asynchronous Submission
 */

let totalQuestions = 0;
const answeredQuestions = new Set();
const flaggedQuestions = new Set();
let isSubmitting = false;
let currentQuestionIndex = 1;
let proctorViolations = 0;
const MAX_PROCTOR_VIOLATIONS = 3;
let lastBlurTime = 0;

document.addEventListener('DOMContentLoaded', () => {
    const examForm = document.getElementById('quizExamForm');
    const timerDisplay = document.getElementById('examTimer');
    const timerPill = document.getElementById('timerPill');
    const submitBtn = document.getElementById('submitExamBtn');

    if (!examForm || !timerDisplay) return;

    totalQuestions = document.querySelectorAll('.question-card').length;
    const durationMinutes = parseInt(timerDisplay.getAttribute('data-duration-minutes'), 10) || 10;
    const quizId = examForm.getAttribute('data-quiz-id');
    const apiUrl = examForm.getAttribute('data-api-url');
    const csrfToken = examForm.getAttribute('data-csrf-token') || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const storageKeyEndTime = 'exam_end_time_' + quizId;
    const storageKeyStartTime = 'exam_start_time_' + quizId;
    const storageKeyAnswers = 'exam_answers_' + quizId;
    const storageKeyFlags = 'exam_flags_' + quizId;
    const storageKeyViolations = 'exam_violations_' + quizId;

    // Restore proctoring violation count
    try {
        const savedViolations = parseInt(sessionStorage.getItem(storageKeyViolations) || '0', 10);
        if (!isNaN(savedViolations) && savedViolations > 0) {
            proctorViolations = Math.min(savedViolations, MAX_PROCTOR_VIOLATIONS);
            updateProctorBadge();
        }
    } catch (e) {}

    // Restore or initialize timer
    const now = Date.now();
    let storedEndTime = localStorage.getItem(storageKeyEndTime);
    let storedStartTime = localStorage.getItem(storageKeyStartTime);

    // If stored end time is in the past, wipe stale cache for a fresh attempt
    if (storedEndTime) {
        const parsedEnd = parseInt(storedEndTime, 10);
        if (isNaN(parsedEnd) || parsedEnd <= now) {
            localStorage.removeItem(storageKeyStartTime);
            localStorage.removeItem(storageKeyEndTime);
            localStorage.removeItem(storageKeyAnswers);
            localStorage.removeItem(storageKeyFlags);
            sessionStorage.removeItem(storageKeyViolations);
            storedEndTime = null;
            storedStartTime = null;
        }
    }

    let endTime;
    let startTime;

    if (!storedEndTime || isNaN(parseInt(storedEndTime, 10))) {
        startTime = now;
        endTime = now + (durationMinutes * 60 * 1000);
        localStorage.setItem(storageKeyStartTime, startTime.toString());
        localStorage.setItem(storageKeyEndTime, endTime.toString());
    } else {
        endTime = parseInt(storedEndTime, 10);
        startTime = storedStartTime ? parseInt(storedStartTime, 10) : (endTime - durationMinutes * 60 * 1000);
    }

    let remainingSeconds = Math.max(0, Math.round((endTime - Date.now()) / 1000));
    let secondsSpent = Math.max(0, Math.round((Date.now() - startTime) / 1000));

    function formatTime(seconds) {
        const safeSec = Math.max(0, seconds);
        const m = Math.floor(safeSec / 60).toString().padStart(2, '0');
        const s = (safeSec % 60).toString().padStart(2, '0');
        return `${m}:${s}`;
    }

    timerDisplay.textContent = formatTime(remainingSeconds);

    // Restore cached answers from localStorage
    try {
        const savedAnswersRaw = localStorage.getItem(storageKeyAnswers);
        if (savedAnswersRaw) {
            const savedAnswers = JSON.parse(savedAnswersRaw);
            for (const [qId, optVal] of Object.entries(savedAnswers)) {
                const radio = examForm.querySelector(`input[name="answers[${qId}]"][value="${optVal}"]`);
                if (radio) {
                    radio.checked = true;
                    const card = radio.closest('.question-card');
                    if (card) {
                        const box = radio.closest('.option-box');
                        if (box) box.classList.add('selected');
                        const qIndex = parseInt(card.getAttribute('data-q-index'), 10);
                        if (qIndex) answeredQuestions.add(qIndex);
                    }
                }
            }
        }

        const savedFlagsRaw = localStorage.getItem(storageKeyFlags);
        if (savedFlagsRaw) {
            const savedFlags = JSON.parse(savedFlagsRaw);
            savedFlags.forEach(idx => {
                flaggedQuestions.add(idx);
                const card = document.getElementById(`q-card-${idx}`);
                if (card) {
                    const flagBtn = card.querySelector('.flag-review-btn');
                    const flagText = flagBtn ? flagBtn.querySelector('.flag-text') : null;
                    if (flagText) flagText.textContent = 'Flagged for Review';
                    if (flagBtn) {
                        flagBtn.classList.remove('btn-outline');
                        flagBtn.classList.add('btn-warning');
                        flagBtn.style.color = '#92400e';
                        flagBtn.style.borderColor = '#f59e0b';
                        flagBtn.style.background = '#fef3c7';
                    }
                }
            });
        }
    } catch (e) {
        console.error('Error restoring cached quiz answers:', e);
    }

    // Refresh question palette and counters
    updateAllPaletteState();

    // =========================================================================
    // FEATURE 1: ANTI-CHEATING & PROCTORING LISTENERS
    // =========================================================================

    // 1. Tab visibility change & blur detection
    document.addEventListener('visibilitychange', () => {
        if (document.hidden && !isSubmitting) {
            handleProctorViolation("Tab switch or minimize detected");
        }
    });

    window.addEventListener('blur', () => {
        const currentTime = Date.now();
        // Debounce to prevent double trigger when switching tab
        if (currentTime - lastBlurTime > 1500 && !isSubmitting) {
            lastBlurTime = currentTime;
            handleProctorViolation("Window focus lost (switched to another application)");
        }
    });

    // 2. Disable Right Click
    document.addEventListener('contextmenu', (e) => {
        if (e.target.closest('#quizExamForm') || e.target.closest('.exam-sticky-bar')) {
            e.preventDefault();
            showProctorToast("Right-click is disabled during the examination for security.");
            return false;
        }
    });

    // 3. Disable Copy, Cut, Paste
    ['copy', 'cut', 'paste'].forEach(eventName => {
        document.addEventListener(eventName, (e) => {
            if (e.target.closest('#quizExamForm') || e.target.closest('.exam-sticky-bar')) {
                e.preventDefault();
                showProctorToast(`Clipboard action (${eventName.toUpperCase()}) is disabled during the exam.`);
                return false;
            }
        });
    });

    // 4. Block Developer Tools & Common Cheating Key Combinations
    document.addEventListener('keydown', (e) => {
        const key = e.key.toUpperCase();
        // F12
        if (e.key === 'F12') {
            e.preventDefault();
            showProctorToast("Developer tools inspection is disabled.");
            return false;
        }
        // Ctrl+Shift+I / Ctrl+Shift+J / Ctrl+Shift+C
        if (e.ctrlKey && e.shiftKey && (key === 'I' || key === 'J' || key === 'C')) {
            e.preventDefault();
            showProctorToast("Developer console shortcut is blocked.");
            return false;
        }
        // Ctrl+U (View Source)
        if (e.ctrlKey && key === 'U') {
            e.preventDefault();
            showProctorToast("Viewing page source is blocked.");
            return false;
        }
        // Ctrl+C, Ctrl+V, Ctrl+P (Copy / Paste / Print)
        if (e.ctrlKey && (key === 'C' || key === 'V' || key === 'P')) {
            e.preventDefault();
            showProctorToast("Print / Clipboard shortcuts are disabled.");
            return false;
        }
    });

    // Proctor violation handler
    function handleProctorViolation(reason) {
        if (isSubmitting) return;

        proctorViolations++;
        try {
            sessionStorage.setItem(storageKeyViolations, proctorViolations.toString());
        } catch (e) {}

        updateProctorBadge();

        const modal = document.getElementById('proctorWarningModal');
        const countDisplay = document.getElementById('violationCountDisplay');
        const warningText = document.getElementById('proctorWarningText');

        if (countDisplay) countDisplay.textContent = proctorViolations;
        if (warningText) {
            warningText.innerHTML = `<strong>Reason:</strong> ${reason}.<br>You have switched away from the active examination window. Leaving the examination tab is strictly prohibited under SMART QI exam integrity guidelines.`;
        }

        if (modal) {
            modal.classList.add('active');
        }

        // If violations reach or exceed MAX, force immediate auto-submission
        if (proctorViolations >= MAX_PROCTOR_VIOLATIONS) {
            setTimeout(() => {
                alert(`Maximum proctoring violations (${MAX_PROCTOR_VIOLATIONS}/${MAX_PROCTOR_VIOLATIONS}) exceeded. Your examination is being terminated and submitted automatically.`);
                submitExamAnswers(true, true);
            }, 500);
        }
    }

    // Expose dismiss function
    window.dismissProctorWarning = function() {
        const modal = document.getElementById('proctorWarningModal');
        if (modal) modal.classList.remove('active');
        // Re-focus exam
        window.focus();
    };

    function updateProctorBadge() {
        const badge = document.getElementById('proctorBadge');
        const text = document.getElementById('proctorStatusText');
        if (!badge || !text) return;

        text.textContent = `Proctoring Active (${proctorViolations}/${MAX_PROCTOR_VIOLATIONS})`;

        if (proctorViolations === 0) {
            badge.className = 'badge badge-proctor';
        } else if (proctorViolations === 1) {
            badge.className = 'badge badge-proctor warning';
        } else {
            badge.className = 'badge badge-proctor danger';
        }
    }

    // =========================================================================
    // EXAM SUBMISSION & TIMER INTERVAL
    // =========================================================================

    // Live countdown timer interval
    const countdownInterval = setInterval(() => {
        if (isSubmitting) {
            clearInterval(countdownInterval);
            return;
        }

        const currentTime = Date.now();
        remainingSeconds = Math.round((endTime - currentTime) / 1000);
        secondsSpent = Math.max(0, Math.round((currentTime - startTime) / 1000));

        timerDisplay.textContent = formatTime(remainingSeconds);

        // Warning state when under 60 seconds
        if (remainingSeconds <= 60 && !timerPill.classList.contains('urgent')) {
            timerPill.classList.add('urgent');
        }

        // Auto-submit when time expires
        if (remainingSeconds <= 0) {
            clearInterval(countdownInterval);
            timerDisplay.textContent = "00:00";
            alert("Examination time has expired. Your answers are being submitted automatically.");
            submitExamAnswers(true, false);
        }
    }, 1000);

    // Global triggers
    window.triggerExamSubmit = function() {
        if (isSubmitting) return;
        const unansweredCount = totalQuestions - answeredQuestions.size;
        let confirmMsg = "Are you sure you want to finish and submit your examination?";
        if (unansweredCount > 0) {
            confirmMsg = `You currently have ${unansweredCount} unanswered question(s) out of ${totalQuestions}.\n\nAre you sure you want to submit?`;
        }

        if (confirm(confirmMsg)) {
            submitExamAnswers(false, false);
        }
    };

    /**
     * Submit Answers via Fetch API
     */
    async function submitExamAnswers(isAutoSubmit, isProctorViolation = false) {
        if (isSubmitting) return;
        isSubmitting = true;
        clearInterval(countdownInterval);

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting your examination...';
        }

        // Collect answers
        const formData = new FormData(examForm);
        const answers = {};
        for (const [key, value] of formData.entries()) {
            const match = key.match(/answers\[(\d+)\]/);
            if (match) {
                answers[parseInt(match[1], 10)] = value;
            }
        }

        const payload = {
            quiz_id: parseInt(quizId, 10),
            answers: answers,
            time_taken: secondsSpent,
            auto_submitted: isAutoSubmit,
            proctor_violations: proctorViolations,
            proctor_terminated: isProctorViolation,
            csrf_token: csrfToken
        };

        // Open feedback modal
        const modal = document.getElementById('examResultModal');
        const modalSpinner = document.getElementById('modalSpinner');
        const modalTitle = document.getElementById('modalTitle');
        const modalMsg = document.getElementById('modalMessage');
        const modalActions = document.getElementById('modalActions');
        const modalRedirect = document.getElementById('modalRedirectLink');

        if (modal) modal.classList.add('active');

        try {
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (response.ok && data.success) {
                // Clear localStorage for this quiz attempt upon success
                try {
                    localStorage.removeItem(storageKeyEndTime);
                    localStorage.removeItem(storageKeyStartTime);
                    localStorage.removeItem(storageKeyAnswers);
                    localStorage.removeItem(storageKeyFlags);
                    sessionStorage.removeItem(storageKeyViolations);
                } catch (e) {}

                if (modalSpinner) {
                    modalSpinner.innerHTML = data.status === 'Passed'
                        ? `<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`
                        : `<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`;
                }
                if (modalTitle) modalTitle.textContent = `Examination ${data.status}`;
                if (modalMsg) {
                    modalMsg.innerHTML = `You scored <strong>${data.score_percentage}%</strong> (${data.correct_answers} of ${data.total_questions} correct) in <strong>${formatTime(secondsSpent)}</strong>.` +
                        (isProctorViolation ? `<br><span style="color:#ef4444; font-size:0.85rem; font-weight:700;">Note: Exam was auto-terminated due to tab-switch violations.</span>` : '');
                }
                if (modalActions && modalRedirect) {
                    modalRedirect.href = data.redirect_url;
                    modalActions.style.display = 'block';
                }

                // Smooth redirection
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                }, 1600);

            } else {
                throw new Error(data.message || 'Submission failed on server.');
            }
        } catch (error) {
            if (modalSpinner) {
                modalSpinner.innerHTML = `<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>`;
            }
            if (modalTitle) modalTitle.textContent = 'Submission Failed';
            if (modalMsg) modalMsg.textContent = error.message || 'Unable to communicate with the grading API.';
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Retry Submission';
            }
            isSubmitting = false;
        }
    }
});

// =========================================================================
// FEATURE 1: FULLSCREEN TOGGLE & TOAST HELPER
// =========================================================================

function toggleExamFullscreen() {
    const btnText = document.getElementById('fullscreenBtnText');
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().then(() => {
            if (btnText) btnText.textContent = 'Exit Fullscreen';
            showProctorToast("Entered full-screen proctored examination mode.");
        }).catch(err => {
            showProctorToast("Could not enter full-screen mode: " + err.message);
        });
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen().then(() => {
                if (btnText) btnText.textContent = 'Fullscreen';
            });
        }
    }
}

let toastTimeout = null;
function showProctorToast(message) {
    const toast = document.getElementById('proctorToast');
    const toastMsg = document.getElementById('proctorToastMsg');
    if (!toast || !toastMsg) return;

    toastMsg.textContent = message;
    toast.classList.add('active');

    if (toastTimeout) clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        toast.classList.remove('active');
    }, 3200);
}

// =========================================================================
// FEATURE 2: QUESTION PALETTE, MARK FOR REVIEW & NAVIGATION
// =========================================================================

/**
 * Handle Option Selection
 */
function selectOption(labelEl, qIndex) {
    const card = labelEl.closest('.question-card');
    if (!card) return;

    // Deselect sibling options
    card.querySelectorAll('.option-box').forEach(box => box.classList.remove('selected'));
    
    // Select this option
    labelEl.classList.add('selected');
    const radio = labelEl.querySelector('input[type="radio"]');
    if (radio) {
        radio.checked = true;

        // Persist to localStorage
        const qId = card.getAttribute('data-q-id');
        const examForm = document.getElementById('quizExamForm');
        const quizId = examForm ? examForm.getAttribute('data-quiz-id') : null;
        if (quizId && qId) {
            try {
                const key = 'exam_answers_' + quizId;
                const saved = JSON.parse(localStorage.getItem(key) || '{}');
                saved[qId] = radio.value;
                localStorage.setItem(key, JSON.stringify(saved));
            } catch (e) {}
        }
    }

    // Track answered state
    answeredQuestions.add(qIndex);
    updateAllPaletteState();
}

/**
 * Clear Answer
 */
function clearQuestionAnswer(qIndex, qId) {
    const card = document.getElementById(`q-card-${qIndex}`);
    if (!card) return;

    card.querySelectorAll('input[type="radio"]').forEach(r => r.checked = false);
    card.querySelectorAll('.option-box').forEach(box => box.classList.remove('selected'));

    const examForm = document.getElementById('quizExamForm');
    const quizId = examForm ? examForm.getAttribute('data-quiz-id') : null;
    if (quizId && qId) {
        try {
            const key = 'exam_answers_' + quizId;
            const saved = JSON.parse(localStorage.getItem(key) || '{}');
            delete saved[qId];
            localStorage.setItem(key, JSON.stringify(saved));
        } catch (e) {}
    }

    answeredQuestions.delete(qIndex);
    updateAllPaletteState();
}

/**
 * Toggle Mark for Review
 */
function toggleFlag(qIndex) {
    const card = document.getElementById(`q-card-${qIndex}`);
    const flagBtn = card ? card.querySelector('.flag-review-btn') : null;
    const flagText = flagBtn ? flagBtn.querySelector('.flag-text') : null;
    const examForm = document.getElementById('quizExamForm');
    const quizId = examForm ? examForm.getAttribute('data-quiz-id') : null;

    if (flaggedQuestions.has(qIndex)) {
        flaggedQuestions.delete(qIndex);
        if (flagText) flagText.textContent = 'Mark for Review';
        if (flagBtn) {
            flagBtn.classList.remove('btn-warning');
            flagBtn.classList.add('btn-outline');
            flagBtn.style.color = '';
            flagBtn.style.borderColor = '';
            flagBtn.style.background = '';
        }
    } else {
        flaggedQuestions.add(qIndex);
        if (flagText) flagText.textContent = 'Flagged for Review';
        if (flagBtn) {
            flagBtn.classList.remove('btn-outline');
            flagBtn.classList.add('btn-warning');
            flagBtn.style.color = '#92400e';
            flagBtn.style.borderColor = '#f59e0b';
            flagBtn.style.background = '#fef3c7';
        }
    }

    if (quizId) {
        try {
            const key = 'exam_flags_' + quizId;
            localStorage.setItem(key, JSON.stringify(Array.from(flaggedQuestions)));
        } catch (e) {}
    }

    updateAllPaletteState();
}

/**
 * Update Progress Bar, Counters & Question Palette Grid
 */
function updateAllPaletteState() {
    const answeredCount = answeredQuestions.size;
    const flaggedCount = flaggedQuestions.size;
    const unansweredCount = Math.max(0, totalQuestions - answeredCount);

    // Update summary stat boxes
    const elAnswered = document.getElementById('statAnsweredCount');
    const elUnanswered = document.getElementById('statUnansweredCount');
    const elFlagged = document.getElementById('statFlaggedCount');
    const elRatio = document.getElementById('sidebarAnsweredRatio');
    const elCounterText = document.getElementById('answeredCounterText');

    if (elAnswered) elAnswered.textContent = answeredCount;
    if (elUnanswered) elUnanswered.textContent = unansweredCount;
    if (elFlagged) elFlagged.textContent = flaggedCount;
    if (elRatio) elRatio.textContent = `${answeredCount}/${totalQuestions}`;
    if (elCounterText) elCounterText.innerHTML = `Answered: <strong>${answeredCount}</strong> of ${totalQuestions}`;

    // Update Progress Bar
    const ratio = totalQuestions > 0 ? (answeredCount / totalQuestions) * 100 : 0;
    const progressBar = document.getElementById('examProgressBar');
    if (progressBar) {
        progressBar.style.width = `${ratio}%`;
    }

    // Update each palette button
    for (let i = 1; i <= totalQuestions; i++) {
        const btn = document.getElementById(`palette-btn-${i}`);
        if (!btn) continue;

        const isAnswered = answeredQuestions.has(i);
        const isFlagged = flaggedQuestions.has(i);
        const isCurrent = (i === currentQuestionIndex);

        let cls = 'palette-btn';

        if (isAnswered && isFlagged) {
            cls += ' answered flagged'; // Special purple state
        } else if (isFlagged) {
            cls += ' flagged'; // Amber
        } else if (isAnswered) {
            cls += ' answered'; // Emerald Green
        }

        if (isCurrent) {
            cls += ' active-current';
        }

        btn.className = cls;
    }
}

/**
 * Filter Palette Grid by Category
 */
function filterPalette(filterType, tabEl) {
    document.querySelectorAll('.palette-tab').forEach(t => t.classList.remove('active'));
    if (tabEl) tabEl.classList.add('active');

    for (let i = 1; i <= totalQuestions; i++) {
        const btn = document.getElementById(`palette-btn-${i}`);
        if (!btn) continue;

        const isAnswered = answeredQuestions.has(i);
        const isFlagged = flaggedQuestions.has(i);

        let show = true;
        if (filterType === 'answered') {
            show = isAnswered;
        } else if (filterType === 'unanswered') {
            show = !isAnswered;
        } else if (filterType === 'flagged') {
            show = isFlagged;
        }

        if (show) {
            btn.classList.remove('hidden-by-filter');
        } else {
            btn.classList.add('hidden-by-filter');
        }
    }
}

/**
 * Smooth Scroll to Question
 */
function scrollToQuestion(qIndex) {
    if (qIndex < 1 || qIndex > totalQuestions) return;
    currentQuestionIndex = qIndex;

    const card = document.getElementById(`q-card-${qIndex}`);
    if (card) {
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        card.classList.add('active-target');
        setTimeout(() => card.classList.remove('active-target'), 1400);
    }

    updateAllPaletteState();
}
