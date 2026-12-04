<div style="margin-bottom: 1.5rem;">
    <!-- Breadcrumb & Control Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div class="hero-pill" style="display: inline-flex; margin-bottom: 0.5rem; background: #e0e7ff; color: #4338ca; border-color: #c7d2fe;">
                <span>Academic Administration</span>
                <span>&bull;</span>
                <span>SMART QI</span>
            </div>
            <h1 style="font-size: 1.85rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.25rem;">
                Instructor Command Center
            </h1>
            <p style="color: var(--text-muted); font-size: 0.92rem;">
                Manage exam curricula, question banks, candidate enrollments, and analytical submission reports.
            </p>
        </div>

        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
            <a href="<?= BASE_URL ?>/admin/quizzes" class="btn btn-primary btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Create New Quiz</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/results" class="btn btn-secondary btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                <span>Exam Reports</span>
            </a>
            <a href="<?= BASE_URL ?>/leaderboard" class="btn btn-outline btn-sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span>Leaderboard</span>
            </a>
        </div>
    </div>
</div>

<!-- 4 Key Admin Metric KPI Cards -->
<div class="stats-grid" style="margin-top: 1.5rem; margin-bottom: 2rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-indigo">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= (int)$stats['totalQuizzes'] ?></span>
            <span class="stat-label">Total Active Quizzes</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-sky">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= (int)$stats['totalQuestions'] ?></span>
            <span class="stat-label">Question Bank Items</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-emerald">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= (int)$stats['totalStudents'] ?></span>
            <span class="stat-label">Registered Students</span>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-amber">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div class="stat-content">
            <span class="stat-value"><?= (int)$stats['totalAttempts'] ?></span>
            <span class="stat-label">Exam Submissions</span>
        </div>
    </div>
</div>

<!-- Quick Actions Section -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
    <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                <div class="stat-icon stat-icon-indigo" style="width: 38px; height: 38px; font-size: 1rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary);">Quiz Management</h3>
                    <p style="font-size: 0.82rem; color: var(--text-muted);">Author, publish, and configure timed exams</p>
                </div>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin-bottom: 1.25rem;">
                Create new course assessments, customize duration and pass marks, or toggle active status.
            </p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="<?= BASE_URL ?>/admin/quizzes" class="btn btn-outline btn-sm" style="flex: 1; text-align: center;">View All Quizzes</a>
            <button type="button" class="btn btn-primary btn-sm" onclick="window.location.href='<?= BASE_URL ?>/admin/quizzes'">+ New Quiz</button>
        </div>
    </div>

    <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                <div class="stat-icon stat-icon-emerald" style="width: 38px; height: 38px; font-size: 1rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </div>
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary);">Participation &amp; Reports</h3>
                    <p style="font-size: 0.82rem; color: var(--text-muted);">Candidate attempt tracking &amp; pass rates</p>
                </div>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin-bottom: 1.25rem;">
                Filter examination results by individual quiz, view participation statistics, and audit question accuracy.
            </p>
        </div>
        <div>
            <a href="<?= BASE_URL ?>/admin/results" class="btn btn-secondary btn-sm" style="width: 100%; text-align: center;">
                Inspect Exam Reports &rarr;
            </a>
        </div>
    </div>
</div>

<!-- Recent Student Submissions Table -->
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <div>
            <h2 class="card-title" style="font-size: 1.25rem;">Recent Student Submissions</h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.2rem;">Live logs of completed examinations submitted by enrolled candidates</p>
        </div>
        <a href="<?= BASE_URL ?>/admin/results" class="btn btn-outline btn-sm">
            <span>View All Records (<?= (int)$stats['totalAttempts'] ?>)</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Student Details</th>
                    <th>Exam Title</th>
                    <th style="text-align: center;">Score</th>
                    <th style="text-align: center;">Percentage</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Time Spent</th>
                    <th>Submission Date</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentResults)): ?>
                    <?php foreach ($recentResults as $r): ?>
                        <tr>
                            <td>
                                <span style="font-family: var(--font-mono); font-weight: 700; color: var(--text-muted);">#<?= (int)$r['id'] ?></span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <div class="user-avatar-circle" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        <?= strtoupper(substr($r['student_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--text-primary); font-size: 0.9rem;"><?= htmlspecialchars($r['student_name']) ?></div>
                                        <small style="color: var(--text-muted); font-family: var(--font-mono);"><?= htmlspecialchars($r['student_email']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: var(--text-primary);"><?= htmlspecialchars($r['quiz_title']) ?></span>
                            </td>
                            <td style="text-align: center; font-weight: 600;">
                                <?= (int)$r['correct_answers'] ?> / <?= (int)$r['total_questions'] ?>
                            </td>
                            <td style="text-align: center;">
                                <span style="font-family: var(--font-mono); font-weight: 800; font-size: 0.95rem; color: <?= $r['status'] === 'Passed' ? '#059669' : '#dc2626' ?>;">
                                    <?= (float)$r['score_percentage'] ?>%
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge <?= $r['status'] === 'Passed' ? 'badge-success' : 'badge-danger' ?>">
                                    <?= htmlspecialchars($r['status']) ?>
                                </span>
                            </td>
                            <td style="text-align: center; font-family: var(--font-mono); font-size: 0.88rem;">
                                <?= gmdate("i:s", (int)$r['time_taken_seconds']) ?>
                            </td>
                            <td style="font-size: 0.85rem; color: var(--text-secondary); white-space: nowrap;">
                                <?= date('M d, Y - h:i A', strtotime($r['attempted_at'])) ?>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="<?= BASE_URL ?>/student/results/view?id=<?= $r['id'] ?>" class="btn btn-primary btn-sm" style="padding: 0.25rem 0.65rem; font-size: 0.8rem;">
                                    Scorecard
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 3rem;">
                            <div style="color: var(--text-muted); font-size: 0.95rem;">
                                No student exam submissions recorded yet. Once students take exams, logs will appear here.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
