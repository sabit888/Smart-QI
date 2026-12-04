<?php
/**
 * API Controller
 * Implements Web API endpoint returning JSON (Task 3 - Q6)
 * Consumed by JavaScript fetch() on the client-side for dynamic exam submission.
 */

require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/models/Quiz.php';
require_once APP_ROOT . '/models/Question.php';
require_once APP_ROOT . '/models/Result.php';

class ApiController extends Controller {
    private Quiz $quizModel;
    private Question $questionModel;
    private Result $resultModel;

    public function __construct() {
        $this->quizModel = new Quiz();
        $this->questionModel = new Question();
        $this->resultModel = new Result();
    }

    /**
     * Submit Exam Endpoint
     * Route: POST /api/quiz/submit
     * Expected Input: JSON payload { quiz_id: int, answers: { [question_id]: "A"|"B"|"C"|"D" }, time_taken: int }
     */
    public function submitQuiz(): void {
        $user = Session::get('user');
        if (!$user) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Unauthorized. Please sign in to submit your exam.'
            ], 401);
        }

        // Read raw JSON from request body or fallback to POST
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        if (!$data && !empty($_POST)) {
            $data = $_POST;
        }

        if (!$data || !isset($data['quiz_id'])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Invalid exam submission payload received.'
            ], 400);
        }

        // CSRF Token Validation
        $csrfToken = $data['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!Session::validateCsrfToken($csrfToken)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'CSRF verification failed or session expired. Please refresh the page.'
            ], 403);
        }

        $quizId = (int) $data['quiz_id'];
        $submittedAnswers = $data['answers'] ?? [];
        $timeTaken = max(0, (int) ($data['time_taken'] ?? 0));

        // Deduplicate rapid double submissions (within 6 seconds)
        $recent = $this->resultModel->getRecentSubmission($user['id'], $quizId, 6);
        if ($recent) {
            $this->jsonResponse([
                'success'         => true,
                'message'         => 'Exam submitted successfully.',
                'result_id'       => (int) $recent['id'],
                'total_questions' => (int) $recent['total_questions'],
                'correct_answers' => (int) $recent['correct_answers'],
                'score_percentage'=> (float) $recent['score_percentage'],
                'status'          => $recent['status'],
                'redirect_url'    => BASE_URL . "/student/results/view?id=" . (int) $recent['id']
            ], 200);
        }

        $quiz = $this->quizModel->getById($quizId);
        if (!$quiz) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'The submitted quiz does not exist.'
            ], 404);
        }

        // Fetch official answer keys and marks from database
        $questions = $this->questionModel->getByQuizId($quizId);
        $totalQuestions = count($questions);

        if ($totalQuestions === 0) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'This quiz has no questions.'
            ], 400);
        }

        $correctCount = 0;
        $incorrectCount = 0;
        $unansweredCount = 0;
        $earnedMarks = 0.0;
        $totalMarks = 0.0;
        $answerAudit = [];

        $negativeMarkingRate = (float)($quiz['negative_marking'] ?? 0.0);

        foreach ($questions as $q) {
            $qid = (int) $q['id'];
            $qMarks = max(1, (int) ($q['marks'] ?? 1));
            $totalMarks += $qMarks;

            $selectedOpt = isset($submittedAnswers[$qid]) ? strtoupper(trim((string)$submittedAnswers[$qid])) : null;
            if (!in_array($selectedOpt, ['A', 'B', 'C', 'D'], true)) {
                $selectedOpt = null;
            }

            if ($selectedOpt === null) {
                $unansweredCount++;
                $isCorrect = 0;
            } elseif ($selectedOpt === strtoupper($q['correct_option'])) {
                $correctCount++;
                $earnedMarks += $qMarks;
                $isCorrect = 1;
            } else {
                $incorrectCount++;
                $isCorrect = 0;
            }

            $answerAudit[] = [
                'question_id'     => $qid,
                'selected_option' => $selectedOpt,
                'is_correct'      => $isCorrect
            ];
        }

        // 10 Minute School Style Negative Marking Deduction
        $negativeMarksDeducted = round($incorrectCount * $negativeMarkingRate, 2);
        $netMarks = max(0.0, round($earnedMarks - $negativeMarksDeducted, 2));

        $scorePercentage = $totalMarks > 0 ? round(($netMarks / $totalMarks) * 100, 2) : 0.0;
        $status = ($scorePercentage >= (float) $quiz['pass_percentage']) ? 'Passed' : 'Failed';

        // 10MS Feature: Academic Certificate UID generation if passed
        $certificateId = null;
        if ($status === 'Passed') {
            $certificateId = 'SQI-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        }

        // Record attempt in database
        try {
            $resultId = $this->resultModel->recordAttempt(
                $user['id'],
                $quizId,
                $totalQuestions,
                $correctCount,
                $scorePercentage,
                $status,
                $timeTaken,
                $answerAudit,
                $incorrectCount,
                $unansweredCount,
                $negativeMarksDeducted,
                $netMarks,
                $totalMarks,
                $certificateId,
                $user['name'] ?? ''
            );

            // Respond with clean JSON
            $this->jsonResponse([
                'success'         => true,
                'message'         => 'Exam submitted successfully.',
                'result_id'       => $resultId,
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctCount,
                'incorrect_count' => $incorrectCount,
                'unanswered_count'=> $unansweredCount,
                'negative_deducted'=> $negativeMarksDeducted,
                'earned_marks'    => $netMarks,
                'total_marks'     => $totalMarks,
                'score_percentage'=> $scorePercentage,
                'status'          => $status,
                'certificate_id'  => $certificateId,
                'redirect_url'    => BASE_URL . "/student/results/view?id=" . $resultId
            ], 200);

        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'An error occurred while saving your exam results. Please contact support.'
            ], 500);
        }
    }

    /**
     * Theme Toggle Endpoint (Lab 5 Practical Exercise 3: Cookie-Based Theme Switcher)
     * Route: POST /api/theme/toggle
     */
    public function toggleTheme(): void {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        $newTheme = ($data['theme'] ?? '') === 'dark' ? 'dark' : 'light';

        Session::setTheme($newTheme);

        $this->jsonResponse([
            'success'   => true,
            'theme'     => $newTheme,
            'message'   => "Theme preference saved to persistent 30-day cookie."
        ], 200);
    }

    /**
     * REST API Endpoint for Leaderboard (Web API Lecture 10)
     * Route: GET /api/leaderboard?quiz_id=X
     */
    public function leaderboard(): void {
        // Enforce GET method check using slide switch statement
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $quizId = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : null;
                $rankings = $this->resultModel->getLeaderboard($quizId);
                $this->jsonResponse([
                    'success'   => true,
                    'count'     => count($rankings),
                    'rankings'  => $rankings
                ], 200);
                break;
            default:
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Method Not Allowed'
                ], 405);
                break;
        }
    }

    /**
     * REST API Endpoint for Quizzes List (Web API Lecture 10)
     * Route: GET /api/quizzes
     */
    public function quizzes(): void {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $quizzes = $this->quizModel->getActiveQuizzes();
                $this->jsonResponse([
                    'success' => true,
                    'total'   => count($quizzes),
                    'quizzes' => $quizzes
                ], 200);
                break;
            default:
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Method Not Allowed'
                ], 405);
                break;
        }
    }
}
