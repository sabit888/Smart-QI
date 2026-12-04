<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 class="card-title" style="font-size: 1.65rem; margin: 0;">Available Examinations</h1>
        <p style="color: var(--text-muted); font-size: 0.88rem; margin: 0.2rem 0 0;">
            Select an exam to test your knowledge and review your performance
        </p>
    </div>
    <div style="width: 260px; max-width: 100%;">
        <input type="text" id="studentExamSearch" class="form-control" placeholder="Search exams..." onkeyup="filterStudentExams()" style="padding: 0.55rem 0.85rem; font-size: 0.88rem;">
    </div>
</div>

<div class="quiz-grid" id="studentQuizGrid">
    <?php if (!empty($quizzes)): ?>
        <?php foreach ($quizzes as $q): ?>
            <div class="quiz-card student-quiz-card">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span class="quiz-card-category quiz-cat"><?= htmlspecialchars($q['category'] ?? 'General') ?></span>
                        <span class="badge badge-indigo" style="font-size: 0.72rem;"><?= htmlspecialchars($q['difficulty'] ?? 'Intermediate') ?></span>
                    </div>

                    <h3 class="quiz-card-title quiz-title"><?= htmlspecialchars($q['title']) ?></h3>

                    <p class="quiz-card-desc quiz-desc">
                        <?= !empty($q['description']) ? htmlspecialchars($q['description']) : 'Curated assessment covering essential principles and core competencies.' ?>
                    </p>
                </div>

                <div>
                    <div class="quiz-meta-row">
                        <div class="quiz-meta-item">
                            <span><?= (int)$q['question_count'] ?> Questions</span>
                        </div>
                        <div class="quiz-meta-item">
                            <span><?= (int)$q['duration_minutes'] ?> Mins</span>
                        </div>
                        <div class="quiz-meta-item">
                            <span>Pass: <?= (float)$q['pass_percentage'] ?>%</span>
                        </div>
                    </div>

                    <div style="margin-top: 1.25rem;">
                        <?php if ((int)$q['question_count'] > 0): ?>
                            <a href="<?= BASE_URL ?>/exam/take?id=<?= $q['id'] ?>" class="btn btn-primary" style="width: 100%;">
                                Start Exam
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary" style="width: 100%; opacity: 0.6;" disabled>Draft (No Questions)</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 3.5rem; background: var(--surface); border-radius: var(--radius-lg); border: 1px dashed var(--surface-border);">
            <p style="color: var(--text-muted); font-size: 1rem;">No published exams available at the moment.</p>
        </div>
    <?php endif; ?>
</div>

<script>
function filterStudentExams() {
    const q = document.getElementById('studentExamSearch').value.toLowerCase().trim();
    document.querySelectorAll('.student-quiz-card').forEach(card => {
        const title = card.querySelector('.quiz-title')?.textContent.toLowerCase() || '';
        const desc = card.querySelector('.quiz-desc')?.textContent.toLowerCase() || '';
        const cat = card.querySelector('.quiz-cat')?.textContent.toLowerCase() || '';
        if (title.includes(q) || desc.includes(q) || cat.includes(q)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
