<?php
$isPassed = $result['status'] === 'Passed';
$score = (float)$result['score_percentage'];
if ($score >= 80) $grade = 'A+ (Outstanding)';
elseif ($score >= 70) $grade = 'A (Excellent)';
elseif ($score >= 60) $grade = 'B (Good)';
elseif ($score >= 50) $grade = 'C (Passed)';
else $grade = 'F (Needs Improvement)';

$totalQ = max(1, (int)$result['total_questions']);
$correctCount = (int)$result['correct_answers'];
$incorrectCount = isset($result['incorrect_answers']) ? (int)$result['incorrect_answers'] : max(0, $totalQ - $correctCount);
$unansweredCount = isset($result['unanswered_count']) ? (int)$result['unanswered_count'] : max(0, $totalQ - ($correctCount + $incorrectCount));

$attemptedCount = $correctCount + $incorrectCount;
$accuracyRate = $attemptedCount > 0 ? round(($correctCount / $attemptedCount) * 100, 1) : 0;
$avgTimePerQ = $totalQ > 0 ? round((int)$result['time_taken_seconds'] / $totalQ, 1) : 0;

$correctPct = round(($correctCount / $totalQ) * 100, 1);
$incorrectPct = round(($incorrectCount / $totalQ) * 100, 1);
$unansweredPct = max(0, round(100 - ($correctPct + $incorrectPct), 1));

$negDeducted = (float)($result['negative_marks_deducted'] ?? 0.0);
$netMarks = (float)($result['earned_marks'] ?? $correctCount);
$totalMarks = (float)($result['total_marks'] ?? $totalQ);
$certificateId = $result['certificate_id'] ?? null;
?>

<div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
    <a href="<?= BASE_URL ?>/student/results" class="btn btn-outline btn-sm">&larr; Back to Results</a>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="<?= BASE_URL ?>/exam/take?id=<?= (int)$result['quiz_id'] ?>" class="btn btn-outline btn-sm" title="Retake this examination">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
            <span>Retake Exam</span>
        </a>
        <?php if ($isPassed && !empty($certificateId)): ?>
            <a href="<?= BASE_URL ?>/certificate?id=<?= (int)$result['id'] ?>" class="btn btn-primary btn-sm" target="_blank" style="background: #059669; border-color: #059669; color: #ffffff;" title="View Verified Certificate of Achievement">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                <span>Official Certificate</span>
            </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/leaderboard?quiz_id=<?= (int)$result['quiz_id'] ?>" class="btn btn-secondary btn-sm">Leaderboard</a>
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Print Scorecard</button>
    </div>
</div>

<div class="scorecard-banner">
    <div class="score-radial-wrapper <?= $isPassed ? 'score-radial-pass' : 'score-radial-fail' ?>">
        <span class="score-radial-number"><?= (int)$score ?>%</span>
        <span class="score-radial-sub"><?= $isPassed ? 'Passed' : 'Failed' ?></span>
    </div>

    <h1 style="font-size: 1.85rem; font-weight: 800; color: <?= $isPassed ? '#15803d' : '#b91c1c' ?>; margin-bottom: 0.35rem;">
        <?= $isPassed ? '🎉 Assessment Passed — SMART QI' : 'Assessment Not Passed' ?>
    </h1>
    <p style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; margin: 0 auto 0.35rem;">
        SMART QI Online Examination System
    </p>
    <p style="font-size: 1.05rem; color: var(--text-secondary); max-width: 650px; margin: 0 auto;">
        Student: <strong><?= htmlspecialchars($result['student_name'] ?? '') ?></strong>
        &nbsp;|&nbsp; Exam: <strong><?= htmlspecialchars($result['quiz_title']) ?></strong>
    </p>

    <?php if ($isPassed && !empty($result['certificate_id'])): ?>
    <div style="margin: 1.25rem auto 0; max-width: 700px; padding: 1rem 1.5rem; background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border: 2px solid #10b981; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; box-shadow: 0 2px 8px rgba(16,185,129,0.15);">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span style="font-size: 2rem;">🏆</span>
            <div>
                <div style="font-size: 1rem; font-weight: 800; color: #065f46;">Certificate Earned!</div>
                <div style="font-size: 0.8rem; color: #047857;">ID: <code style="font-weight: 700;"><?= htmlspecialchars($result['certificate_id']) ?></code></div>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/certificate?id=<?= (int)$result['id'] ?>" class="btn btn-primary btn-sm" target="_blank" style="background: #059669; border-color: #059669; color: #fff; font-weight: 800; white-space: nowrap;">
            🎓 View Official Certificate
        </a>
    </div>
    <?php endif; ?>

    <!-- Performance & Accuracy Dashboard -->
    <div style="background: #ffffff; border: 1px solid var(--surface-border); border-radius: var(--radius-lg); padding: 1.5rem 1.75rem; margin: 2rem auto 0; max-width: 900px; text-align: left; box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
            <div>
                <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin: 0;">Performance &amp; Accuracy Breakdown</h3>
                <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0.15rem 0 0;">Visual distribution of your responses and question precision</p>
            </div>
            <div style="text-align: right;">
                <span style="font-size: 0.78rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em;">Accuracy Rate</span>
                <div style="font-size: 1.35rem; font-weight: 800; color: <?= $accuracyRate >= 70 ? '#059669' : ($accuracyRate >= 50 ? '#d97706' : '#dc2626') ?>;">
                    <?= $accuracyRate ?>%
                </div>
            </div>
        </div>

        <!-- Multi-segment visual progress bar -->
        <div style="height: 14px; background: #e2e8f0; border-radius: 999px; overflow: hidden; display: flex; width: 100%; margin-bottom: 1rem;">
            <div style="width: <?= $correctPct ?>%; background: #10b981;" title="Correct: <?= $correctCount ?> (<?= $correctPct ?>%)"></div>
            <div style="width: <?= $incorrectPct ?>%; background: #ef4444;" title="Incorrect: <?= $incorrectCount ?> (<?= $incorrectPct ?>%)"></div>
            <div style="width: <?= $unansweredPct ?>%; background: #94a3b8;" title="Unanswered: <?= $unansweredCount ?> (<?= $unansweredPct ?>%)"></div>
        </div>

        <!-- 3 Legend Metrics Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
            <div style="padding: 0.85rem 1rem; background: #ecfdf5; border-radius: var(--radius-md); border-left: 4px solid #10b981;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.82rem; font-weight: 700; color: #065f46;">✓ Correct Answers</span>
                    <span style="font-weight: 800; font-size: 1.15rem; color: #047857;"><?= $correctCount ?></span>
                </div>
                <div style="font-size: 0.75rem; color: #059669; margin-top: 0.2rem;"><?= $correctPct ?>% of total questions</div>
            </div>

            <div style="padding: 0.85rem 1rem; background: #fef2f2; border-radius: var(--radius-md); border-left: 4px solid #ef4444;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.82rem; font-weight: 700; color: #991b1b;">✗ Incorrect Answers</span>
                    <span style="font-weight: 800; font-size: 1.15rem; color: #b91c1c;"><?= $incorrectCount ?></span>
                </div>
                <div style="font-size: 0.75rem; color: #dc2626; margin-top: 0.2rem;"><?= $incorrectPct ?>% of total questions</div>
            </div>

            <div style="padding: 0.85rem 1rem; background: #f8fafc; border-radius: var(--radius-md); border-left: 4px solid #94a3b8;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.82rem; font-weight: 700; color: #475569;">⊘ Skipped / Unanswered</span>
                    <span style="font-weight: 800; font-size: 1.15rem; color: #334155;"><?= $unansweredCount ?></span>
                </div>
                <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.2rem;"><?= $unansweredPct ?>% of total questions</div>
            </div>
        </div>

        <?php if ($negDeducted > 0): ?>
            <div style="margin-top: 1rem; padding: 0.75rem 1rem; background: #fffbeb; border: 1px dashed #f59e0b; border-radius: var(--radius-md); font-size: 0.85rem; color: #92400e; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>⚠️</span>
                    <span><strong>Negative Marking Penalty Applied:</strong> Deducted <strong><?= number_format($negDeducted, 2) ?> marks</strong> for <?= $incorrectCount ?> incorrect answers.</span>
                </div>
                <div>
                    <strong>Net Marks: <?= number_format($netMarks, 2) ?> / <?= number_format($totalMarks, 2) ?></strong>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="stats-grid" style="max-width: 900px; margin: 1.5rem auto 0; text-align: left;">
        <div class="stat-card">
            <div class="stat-icon stat-icon-emerald">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <div class="stat-content">
                <span class="stat-value"><?= (int)$result['correct_answers'] ?> / <?= (int)$result['total_questions'] ?></span>
                <span class="stat-label">Correct Count</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-sky">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div class="stat-content">
                <span class="stat-value"><?= gmdate("i:s", (int)$result['time_taken_seconds']) ?></span>
                <span class="stat-label">Total Time (<?= $avgTimePerQ ?>s / Q)</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-indigo">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
            </div>
            <div class="stat-content">
                <span class="stat-value" style="font-size: 1.15rem;"><?= $grade ?></span>
                <span class="stat-label">Performance Grade</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-amber">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
            <div class="stat-content">
                <span class="stat-value" style="font-size: 0.95rem;"><?= date('M d, Y', strtotime($result['attempted_at'])) ?></span>
                <span class="stat-label">Submission Date</span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Detailed Question Review &amp; Solution Notes</h2>
            <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 0.2rem;">
                Review each question alongside your submitted choice, the verified answer key, and pedagogical explanations.
            </p>
        </div>
        
        <div class="filter-tabs" style="margin-bottom: 0;">
            <button type="button" class="filter-tab active" onclick="filterReview('all', this)">All (<?= count($breakdown) ?>)</button>
            <button type="button" class="filter-tab" onclick="filterReview('incorrect', this)">Incorrect Only</button>
            <button type="button" class="filter-tab" onclick="filterReview('correct', this)">Correct Only</button>
        </div>
    </div>

    <div id="reviewQuestionsList">
        <?php $qNum = 1; foreach ($breakdown as $item): ?>
            <div class="review-item-card" data-is-correct="<?= $item['is_correct'] ? '1' : '0' ?>" 
                 style="background: #ffffff; border: 1px solid var(--surface-border); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 1.25rem;">
                
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                    <div style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); line-height: 1.4;">
                        <span style="color: var(--primary);">Q<?= $qNum++ ?>.</span> <?= htmlspecialchars($item['question_text']) ?>
                    </div>
                    <div>
                        <?php 
                        $qMarks = max(1, (int)($item['marks'] ?? 1));
                        if ($item['is_correct']): ?>
                            <span class="badge badge-success">&#10003; Correct (+<?= $qMarks ?> Mark<?= $qMarks > 1 ? 's' : '' ?>)</span>
                        <?php else: ?>
                            <span class="badge badge-danger">&#10007; Incorrect (0 / <?= $qMarks ?> Mark<?= $qMarks > 1 ? 's' : '' ?>)</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 0.75rem; margin-top: 1.25rem;">
                    <?php
                    $opts = [
                        'A' => $item['option_a'],
                        'B' => $item['option_b'],
                        'C' => $item['option_c'],
                        'D' => $item['option_d']
                    ];
                    foreach ($opts as $key => $text):
                        $isUserPick = ($item['selected_option'] === $key);
                        $isRightAnswer = ($item['correct_option'] === $key);

                        $bg = '#f8fafc';
                        $border = 'var(--surface-border)';
                        $color = 'var(--text-secondary)';
                        $badge = '';

                        if ($isRightAnswer) {
                            $bg = '#ecfdf5';
                            $border = '#10b981';
                            $color = '#065f46';
                            $badge = ' <span style="color:#059669; font-weight:700; font-size:0.75rem;">(Correct Key)</span>';
                        }
                        if ($isUserPick && !$isRightAnswer) {
                            $bg = '#fef2f2';
                            $border = '#ef4444';
                            $color = '#991b1b';
                            $badge = ' <span style="color:#dc2626; font-weight:700; font-size:0.75rem;">(Your Choice ✗)</span>';
                        }
                        if ($isUserPick && $isRightAnswer) {
                            $badge = ' <span style="color:#059669; font-weight:700; font-size:0.75rem;">(Your Choice ✓)</span>';
                        }
                    ?>
                        <div style="padding: 0.75rem 1rem; background: <?= $bg ?>; border: 1.5px solid <?= $border ?>; border-radius: var(--radius-sm); font-size: 0.9rem; color: <?= $color ?>;">
                            <strong><?= $key ?>.</strong> <?= htmlspecialchars($text) ?> <?= $badge ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Solution & Explanation (ব্যাখ্যা) -->
                <?php if (!empty($item['explanation'])): ?>
                    <div style="margin-top: 1.15rem; padding: 0.9rem 1.15rem; background: #f0fdf4; border-left: 4px solid #10b981; border-radius: 6px;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; color: #065f46; font-weight: 700; font-size: 0.88rem; margin-bottom: 0.25rem;">
                            <span>💡</span>
                            <span>Solution Explanation (ব্যাখ্যা):</span>
                        </div>
                        <p style="font-size: 0.88rem; color: #166534; line-height: 1.5; margin: 0;">
                            <?= htmlspecialchars($item['explanation']) ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function filterReview(type, btn) {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');

    const items = document.querySelectorAll('.review-item-card');
    items.forEach(card => {
        const isCorrect = card.getAttribute('data-is-correct') === '1';
        if (type === 'all') {
            card.style.display = 'block';
        } else if (type === 'correct') {
            card.style.display = isCorrect ? 'block' : 'none';
        } else if (type === 'incorrect') {
            card.style.display = !isCorrect ? 'block' : 'none';
        }
    });
}
</script>
