<?php
$currentUser = Session::get('user');
$flashSuccess = Session::getFlash('success');
$flashError = Session::getFlash('error');
$csrfToken = Session::getCsrfToken();
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
$activeTheme = Session::getTheme(); // Lab 5 Cookie theme state
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($activeTheme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="base-url" content="<?= BASE_URL ?>">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' . APP_NAME : APP_NAME ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/favicon.svg">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?= BASE_URL ?>/" class="nav-brand">
            <div class="brand-icon-wrapper">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
                </svg>
            </div>
            <span class="brand-title">SMART QI</span>
            <?php if ($currentUser && $currentUser['role'] === 'admin'): ?>
                <span class="admin-nav-badge">Admin</span>
            <?php endif; ?>
        </a>

        <div class="nav-menu">
            <?php if ($currentUser): ?>
                <?php if ($currentUser['role'] === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link <?= str_contains($currentUri, '/admin/dashboard') ? 'active' : '' ?>">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Dashboard
                    </a>
                    <a href="<?= BASE_URL ?>/admin/quizzes" class="nav-link <?= str_contains($currentUri, '/admin/quizzes') || str_contains($currentUri, '/admin/questions') ? 'active' : '' ?>">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        Manage Quizzes
                    </a>
                    <a href="<?= BASE_URL ?>/admin/results" class="nav-link <?= str_contains($currentUri, '/admin/results') ? 'active' : '' ?>">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                        Exam Reports
                    </a>
                    <a href="<?= BASE_URL ?>/leaderboard" class="nav-link <?= str_contains($currentUri, '/leaderboard') ? 'active' : '' ?>">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        Leaderboard
                    </a>
                    <a href="<?= BASE_URL ?>/" class="nav-link <?= ($currentUri === '/' || str_ends_with($currentUri, 'public/')) ? 'active' : '' ?>" title="View Student Portal">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Student View
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/" class="nav-link <?= $currentUri === '/' || str_ends_with($currentUri, 'public/') ? 'active' : '' ?>">Home</a>
                    <a href="<?= BASE_URL ?>/student/dashboard" class="nav-link <?= str_contains($currentUri, '/student/dashboard') ? 'active' : '' ?>">Dashboard</a>
                    <a href="<?= BASE_URL ?>/student/quizzes" class="nav-link <?= str_contains($currentUri, '/student/quizzes') || str_contains($currentUri, '/exam/take') ? 'active' : '' ?>">Exams</a>
                    <a href="<?= BASE_URL ?>/student/results" class="nav-link <?= str_contains($currentUri, '/student/results') ? 'active' : '' ?>">My Results</a>
                    <a href="<?= BASE_URL ?>/leaderboard" class="nav-link <?= str_contains($currentUri, '/leaderboard') ? 'active' : '' ?>">Leaderboard</a>
                    <a href="<?= BASE_URL ?>/certificate" class="nav-link <?= str_contains($currentUri, '/certificate') ? 'active' : '' ?>">Verify Certificate</a>
                <?php endif; ?>

                <div class="user-profile-badge">
                    <div class="user-avatar-circle">
                        <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
                    </div>
                    <div class="user-meta">
                        <span class="user-name"><?= htmlspecialchars($currentUser['name']) ?></span>
                        <span class="role-tag role-<?= $currentUser['role'] ?>"><?= ucfirst($currentUser['role']) ?></span>
                    </div>
                    <a href="<?= BASE_URL ?>/logout" class="btn btn-outline btn-sm logout-btn" title="Sign out of account">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Sign Out</span>
                    </a>
                </div>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/" class="nav-link <?= $currentUri === '/' || str_ends_with($currentUri, 'public/') ? 'active' : '' ?>">Home</a>
                <a href="<?= BASE_URL ?>/leaderboard" class="nav-link <?= str_contains($currentUri, '/leaderboard') ? 'active' : '' ?>">Leaderboard</a>
                <a href="<?= BASE_URL ?>/certificate" class="nav-link <?= str_contains($currentUri, '/certificate') ? 'active' : '' ?>">Verify Certificate</a>
                <a href="<?= BASE_URL ?>/login" class="btn btn-secondary btn-sm" style="white-space: nowrap;">Sign In</a>
                <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-sm" style="white-space: nowrap;">Register</a>
            <?php endif; ?>

            <!-- Theme Switcher -->
            <button id="themeToggleBtn" class="theme-toggle-btn" type="button" title="Toggle Theme" onclick="toggleThemeMode()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="5"/>
                    <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                </svg>
            </button>
        </div>
    </div>
</nav>

<div class="container main-content">
    <?php if ($flashSuccess): ?>
        <div class="alert alert-success">
            <span><?= htmlspecialchars($flashSuccess) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-danger">
            <span><?= htmlspecialchars($flashError) ?></span>
        </div>
    <?php endif; ?>
