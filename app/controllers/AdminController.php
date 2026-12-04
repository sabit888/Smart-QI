<?php
/**
 * Admin Controller
 * Manages Quiz CRUD (Entity 1) and Question CRUD (Entity 2), as well as exam monitoring.
 */

require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/models/Quiz.php';
require_once APP_ROOT . '/models/Question.php';
require_once APP_ROOT . '/models/Result.php';
require_once APP_ROOT . '/models/User.php';

class AdminController extends Controller {
    private Quiz $quizModel;
    private Question $questionModel;
    private Result $resultModel;
    private User $userModel;

    public function __construct() {
        AuthMiddleware::requireAdmin();
        $this->quizModel = new Quiz();
        $this->questionModel = new Question();
        $this->resultModel = new Result();
        $this->userModel = new User();
    }

    public function dashboard(): void {
        $stats = [
            'totalQuizzes'   => $this->quizModel->countAll(),
            'totalQuestions' => $this->questionModel->countAll(),
            'totalStudents'  => $this->userModel->countStudents(),
            'totalAttempts'  => $this->resultModel->countTotalAttempts()
        ];

        $recentResults = array_slice($this->resultModel->getAllForAdmin(), 0, 5);

        $this->view('admin/dashboard', [
            'pageTitle'     => 'Admin Dashboard',
            'stats'         => $stats,
            'recentResults' => $recentResults
        ]);
    }

    // ========================================================
    // Entity 1 CRUD: Quizzes
    // ========================================================

    public function quizzes(): void {
        $quizzes = $this->quizModel->getAll();
        $this->view('admin/quizzes', [
            'pageTitle' => 'Manage Quizzes',
            'quizzes'   => $quizzes
        ]);
    }

    public function createQuiz(): void {
        $this->verifyCsrf();

        $title = $this->sanitize($_POST['title'] ?? '');
        $category = $this->sanitize($_POST['category'] ?? 'Web Engineering');
        $difficulty = in_array($_POST['difficulty'] ?? '', ['Beginner', 'Intermediate', 'Advanced'], true) ? $_POST['difficulty'] : 'Intermediate';
        $description = $this->sanitize($_POST['description'] ?? '');
        $duration = (int) ($_POST['duration_minutes'] ?? 10);
        $passPercentage = (float) ($_POST['pass_percentage'] ?? 50.0);
        $negativeMarking = max(0.0, min(2.0, (float) ($_POST['negative_marking'] ?? 0.0)));

        if (empty($title)) {
            Session::setFlash('error', 'Quiz title cannot be empty.');
            $this->redirect('/admin/quizzes');
        }

        if ($duration < 1 || $duration > 300) {
            Session::setFlash('error', 'Duration must be between 1 and 300 minutes.');
            $this->redirect('/admin/quizzes');
        }

        if ($passPercentage < 1.0 || $passPercentage > 100.0) {
            Session::setFlash('error', 'Pass percentage must be between 1% and 100%.');
            $this->redirect('/admin/quizzes');
        }

        $admin = Session::get('user');
        $this->quizModel->create($title, $description, $duration, $passPercentage, $admin['id'], $category, $difficulty, $negativeMarking);

        Session::setFlash('success', 'New Quiz created successfully!');
        $this->redirect('/admin/quizzes');
    }

    public function editQuiz(): void {
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $title = $this->sanitize($_POST['title'] ?? '');
        $category = $this->sanitize($_POST['category'] ?? 'Web Engineering');
        $difficulty = in_array($_POST['difficulty'] ?? '', ['Beginner', 'Intermediate', 'Advanced'], true) ? $_POST['difficulty'] : 'Intermediate';
        $description = $this->sanitize($_POST['description'] ?? '');
        $duration = (int) ($_POST['duration_minutes'] ?? 10);
        $passPercentage = (float) ($_POST['pass_percentage'] ?? 50.0);
        $negativeMarking = max(0.0, min(2.0, (float) ($_POST['negative_marking'] ?? 0.0)));
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($id <= 0 || empty($title)) {
            Session::setFlash('error', 'Quiz title cannot be empty.');
            $this->redirect('/admin/quizzes');
        }

        if ($duration < 1 || $duration > 300) {
            Session::setFlash('error', 'Duration must be between 1 and 300 minutes.');
            $this->redirect('/admin/quizzes');
        }

        if ($passPercentage < 1.0 || $passPercentage > 100.0) {
            Session::setFlash('error', 'Pass percentage must be between 1% and 100%.');
            $this->redirect('/admin/quizzes');
        }

        $this->quizModel->update($id, $title, $description, $duration, $passPercentage, $isActive, $category, $difficulty, $negativeMarking);

        Session::setFlash('success', 'Quiz updated successfully!');
        $this->redirect('/admin/quizzes');
    }

    public function deleteQuiz(): void {
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->quizModel->delete($id);
            Session::setFlash('success', 'Quiz and associated questions deleted successfully.');
        } else {
            Session::setFlash('error', 'Invalid Quiz ID.');
        }
        $this->redirect('/admin/quizzes');
    }

    // ========================================================
    // Entity 2 CRUD: Questions
    // ========================================================

    public function questions(): void {
        $quizId = (int) ($_GET['quiz_id'] ?? 0);
        $quiz = $this->quizModel->getById($quizId);

        if (!$quiz) {
            Session::setFlash('error', 'Please select a valid quiz to manage questions.');
            $this->redirect('/admin/quizzes');
        }

        $questions = $this->questionModel->getByQuizId($quizId);

        $this->view('admin/questions', [
            'pageTitle' => 'Questions for: ' . htmlspecialchars($quiz['title']),
            'quiz'      => $quiz,
            'questions' => $questions
        ]);
    }

    public function createQuestion(): void {
        $this->verifyCsrf();

        $quizId = (int) ($_POST['quiz_id'] ?? 0);
        $quiz = $this->quizModel->getById($quizId);
        if (!$quiz) {
            Session::setFlash('error', 'The target quiz does not exist.');
            $this->redirect('/admin/quizzes');
        }

        $text = $this->sanitize($_POST['question_text'] ?? '');
        $optA = $this->sanitize($_POST['option_a'] ?? '');
        $optB = $this->sanitize($_POST['option_b'] ?? '');
        $optC = $this->sanitize($_POST['option_c'] ?? '');
        $optD = $this->sanitize($_POST['option_d'] ?? '');
        $correct = strtoupper(trim($_POST['correct_option'] ?? ''));
        $marks = max(1, min(50, (int) ($_POST['marks'] ?? 1)));
        $explanation = $this->sanitize($_POST['explanation'] ?? '');

        if (empty($text) || empty($optA) || empty($optB) || empty($optC) || empty($optD) || !in_array($correct, ['A', 'B', 'C', 'D'], true)) {
            Session::setFlash('error', 'All question fields and a valid correct option (A, B, C, or D) are required.');
            $this->redirect("/admin/questions?quiz_id={$quizId}");
        }

        $this->questionModel->create($quizId, $text, $optA, $optB, $optC, $optD, $correct, $marks, $explanation);

        Session::setFlash('success', 'Question added successfully.');
        $this->redirect("/admin/questions?quiz_id={$quizId}");
    }

    public function editQuestion(): void {
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $quizId = (int) ($_POST['quiz_id'] ?? 0);
        $text = $this->sanitize($_POST['question_text'] ?? '');
        $optA = $this->sanitize($_POST['option_a'] ?? '');
        $optB = $this->sanitize($_POST['option_b'] ?? '');
        $optC = $this->sanitize($_POST['option_c'] ?? '');
        $optD = $this->sanitize($_POST['option_d'] ?? '');
        $correct = strtoupper(trim($_POST['correct_option'] ?? ''));
        $marks = max(1, min(50, (int) ($_POST['marks'] ?? 1)));
        $explanation = $this->sanitize($_POST['explanation'] ?? '');

        if ($id <= 0 || empty($text) || empty($optA) || empty($optB) || empty($optC) || empty($optD) || !in_array($correct, ['A', 'B', 'C', 'D'], true)) {
            Session::setFlash('error', 'All question fields and a valid correct option (A, B, C, or D) are required.');
            $this->redirect("/admin/questions?quiz_id={$quizId}");
        }

        $this->questionModel->update($id, $text, $optA, $optB, $optC, $optD, $correct, $marks, $explanation);

        Session::setFlash('success', 'Question updated successfully.');
        $this->redirect("/admin/questions?quiz_id={$quizId}");
    }

    public function deleteQuestion(): void {
        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $quizId = (int) ($_POST['quiz_id'] ?? 0);

        if ($id > 0) {
            $this->questionModel->delete($id);
            Session::setFlash('success', 'Question deleted successfully.');
        } else {
            Session::setFlash('error', 'Invalid question ID.');
        }
        $this->redirect("/admin/questions?quiz_id={$quizId}");
    }

    // ========================================================
    // Results & Audit
    // ========================================================

    public function results(): void {
        $quizId = isset($_GET['quiz_id']) && (int)$_GET['quiz_id'] > 0 ? (int)$_GET['quiz_id'] : null;
        
        $quizzes = $this->quizModel->getAll();
        $participationStats = $this->resultModel->getQuizParticipationStats();
        $results = $this->resultModel->getAllForAdmin($quizId);

        $selectedQuiz = null;
        if ($quizId) {
            $selectedQuiz = $this->quizModel->getById($quizId);
        }

        $this->view('admin/results', [
            'pageTitle'          => 'Exam Reports & Participation Analysis',
            'results'            => $results,
            'quizzes'            => $quizzes,
            'participationStats' => $participationStats,
            'selectedQuizId'     => $quizId,
            'selectedQuiz'       => $selectedQuiz
        ]);
    }
}
