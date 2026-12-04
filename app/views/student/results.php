<div class="card-header" style="border-bottom: none; padding-bottom: 0;">
    <div>
        <h1 class="card-title" style="font-size: 1.6rem;">My Examination Results</h1>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Review past scores, completion times, and answer evaluations</p>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Attempt ID</th>
                    <th>Quiz Title</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Outcome</th>
                    <th>Time Taken</th>
                    <th>Date Attempted</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($attempts)): ?>
                    <?php foreach ($attempts as $a): ?>
                        <tr>
                            <td>#<?= (int)$a['id'] ?></td>
                            <td><strong><?= htmlspecialchars($a['quiz_title']) ?></strong></td>
                            <td><?= (int)$a['correct_answers'] ?> / <?= (int)$a['total_questions'] ?></td>
                            <td><strong><?= (float)$a['score_percentage'] ?>%</strong></td>
                            <td>
                                <span class="badge <?= $a['status'] === 'Passed' ? 'badge-success' : 'badge-danger' ?>">
                                    <?= htmlspecialchars($a['status']) ?>
                                </span>
                            </td>
                            <td><?= gmdate("i:s", (int)$a['time_taken_seconds']) ?></td>
                            <td><?= date('M d, Y - h:i A', strtotime($a['attempted_at'])) ?></td>
                            <td style="white-space: nowrap;">
                                <a href="<?= BASE_URL ?>/student/results/view?id=<?= $a['id'] ?>" class="btn btn-outline btn-sm">Scorecard</a>
                                <?php if ($a['status'] === 'Passed'): ?>
                                    <a href="<?= BASE_URL ?>/certificate?id=<?= $a['id'] ?>" class="btn btn-primary btn-sm" target="_blank" style="background: #059669; border-color: #059669;" title="Official Certificate">
                                        Certificate
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2.5rem;">
                            You have not attempted any exams yet. 
                            <a href="<?= BASE_URL ?>/student/quizzes" style="color: var(--primary); font-weight: 600;">Take a Quiz now!</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
