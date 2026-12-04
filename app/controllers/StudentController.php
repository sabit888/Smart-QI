<?php
/**
 * Student Controller
 * Manages student interactions: dashboard, taking exams, viewing scores.
 */

require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/models/Quiz.php';
require_once APP_ROOT . '/models/Question.php';
require_once APP_ROOT . '/models/Result.php';

class StudentController extends Controller {
    private Quiz $quizModel;
    private Question $questionModel;
    private Result $resultModel;

    public function __construct() {
        AuthMiddleware::requireStudent();
        $this->quizModel = new Quiz();
        $this->questionModel = new Question();
        $this->resultModel = new Result();
    }

    public function dashboard(): void {
        $user = Session::get('user');
        $myAttempts = $this->resultModel->getByUserId($user['id']);
        $availableQuizzes = $this->quizModel->getActiveQuizzes();
        $passedCount = count(array_filter($myAttempts, fn($a) => $a['status'] === 'Passed'));
        $avgScore = count($myAttempts) > 0 ? round(array_sum(array_column($myAttempts, 'score_percentage')) / count($myAttempts), 1) : 0.0;

        $this->view('student/dashboard', [
            'pageTitle'        => 'Student Dashboard',
            'user'             => $user,
            'attemptsCount'    => count($myAttempts),
            'availableCount'   => count($availableQuizzes),
            'passedCount'      => $passedCount,
            'avgScore'         => $avgScore,
            'recentAttempts'   => array_slice($myAttempts, 0, 5),
            'availableQuizzes' => array_slice($availableQuizzes, 0, 4)
        ]);
    }

    public function quizzes(): void {
        $quizzes = $this->quizModel->getActiveQuizzes();
        $this->view('student/quizzes', [
            'pageTitle' => 'Available Exams & Quizzes',
            'quizzes'   => $quizzes
        ]);
    }

    public function takeExam(): void {
        $quizId = (int) ($_GET['id'] ?? ($_GET['quiz_id'] ?? ($_POST['id'] ?? ($_POST['quiz_id'] ?? 0))));
        $quiz = $this->quizModel->getById($quizId);

        if (!$quiz || !$quiz['is_active']) {
            Session::setFlash('error', 'The requested exam is not available.');
            $this->redirect('/student/quizzes');
        }

        $questions = $this->questionModel->getByQuizId($quizId);

        if (empty($questions)) {
            Session::setFlash('error', 'This quiz does not have any questions configured yet.');
            $this->redirect('/student/quizzes');
        }

        $this->view('student/take_exam', [
            'pageTitle' => 'Exam: ' . htmlspecialchars($quiz['title']),
            'quiz'      => $quiz,
            'questions' => $questions
        ]);
    }

    public function results(): void {
        $user = Session::get('user');
        $attempts = $this->resultModel->getByUserId($user['id']);

        $this->view('student/results', [
            'pageTitle' => 'My Exam Results',
            'attempts'  => $attempts
        ]);
    }

    public function resultView(): void {
        $resultId = (int) ($_GET['id'] ?? 0);
        $user = Session::get('user');
        $result = $this->resultModel->getById($resultId);

        if (!$result || ($user['role'] !== 'admin' && $result['user_id'] != $user['id'])) {
            Session::setFlash('error', 'Result record not found or access denied.');
            $this->redirect('/student/results');
        }

        $breakdown = $this->resultModel->getBreakdown($resultId);

        $this->view('student/result_view', [
            'pageTitle' => 'Exam Result Breakdown',
            'result'    => $result,
            'breakdown' => $breakdown
        ]);
    }

    /**
     * Verified Academic Certificate Forwarder
     * Route: /student/certificate -> /certificate
     */
    public function certificate(): void {
        $resultId = (int) ($_GET['id'] ?? 0);
        $certCode = trim($_GET['code'] ?? '');
        if (!empty($certCode)) {
            $this->redirect('/certificate?code=' . urlencode($certCode));
        } elseif ($resultId > 0) {
            $this->redirect('/certificate?id=' . $resultId);
        } else {
            $this->redirect('/student/results');
        }
    }
}
