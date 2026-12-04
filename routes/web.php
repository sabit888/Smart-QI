<?php
/**
 * Application Web & API Routes
 * Mapped cleanly outside public/ following industry MVC standards.
 *
 * @var Router $router
 */

// Public Landing & Authentication
$router->get('/',                      ['HomeController', 'index']);
$router->get('/leaderboard',           ['HomeController', 'leaderboard']);
$router->get('/login',                 ['AuthController', 'showLogin']);
$router->post('/login',                ['AuthController', 'login']);
$router->get('/register',              ['AuthController', 'showRegister']);
$router->post('/register',             ['AuthController', 'register']);
$router->get('/logout',                ['AuthController', 'logout']);

// Password Reset Flow
$router->get('/forgot-password',       ['AuthController', 'showForgotPassword']);
$router->post('/forgot-password',      ['AuthController', 'sendResetCode']);
$router->get('/verify-reset-code',     ['AuthController', 'showVerifyCode']);
$router->post('/verify-reset-code',    ['AuthController', 'verifyResetCode']);
$router->get('/reset-password',        ['AuthController', 'showResetPassword']);
$router->post('/reset-password',       ['AuthController', 'resetPassword']);

// Admin Portal (Role-based access)
$router->get('/admin/dashboard',        ['AdminController', 'dashboard']);
$router->get('/admin/quizzes',          ['AdminController', 'quizzes']);
$router->post('/admin/quizzes/create',  ['AdminController', 'createQuiz']);
$router->post('/admin/quizzes/edit',    ['AdminController', 'editQuiz']);
$router->post('/admin/quizzes/delete',  ['AdminController', 'deleteQuiz']);

$router->get('/admin/questions',        ['AdminController', 'questions']);
$router->post('/admin/questions/create',['AdminController', 'createQuestion']);
$router->post('/admin/questions/edit',  ['AdminController', 'editQuestion']);
$router->post('/admin/questions/delete',['AdminController', 'deleteQuestion']);

$router->get('/admin/results',          ['AdminController', 'results']);

// Student Portal (Role-based access)
$router->get('/student/dashboard',     ['StudentController', 'dashboard']);
$router->get('/student/quizzes',       ['StudentController', 'quizzes']);
$router->get('/exam/take',             ['StudentController', 'takeExam']);
$router->get('/student/results',       ['StudentController', 'results']);
$router->get('/student/results/view',  ['StudentController', 'resultView']);

// Publicly Verifiable Academic Certificate
$router->get('/certificate',           ['CertificateController', 'viewCertificate']);

// REST / JSON Web API Endpoints
$router->post('/api/quiz/submit',      ['ApiController', 'submitQuiz']);
$router->post('/api/theme/toggle',     ['ApiController', 'toggleTheme']);
$router->get('/api/leaderboard',       ['ApiController', 'leaderboard']);
$router->get('/api/quizzes',           ['ApiController', 'quizzes']);
