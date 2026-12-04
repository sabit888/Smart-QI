<!-- Breadcrumb & Control Header -->
<div style="margin-bottom: 1.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.4rem;">
                <a href="<?= BASE_URL ?>/admin/dashboard" style="color: var(--primary); text-decoration: none;">Admin Console</a>
                <span>/</span>
                <span>Manage Quizzes</span>
            </div>
            <h1 style="font-size: 1.85rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.25rem;">
                Examinations &amp; Quizzes
            </h1>
            <p style="color: var(--text-muted); font-size: 0.92rem;">
                Create new assessments, edit configuration parameters, toggle student publishing, and manage question banks.
            </p>
        </div>

        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <button type="button" class="btn btn-primary" onclick="openModal('createQuizModal')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Create New Quiz</span>
            </button>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <!-- Search & Quick Filter Toolbar -->
    <div class="card-header" style="border-bottom: 1px solid var(--surface-border); padding: 1.25rem 1.75rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <h2 class="card-title" style="font-size: 1.15rem;">Configured Quizzes</h2>
            <span class="badge badge-indigo" style="font-size: 0.75rem; font-weight: 700;"><?= count($quizzes) ?> Total</span>
        </div>

        <div style="display: flex; gap: 0.5rem; align-items: center; max-width: 340px; width: 100%;">
            <input type="text" id="quizSearchInput" class="form-control" placeholder="Search quiz by title or category..." onkeyup="filterQuizzesTable()" style="padding: 0.45rem 0.9rem; font-size: 0.88rem;">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="quizzesTable">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Quiz Title &amp; Description</th>
                    <th>Category</th>
                    <th style="text-align: center;">Difficulty</th>
                    <th style="text-align: center;">Questions</th>
                    <th style="text-align: center;">Duration</th>
                    <th style="text-align: center;">Pass Mark</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($quizzes)): ?>
                    <?php foreach ($quizzes as $q): ?>
                        <tr class="quiz-table-row">
                            <td>
                                <span style="font-family: var(--font-mono); font-weight: 700; color: var(--text-muted);">#<?= (int)$q['id'] ?></span>
                            </td>
                            <td>
                                <strong class="quiz-row-title" style="font-size: 0.95rem; color: var(--text-primary);"><?= htmlspecialchars($q['title']) ?></strong>
                                <?php if (!empty($q['description'])): ?>
                                    <div class="quiz-row-desc" style="font-size: 0.82rem; color: var(--text-muted); max-width: 340px; margin-top: 0.2rem; line-height: 1.35;">
                                        <?= htmlspecialchars($q['description']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-info quiz-row-category"><?= htmlspecialchars($q['category'] ?? 'Web Engineering') ?></span>
                            </td>
                            <td style="text-align: center;">
                                <?php 
                                $diff = $q['difficulty'] ?? 'Intermediate';
                                $diffClass = 'badge-indigo';
                                if ($diff === 'Beginner') $diffClass = 'badge-emerald';
                                elseif ($diff === 'Advanced') $diffClass = 'badge-amber';
                                ?>
                                <span class="badge <?= $diffClass ?>" style="font-size: 0.72rem; font-weight: 700;">
                                    <?= htmlspecialchars($diff) ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <a href="<?= BASE_URL ?>/admin/questions?quiz_id=<?= $q['id'] ?>" class="badge badge-indigo" style="text-decoration: none; font-size: 0.78rem; font-weight: 700; padding: 0.3rem 0.65rem;" title="Click to view and edit questions">
                                    <?= (int)$q['question_count'] ?> Questions &rarr;
                                </a>
                            </td>
                            <td style="text-align: center; font-family: var(--font-mono); font-size: 0.9rem;">
                                <?= (int)$q['duration_minutes'] ?> mins
                            </td>
                            <td style="text-align: center; font-family: var(--font-mono); font-weight: 700; color: var(--text-secondary);">
                                <?= (float)$q['pass_percentage'] ?>%
                                <?php if ((float)($q['negative_marking'] ?? 0) > 0): ?>
                                    <div style="margin-top: 0.25rem;">
                                        <span class="badge badge-amber" style="font-size: 0.68rem; font-weight: 700;" title="Penalty per incorrect answer">
                                            -<?= number_format((float)$q['negative_marking'], 2) ?> Neg
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <div style="margin-top: 0.25rem;">
                                        <span class="badge" style="font-size: 0.68rem; color: var(--text-muted); background: #f1f5f9;">0.00 Neg</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge <?= $q['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $q['is_active'] ? 'Active (Published)' : 'Draft (Inactive)' ?>
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="<?= BASE_URL ?>/admin/questions?quiz_id=<?= $q['id'] ?>" class="btn btn-outline btn-sm" title="Configure Question Bank">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    <span>Questions</span>
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" onclick='openEditQuizModal(<?= json_encode($q, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' title="Edit Quiz Parameters">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    <span>Edit</span>
                                </button>
                                <form action="<?= BASE_URL ?>/admin/quizzes/delete" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to permanently delete this quiz and all its associated questions?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= $q['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete Quiz">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 3rem;">
                            <div style="color: var(--text-muted); font-size: 0.95rem;">
                                No examinations found. Click "+ Create New Quiz" to begin authoring.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Create Quiz -->
<div id="createQuizModal" class="modal">
    <div class="modal-content" style="max-width: 620px;">
        <div class="modal-header">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Create New Examination</h3>
                <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 0.15rem;">Set curriculum parameters and assessment rules</p>
            </div>
            <button type="button" class="close-btn" onclick="closeModal('createQuizModal')">&times;</button>
        </div>
        <form action="<?= BASE_URL ?>/admin/quizzes/create" method="POST">
            <div class="modal-body" style="padding: 1.5rem 1.75rem;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">

                <div class="form-group">
                    <label class="form-label" for="new-quiz-title">Quiz Title *</label>
                    <input type="text" id="new-quiz-title" name="title" class="form-control" placeholder="e.g. Distributed Database Systems &amp; Concurrency" required>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="new-quiz-category">Category</label>
                        <input type="text" id="new-quiz-category" name="category" class="form-control" placeholder="e.g. Web Engineering" value="Web Engineering">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="new-quiz-difficulty">Difficulty Level</label>
                        <select id="new-quiz-difficulty" name="difficulty" class="form-control">
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate" selected>Intermediate</option>
                            <option value="Advanced">Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="new-quiz-desc">Assessment Description</label>
                    <textarea id="new-quiz-desc" name="description" class="form-control" rows="2" placeholder="Briefly describe learning outcomes and tested topics..."></textarea>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="new-quiz-duration">Duration (Mins) *</label>
                        <input type="number" id="new-quiz-duration" name="duration_minutes" class="form-control" value="10" min="1" max="300" required>
                        <small style="font-size: 0.75rem; color: var(--text-muted);">Timed limit (1-300m)</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="new-quiz-pass">Passing Mark (%) *</label>
                        <input type="number" id="new-quiz-pass" name="pass_percentage" class="form-control" value="50" min="1" max="100" step="0.5" required>
                        <small style="font-size: 0.75rem; color: var(--text-muted);">Pass percentage</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="new-quiz-negative">Negative Marking</label>
                        <select id="new-quiz-negative" name="negative_marking" class="form-control">
                            <option value="0.00" selected>0.00 (No penalty)</option>
                            <option value="0.25">0.25 (1/4 mark)</option>
                            <option value="0.50">0.50 (1/2 mark)</option>
                            <option value="1.00">1.00 (1.0 mark)</option>
                        </select>
                        <small style="font-size: 0.75rem; color: var(--text-muted);">Per wrong answer</small>
                    </div>
                </div>
            </div>
            <div style="padding: 1.25rem 1.75rem; background: #f8fafc; display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid var(--surface-border);">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createQuizModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Examination</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Quiz -->
<div id="editQuizModal" class="modal">
    <div class="modal-content" style="max-width: 620px;">
        <div class="modal-header">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary);">Edit Examination Details</h3>
                <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 0.15rem;">Update title, category, duration, and publication status</p>
            </div>
            <button type="button" class="close-btn" onclick="closeModal('editQuizModal')">&times;</button>
        </div>
        <form action="<?= BASE_URL ?>/admin/quizzes/edit" method="POST">
            <div class="modal-body" style="padding: 1.5rem 1.75rem;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::getCsrfToken()) ?>">
                <input type="hidden" id="edit-quiz-id" name="id" value="">

                <div class="form-group">
                    <label class="form-label" for="edit-quiz-title">Quiz Title *</label>
                    <input type="text" id="edit-quiz-title" name="title" class="form-control" required>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="edit-quiz-category">Category</label>
                        <input type="text" id="edit-quiz-category" name="category" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit-quiz-difficulty">Difficulty</label>
                        <select id="edit-quiz-difficulty" name="difficulty" class="form-control">
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced">Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit-quiz-desc">Assessment Description</label>
                    <textarea id="edit-quiz-desc" name="description" class="form-control" rows="2"></textarea>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label" for="edit-quiz-duration">Duration (Mins) *</label>
                        <input type="number" id="edit-quiz-duration" name="duration_minutes" class="form-control" min="1" max="300" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit-quiz-pass">Pass Mark (%) *</label>
                        <input type="number" id="edit-quiz-pass" name="pass_percentage" class="form-control" min="1" max="100" step="0.5" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit-quiz-negative">Negative Marking</label>
                        <select id="edit-quiz-negative" name="negative_marking" class="form-control">
                            <option value="0.00">0.00 (No penalty)</option>
                            <option value="0.25">0.25 (1/4 mark)</option>
                            <option value="0.50">0.50 (1/2 mark)</option>
                            <option value="1.00">1.00 (1.0 mark)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 0.75rem; padding: 0.75rem 1rem; background: #f1f5f9; border-radius: var(--radius-md);">
                    <label style="display: flex; align-items: center; gap: 0.65rem; cursor: pointer; margin-bottom: 0;">
                        <input type="checkbox" id="edit-quiz-active" name="is_active" value="1" style="width: 18px; height: 18px; accent-color: var(--primary);">
                        <span style="font-weight: 700; color: var(--text-primary); font-size: 0.9rem;">Publish Quiz for Students (Active Status)</span>
                    </label>
                </div>
            </div>
            <div style="padding: 1.25rem 1.75rem; background: #f8fafc; display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid var(--surface-border);">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editQuizModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditQuizModal(quiz) {
    document.getElementById('edit-quiz-id').value = quiz.id;
    document.getElementById('edit-quiz-title').value = quiz.title;
    document.getElementById('edit-quiz-category').value = quiz.category || 'Web Engineering';
    document.getElementById('edit-quiz-difficulty').value = quiz.difficulty || 'Intermediate';
    document.getElementById('edit-quiz-desc').value = quiz.description || '';
    document.getElementById('edit-quiz-duration').value = quiz.duration_minutes;
    document.getElementById('edit-quiz-pass').value = quiz.pass_percentage;
    document.getElementById('edit-quiz-negative').value = parseFloat(quiz.negative_marking || 0).toFixed(2);
    document.getElementById('edit-quiz-active').checked = parseInt(quiz.is_active) === 1;
    openModal('editQuizModal');
}

function filterQuizzesTable() {
    const input = document.getElementById('quizSearchInput');
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.quiz-table-row');

    rows.forEach(row => {
        const title = row.querySelector('.quiz-row-title')?.textContent.toLowerCase() || '';
        const desc = row.querySelector('.quiz-row-desc')?.textContent.toLowerCase() || '';
        const cat = row.querySelector('.quiz-row-category')?.textContent.toLowerCase() || '';

        if (title.includes(filter) || desc.includes(filter) || cat.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
