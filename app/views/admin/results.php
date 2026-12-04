<!-- Breadcrumb & Control Header -->
<div style="margin-bottom: 1.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.4rem;">
                <a href="<?= BASE_URL ?>/admin/dashboard" style="color: var(--primary); text-decoration: none;">Admin Console</a>
                <span>/</span>
                <span>Exam Reports</span>
            </div>
            <h1 style="font-size: 1.85rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.25rem;">
                Exam Reports &amp; Participation Analytics
            </h1>
            <p style="color: var(--text-muted); font-size: 0.92rem;">
                Analyze candidate participation numbers per quiz, evaluate pass rates, and inspect individual student scorecards.
            </p>
        </div>

        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-outline btn-sm">
                &larr; Dashboard
            </a>
            <a href="<?= BASE_URL ?>/admin/quizzes" class="btn btn-secondary btn-sm">
                Manage Quizzes
            </a>
        </div>
    </div>
</div>

<!-- Section 1: Participation Breakdown (Kon Quiz-e koto jon participate koreche) -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header" style="border-bottom: 1px solid var(--surface-border); padding: 1.25rem 1.75rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <div>
            <h2 class="card-title" style="font-size: 1.2rem;">Participation Summary by Examination</h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.15rem;">Number of candidates participating in each quiz</p>
        </div>
        <span class="badge badge-indigo" style="font-size: 0.75rem; font-weight: 700;"><?= count($participationStats) ?> Quizzes Tracked</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Examination Title</th>
                    <th>Category</th>
                    <th style="text-align: center;">Participants (Students)</th>
                    <th style="text-align: center;">Total Attempts</th>
                    <th style="text-align: center;">Passed Count</th>
                    <th style="text-align: center;">Average Score</th>
                    <th style="text-align: right;">Filter Submissions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($participationStats)): ?>
                    <?php foreach ($participationStats as $stat): ?>
                        <?php $isActiveFilter = ($selectedQuizId == $stat['quiz_id']); ?>
                        <tr style="<?= $isActiveFilter ? 'background: #eff6ff; font-weight: 600;' : '' ?>">
                            <td>
                                <strong style="font-size: 0.95rem; color: var(--text-primary);"><?= htmlspecialchars($stat['quiz_title']) ?></strong>
                            </td>
                            <td>
                                <span class="badge badge-info"><?= htmlspecialchars($stat['category'] ?? 'General') ?></span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge badge-indigo" style="font-size: 0.82rem; font-weight: 700; padding: 0.3rem 0.65rem;">
                                    <?= (int)$stat['total_participants'] ?> Student<?= $stat['total_participants'] != 1 ? 's' : '' ?>
                                </span>
                            </td>
                            <td style="text-align: center; font-family: var(--font-mono); font-weight: 600;">
                                <?= (int)$stat['total_attempts'] ?>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge badge-emerald">
                                    <?= (int)$stat['passed_count'] ?> Passed
                                </span>
                            </td>
                            <td style="text-align: center; font-family: var(--font-mono); font-weight: 700;">
                                <?= (float)$stat['average_score'] ?>%
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <?php if ($isActiveFilter): ?>
                                    <a href="<?= BASE_URL ?>/admin/results" class="btn btn-secondary btn-sm" style="font-size: 0.8rem; padding: 0.25rem 0.65rem;">
                                        Clear Filter &times;
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/admin/results?quiz_id=<?= (int)$stat['quiz_id'] ?>" class="btn btn-outline btn-sm" style="font-size: 0.8rem; padding: 0.25rem 0.65rem;">
                                        Filter Logs &rarr;
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">No examinations configured yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Section 2: Detailed Student Submissions with Filter Dropdown -->
<div class="card" style="margin-top: 2rem;">
    <div class="card-header" style="border-bottom: 1px solid var(--surface-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; padding: 1.25rem 1.75rem;">
        <div>
            <h2 class="card-title" style="font-size: 1.2rem; display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                <span>Candidate Submission Logs</span>
                <?php if ($selectedQuiz): ?>
                    <span class="badge badge-indigo" style="font-size: 0.75rem; font-weight: 600;">
                        Filtered: <?= htmlspecialchars($selectedQuiz['title']) ?>
                    </span>
                <?php endif; ?>
            </h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.15rem;">Individual submission timestamps, duration spent, scores, and answer keys</p>
        </div>

        <!-- Filter by Exam Dropdown Form -->
        <form action="<?= BASE_URL ?>/admin/results" method="GET" style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
            <label for="admin_quiz_filter" style="font-size: 0.85rem; font-weight: 700; color: var(--text-secondary); white-space: nowrap;">
                Filter by Exam:
            </label>
            <select name="quiz_id" id="admin_quiz_filter" class="form-control" style="width: auto; min-width: 220px; padding: 0.42rem 0.85rem; font-size: 0.88rem;" onchange="this.form.submit()">
                <option value="">All Examinations</option>
                <?php foreach ($quizzes as $q): ?>
                    <option value="<?= $q['id'] ?>" <?= ($selectedQuizId == $q['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($q['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($selectedQuizId): ?>
                <a href="<?= BASE_URL ?>/admin/results" class="btn btn-secondary btn-sm" title="Reset filter to show all quizzes">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Candidate Profile</th>
                    <th>Exam Title</th>
                    <th style="text-align: center;">Correct Ratio</th>
                    <th style="text-align: center;">Score</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Time Taken</th>
                    <th>Submitted At</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($results)): ?>
                    <?php foreach ($results as $r): ?>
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
                                <strong style="color: var(--text-primary); font-size: 0.9rem;"><?= htmlspecialchars($r['quiz_title']) ?></strong>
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
                        <td colspan="9" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                            No student exam submissions found for the selected criteria.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
