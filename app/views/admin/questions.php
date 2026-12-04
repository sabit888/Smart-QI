<?php
$totalMarks = 0;
foreach ($questions as $q) {
    $totalMarks += max(1, (int)($q['marks'] ?? 1));
}
?>

<!-- Breadcrumb & Control Header -->
<div style="margin-bottom: 1.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.4rem;">
                <a href="<?= BASE_URL ?>/admin/dashboard" style="color: var(--primary); text-decoration: none;">Admin Console</a>
                <span>/</span>
                <a href="<?= BASE_URL ?>/admin/quizzes" style="color: var(--primary); text-decoration: none;">Quizzes</a>
                <span>/</span>
                <span>Question Bank</span>
            </div>
            <h1 style="font-size: 1.85rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.25rem;">
                <?= htmlspecialchars($quiz['title']) ?>
            </h1>
            <p style="color: var(--text-muted); font-size: 0.92rem;">
                Manage multiple-choice items, configure verified answer keys, and set individual question marks.
            </p>
        </div>

        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <a href="<?= BASE_URL ?>/admin/quizzes" class="btn btn-outline btn-sm">
                &larr; Back to Quizzes
            </a>
            <button type="button" class="btn btn-primary btn-sm" onclick="openModal('addQuestionModal')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Add Question</span>
            </button>
        </div>
    </div>
</div>

<!-- Quiz Metadata Quick Banner -->
<div class="card" style="margin-bottom: 1.5rem; padding: 1.25rem 1.75rem; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <div>
                <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em;">Category</span>
                <div style="margin-top: 0.15rem;">
                    <span class="badge badge-info" style="font-size: 0.85rem;"><?= htmlspecialchars($quiz['category'] ?? 'Web Engineering') ?></span>
                </div>
            </div>
            <div style="height: 30px; width: 1px; background: var(--surface-border);"></div>
            <div>
                <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em;">Duration</span>
                <div style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary); margin-top: 0.15rem;">
                    <?= (int)$quiz['duration_minutes'] ?> Minutes
                </div>
            </div>
            <div style="height: 30px; width: 1px; background: var(--surface-border);"></div>
            <div>
                <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em;">Pass Threshold</span>
                <div style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary); margin-top: 0.15rem;">
                    <?= (float)$quiz['pass_percentage'] ?>%
                </div>
            </div>
            <div style="height: 30px; width: 1px; background: var(--surface-border);"></div>
            <div>
                <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em;">Total Questions</span>
                <div style="font-size: 0.95rem; font-weight: 700; color: var(--primary); margin-top: 0.15rem;">
                    <?= count($questions) ?> Questions
                </div>
            </div>
            <div style="height: 30px; width: 1px; background: var(--surface-border);"></div>
            <div>
                <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em;">Total Marks</span>
                <div style="font-size: 0.95rem; font-weight: 800; color: #059669; margin-top: 0.15rem;">
                    <?= $totalMarks ?> Marks
                </div>
            </div>
        </div>

        <div>
            <span class="badge <?= $quiz['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                <?= $quiz['is_active'] ? 'Published (Live)' : 'Draft Mode' ?>
            </span>
        </div>
    </div>
</div>

<!-- Questions List / Cards -->
<div class="card">
    <div class="card-header" style="border-bottom: 1px solid var(--surface-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <div>
            <h2 class="card-title" style="font-size: 1.25rem;">Question Items (<?= count($questions) ?>)</h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.15rem;">Review MCQs and official verified answer keys</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" onclick="openModal('addQuestionModal')">
            + Add New Question
        </button>
    </div>

    <div style="padding: 1.5rem 1.75rem;">
        <?php if (!empty($questions)): ?>
            <?php $index = 1; foreach ($questions as $q): ?>
                <div style="background: #ffffff; border: 1px solid var(--surface-border); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 1.25rem; box-shadow: var(--shadow-sm); transition: var(--transition);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                        <div style="display: flex; align-items: flex-start; gap: 0.75rem; flex: 1;">
                            <span class="question-number-badge" style="font-size: 0.85rem; padding: 0.25rem 0.65rem; border-radius: var(--radius-sm); background: var(--primary-light); color: var(--primary); font-weight: 800; white-space: nowrap;">
                                Q<?= $index++ ?>
                            </span>
                            <div style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); line-height: 1.45;">
                                <?= htmlspecialchars($q['question_text']) ?>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 0.65rem; white-space: nowrap;">
                            <span class="badge badge-indigo" style="font-size: 0.75rem; font-weight: 700;">
                                <?= (int)$q['marks'] ?> Mark<?= $q['marks'] > 1 ? 's' : '' ?>
                            </span>
                            <button type="button" class="btn btn-secondary btn-sm" onclick='openEditQuestionModal(<?= json_encode($q, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                <span>Edit</span>
                            </button>
                            <form action="<?= BASE_URL ?>/admin/questions/delete" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this question?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= $q['id'] ?>">
                                <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Question">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Options Grid with Highlighted Answer Key -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 0.75rem; margin-top: 1.25rem;">
                        <?php
                        $opts = [
                            'A' => $q['option_a'],
                            'B' => $q['option_b'],
                            'C' => $q['option_c'],
                            'D' => $q['option_d']
                        ];
                        foreach ($opts as $letter => $val):
                            $isCorrect = (strtoupper($q['correct_option']) === $letter);
                        ?>
                            <div style="display: flex; align-items: center; gap: 0.65rem; padding: 0.65rem 0.9rem; border-radius: var(--radius-md); border: 1px solid <?= $isCorrect ? '#10b981' : 'var(--surface-border)' ?>; background: <?= $isCorrect ? '#ecfdf5' : '#f8fafc' ?>;">
                                <span style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; font-size: 0.75rem; font-weight: 800; background: <?= $isCorrect ? '#10b981' : 'var(--surface-border)' ?>; color: <?= $isCorrect ? '#ffffff' : 'var(--text-secondary)' ?>;">
                                    <?= $letter ?>
                                </span>
                                <span style="font-size: 0.88rem; font-weight: <?= $isCorrect ? '700' : '500' ?>; color: <?= $isCorrect ? '#065f46' : 'var(--text-primary)' ?>; flex: 1;">
                                    <?= htmlspecialchars($val) ?>
                                </span>
                                <?php if ($isCorrect): ?>
                                    <span style="font-size: 0.75rem; font-weight: 800; color: #059669;">
                                        &#10003; Correct Key
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($q['explanation'])): ?>
                        <div style="margin-top: 0.95rem; padding: 0.75rem 1rem; background: #f0fdf4; border-left: 3px solid #10b981; border-radius: 4px; font-size: 0.86rem; color: #166534; line-height: 1.45;">
                            <strong style="color: #065f46;">💡 Pedagogical Explanation (ব্যাখ্যা):</strong> <?= htmlspecialchars($q['explanation']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 3.5rem 1rem; border: 1px dashed var(--surface-border); border-radius: var(--radius-lg);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem; color: var(--text-muted);">&#128221;</div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">No Questions Added Yet</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; max-width: 480px; margin: 0 auto 1.25rem;">
                    This examination has no question bank entries. Click below to add your first multiple-choice question.
                </p>
                <button type="button" class="btn btn-primary" onclick="openModal('addQuestionModal')">
                    + Add First Question
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: Add Question -->
<div id="addQuestionModal" class="modal">
    <div class="modal-content" style="max-width: 650px;">
        <div class="modal-header">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Add Question to Bank</h3>
                <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 0.15rem;">Enter question prompt, options A-D, answer key, and marks</p>
            </div>
            <button type="button" class="close-btn" onclick="closeModal('addQuestionModal')">&times;</button>
        </div>
        <form action="<?= BASE_URL ?>/admin/questions/create" method="POST">
            <div class="modal-body" style="padding: 1.5rem 1.75rem;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">

                <div class="form-group">
                    <label class="form-label" for="add-q-text">Question Prompt *</label>
                    <textarea id="add-q-text" name="question_text" class="form-control" rows="3" placeholder="e.g. Which HTTP method is considered idempotent according to RFC 7231?" required></textarea>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="add-opt-a">Option A *</label>
                        <input type="text" id="add-opt-a" name="option_a" class="form-control" placeholder="Option A text" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add-opt-b">Option B *</label>
                        <input type="text" id="add-opt-b" name="option_b" class="form-control" placeholder="Option B text" required>
                    </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="add-opt-c">Option C *</label>
                        <input type="text" id="add-opt-c" name="option_c" class="form-control" placeholder="Option C text" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add-opt-d">Option D *</label>
                        <input type="text" id="add-opt-d" name="option_d" class="form-control" placeholder="Option D text" required>
                    </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="add-correct-opt">Correct Answer Key *</label>
                        <select id="add-correct-opt" name="correct_option" class="form-control" required style="font-weight: 700;">
                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add-marks">Assigned Marks *</label>
                        <input type="number" id="add-marks" name="marks" class="form-control" value="1" min="1" max="50" required>
                        <small style="font-size: 0.75rem; color: var(--text-muted);">Points awarded if answered correctly</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="add-explanation">
                        Pedagogical Solution &amp; Explanation (ব্যাখ্যা)
                        <span style="font-weight: 400; font-size: 0.75rem; color: var(--text-muted);">(Shown to students upon review)</span>
                    </label>
                    <textarea id="add-explanation" name="explanation" class="form-control" rows="2" placeholder="Explain the rationale behind the correct choice (10 Minute School style)..."></textarea>
                </div>
            </div>
            <div style="padding: 1.25rem 1.75rem; background: #f8fafc; display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid var(--surface-border);">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addQuestionModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Question</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Question -->
<div id="editQuestionModal" class="modal">
    <div class="modal-content" style="max-width: 650px;">
        <div class="modal-header">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Edit Question Item</h3>
                <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 0.15rem;">Modify prompt text, choices, verified key, or marks</p>
            </div>
            <button type="button" class="close-btn" onclick="closeModal('editQuestionModal')">&times;</button>
        </div>
        <form action="<?= BASE_URL ?>/admin/questions/edit" method="POST">
            <div class="modal-body" style="padding: 1.5rem 1.75rem;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">
                <input type="hidden" id="edit-q-id" name="id" value="">

                <div class="form-group">
                    <label class="form-label" for="edit-q-text">Question Prompt *</label>
                    <textarea id="edit-q-text" name="question_text" class="form-control" rows="3" required></textarea>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="edit-opt-a">Option A *</label>
                        <input type="text" id="edit-opt-a" name="option_a" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit-opt-b">Option B *</label>
                        <input type="text" id="edit-opt-b" name="option_b" class="form-control" required>
                    </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="edit-opt-c">Option C *</label>
                        <input type="text" id="edit-opt-c" name="option_c" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit-opt-d">Option D *</label>
                        <input type="text" id="edit-opt-d" name="option_d" class="form-control" required>
                    </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="edit-correct-opt">Correct Answer Key *</label>
                        <select id="edit-correct-opt" name="correct_option" class="form-control" required style="font-weight: 700;">
                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit-marks">Assigned Marks *</label>
                        <input type="number" id="edit-marks" name="marks" class="form-control" min="1" max="50" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit-q-explanation">
                        Pedagogical Solution &amp; Explanation (ব্যাখ্যা)
                    </label>
                    <textarea id="edit-q-explanation" name="explanation" class="form-control" rows="2" placeholder="Explain the rationale behind the correct choice..."></textarea>
                </div>
            </div>
            <div style="padding: 1.25rem 1.75rem; background: #f8fafc; display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid var(--surface-border);">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editQuestionModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Question</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditQuestionModal(q) {
    document.getElementById('edit-q-id').value = q.id;
    document.getElementById('edit-q-text').value = q.question_text;
    document.getElementById('edit-opt-a').value = q.option_a;
    document.getElementById('edit-opt-b').value = q.option_b;
    document.getElementById('edit-opt-c').value = q.option_c;
    document.getElementById('edit-opt-d').value = q.option_d;
    document.getElementById('edit-correct-opt').value = q.correct_option;
    document.getElementById('edit-marks').value = q.marks;
    document.getElementById('edit-q-explanation').value = q.explanation || '';
    openModal('editQuestionModal');
}
</script>
