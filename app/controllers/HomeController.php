<?php
/**
 * Home Controller
 */

require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/models/Quiz.php';
require_once APP_ROOT . '/models/Result.php';

class HomeController extends Controller {
    public function index(): void {
        $quizModel = new Quiz();
        $activeQuizzes = $quizModel->getActiveQuizzes();

        $this->view('home/index', [
            'pageTitle' => 'Home',
            'quizzes'   => $activeQuizzes
        ]);
    }

    /**
     * Public Leaderboard View
     * Demonstrates PHP Associative Array Sorting and key=>value traversal (Lecture 4)
     */
    public function leaderboard(): void {
        $quizModel = new Quiz();
        $resultModel = new Result();

        $quizId = isset($_GET['quiz_id']) && (int)$_GET['quiz_id'] > 0 ? (int)$_GET['quiz_id'] : null;
        $allQuizzes = $quizModel->getActiveQuizzes();
        $rankings = $resultModel->getLeaderboard($quizId);

        $this->view('home/leaderboard', [
            'pageTitle'    => 'Academic Leaderboard & Rankings',
            'quizzes'      => $allQuizzes,
            'selectedQuiz' => $quizId,
            'rankings'     => $rankings
        ]);
    }
}
