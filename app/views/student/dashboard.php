<div class="card-header" style="border-bottom: none; padding-bottom: 0;">
    <div>
        <h1 class="card-title" style="font-size: 1.65rem;">Welcome, <?= htmlspecialchars($user['name']) ?></h1>
        <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 0.2rem;">
            Student Dashboard &bull; SMART QI
        </p>
    </div>
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="<?= BASE_URL ?>/student/quizzes" class="btn btn-primary btn-sm">Browse Exams</a>
        <a href="<?= BASE_URL ?>/leaderboard" class="btn btn-secondary btn-sm">Leaderboard</a>
    </div>
</div>

<div class="stats-grid" style="margin-top: 1.5rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-indigo">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= (int)$availableCount ?></span>
            <span class="stat-label">Available Exams</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-sky">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 11 12 14 22 4"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= (int)$attemptsCount ?></span>
            <span class="stat-label">Exams Completed</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-emerald">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= (int)($passedCount ?? 0) ?></span>
            <span class="stat-label">Passed Exams</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-amber">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= number_format((float)($avgScore ?? 0), 1) ?>%</span>
            <span class="stat-label">Average Score</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Available Exams</h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.2rem;">Choose an exam and start your test</p>
        </div>
        <a href="<?= BASE_URL ?>/student/quizzes" class="btn btn-outline btn-sm">Browse Catalog →</a>
    </div>

    <div class="quiz-grid" style="margin-bottom: 0;">
        <?php if (!empty($availableQuizzes)): ?>
            <?php foreach ($availableQuizzes as $q): ?>
                <div class="quiz-card" style="padding: 1.35rem;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                            <span class="quiz-card-category" style="font-size: 0.7rem;"><?= htmlspecialchars($q['category'] ?? 'General') ?></span>
                            <span class="badge badge-indigo" style="font-size: 0.68rem;"><?= htmlspecialchars($q['difficulty'] ?? 'Intermediate') ?></span>
                        </div>
                        <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">
                            <?= htmlspecialchars($q['title']) ?>
                        </h4>
                    </div>

                    <div style="margin-top: 1rem;">
                        <div style="display: flex; gap: 0.75rem; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.85rem;">
                            <span><?= (int)$q['question_count'] ?> Questions</span>
                            <span><?= (int)$q['duration_minutes'] ?>m</span>
                            <span>Pass: <?= (float)$q['pass_percentage'] ?>%</span>
                        </div>
                        <a href="<?= BASE_URL ?>/exam/take?id=<?= $q['id'] ?>" class="btn btn-primary btn-sm" style="width: 100%;">
                            Take Exam
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--text-muted); padding: 1.5rem; text-align: center; grid-column: 1 / -1;">No active quizzes at this moment.</p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title">Recent Exam Results</h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.2rem;">Your recent test scores and results</p>
        </div>
        <a href="<?= BASE_URL ?>/student/results" class="btn btn-outline btn-sm">View All Results</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Exam Title</th>
                    <th>Score</th>
                    <th>Status</th>
                    <th>Time Spent</th>
                    <th>Date Attempted</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentAttempts)): ?>
                    <?php foreach ($recentAttempts as $a): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($a['quiz_title']) ?></strong></td>
                            <td><?= (int)$a['correct_answers'] ?> / <?= (int)$a['total_questions'] ?> (<strong><?= (float)$a['score_percentage'] ?>%</strong>)</td>
                            <td>
                                <span class="badge <?= $a['status'] === 'Passed' ? 'badge-success' : 'badge-danger' ?>">
                                    <?= htmlspecialchars($a['status']) ?>
                                </span>
                            </td>
                            <td><?= gmdate("i:s", (int)$a['time_taken_seconds']) ?></td>
                            <td><?= date('M d, Y - h:i A', strtotime($a['attempted_at'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/student/results/view?id=<?= $a['id'] ?>" class="btn btn-primary btn-sm">Scorecard</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem;">You haven't attempted any exams yet. Start one above!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
