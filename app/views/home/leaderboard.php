<div class="card-header" style="border-bottom: none; margin-bottom: 1.5rem;">
    <div>
        <h1 class="card-title" style="font-size: 1.65rem;">Student Leaderboard</h1>
        <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 0.2rem;">
            Rankings based on examination score and completion time
        </p>
    </div>

    <!-- Quiz Filter Form -->
    <div>
        <form action="<?= BASE_URL ?>/leaderboard" method="GET" style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
            <label for="quiz_id_filter" style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);">Filter by Exam:</label>
            <select name="quiz_id" id="quiz_id_filter" class="form-control" style="width: auto; padding: 0.45rem 1rem;" onchange="this.form.submit()">
                <option value="">All Exams</option>
                <?php foreach ($quizzes as $q): ?>
                    <option value="<?= $q['id'] ?>" <?= ($selectedQuiz == $q['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($q['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <noscript><button type="submit" class="btn btn-secondary btn-sm">Filter</button></noscript>
        </form>
    </div>
</div>

<?php if (!empty($rankings)): ?>
    <?php 
    $topThree = array_slice($rankings, 0, 3);
    $first = $topThree[0] ?? null;
    $second = $topThree[1] ?? null;
    $third = $topThree[2] ?? null;
    ?>
    <div class="leaderboard-podium">
        <?php if ($second): ?>
            <div class="podium-card podium-2">
                <span class="podium-rank rank-silver">2nd Place</span>
                <div class="podium-name"><?= htmlspecialchars(ucwords($second['student_name'])) ?></div>
                <div style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 0.75rem;"><?= htmlspecialchars($second['quiz_title']) ?></div>
                <div class="podium-score"><?= (float)$second['score_percentage'] ?>%</div>
                <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 0.35rem;">Time: <?= gmdate('i:s', $second['time_taken_seconds']) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($first): ?>
            <div class="podium-card podium-1">
                <span class="podium-rank rank-gold">1st Place</span>
                <div class="podium-name" style="font-size: 1.25rem;"><?= htmlspecialchars(ucwords($first['student_name'])) ?></div>
                <div style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 0.75rem;"><?= htmlspecialchars($first['quiz_title']) ?></div>
                <div class="podium-score" style="font-size: 1.85rem; color: #ca8a04;"><?= (float)$first['score_percentage'] ?>%</div>
                <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 0.35rem;">Time: <?= gmdate('i:s', $first['time_taken_seconds']) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($third): ?>
            <div class="podium-card podium-3">
                <span class="podium-rank rank-bronze">3rd Place</span>
                <div class="podium-name"><?= htmlspecialchars(ucwords($third['student_name'])) ?></div>
                <div style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 0.75rem;"><?= htmlspecialchars($third['quiz_title']) ?></div>
                <div class="podium-score"><?= (float)$third['score_percentage'] ?>%</div>
                <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 0.35rem;">Time: <?= gmdate('i:s', $third['time_taken_seconds']) ?></div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Complete Ranked Table -->
    <div class="card" style="box-shadow: var(--shadow-md); border-radius: var(--radius-lg); overflow: hidden; margin-top: 2rem;">
        <div style="padding: 1.25rem 1.75rem; border-bottom: 1px solid var(--surface-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-primary);">All Candidate Rankings</h3>
            <span style="font-size: 0.82rem; color: var(--text-muted);">Total Candidates: <strong><?= count($rankings) ?></strong></span>
        </div>

        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 80px; text-align: center;">Rank</th>
                        <th>Student</th>
                        <th>Exam Title</th>
                        <th style="text-align: center;">Correct</th>
                        <th style="width: 180px;">Score</th>
                        <th style="text-align: center;">Time Taken</th>
                        <th style="text-align: right;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rankings as $row): ?>
                        <tr>
                            <td style="text-align: center;">
                                <span style="font-weight: 700; color: var(--text-secondary); font-family: var(--font-mono);">#<?= $row['rank'] ?></span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <div class="user-avatar-circle" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                        <?= strtoupper(substr($row['student_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--text-primary);"><?= htmlspecialchars(ucwords($row['student_name'])) ?></div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);"><?= htmlspecialchars($row['student_email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight: 500; color: var(--text-secondary);">
                                <?= htmlspecialchars($row['quiz_title']) ?>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge badge-emerald">
                                    <?= (int)$row['correct_answers'] ?> / <?= (int)$row['total_questions'] ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div style="flex: 1; height: 8px; background: var(--surface-border); border-radius: 4px; overflow: hidden;">
                                        <div style="width: <?= (float)$row['score_percentage'] ?>%; height: 100%; background: var(--primary); border-radius: 4px;"></div>
                                    </div>
                                    <span style="font-weight: 700; font-family: var(--font-mono); font-size: 0.92rem; color: var(--primary); min-width: 45px;">
                                        <?= (float)$row['score_percentage'] ?>%
                                    </span>
                                </div>
                            </td>
                            <td style="text-align: center; font-family: var(--font-mono); font-size: 0.85rem; color: var(--text-secondary);">
                                <?= gmdate('i:s', $row['time_taken_seconds']) ?>
                            </td>
                            <td style="text-align: right; font-size: 0.82rem; color: var(--text-muted);">
                                <?= date('M d, Y h:i A', strtotime($row['attempted_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="card" style="text-align: center; padding: 3.5rem 1.5rem; margin-top: 1.5rem;">
        <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--text-primary);">No Exam Records Found</h2>
        <p style="color: var(--text-muted); font-size: 0.92rem; max-width: 480px; margin: 0.5rem auto 1.5rem;">
            No student has completed this examination yet.
        </p>
        <a href="<?= BASE_URL ?>/student/quizzes" class="btn btn-primary">Browse Available Exams</a>
    </div>
<?php endif; ?>
