<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/functions.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$appRoot = APP_ROOT;

$pageTitle = $pageTitle ?? 'Enrollment System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Enrollment System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($appRoot) ?>assets/css/style.css">
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <header class="mobile-topbar">
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="sidebar">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="mobile-topbar-title">
            <strong>EnrollSys</strong>
            <span><?= e($pageTitle) ?></span>
        </div>
        <span class="mobile-term"><?= e(currentTerm()) ?></span>
    </header>

    <div class="app-layout">
        <aside class="sidebar" id="sidebar">
            <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Close navigation menu">&times;</button>
            <div class="sidebar-brand">
                <div class="brand-icon">E</div>
                <div>
                    <strong>EnrollSys</strong>
                    <span>School Enrollment</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="<?= e($appRoot) ?>index.php" class="nav-item <?= $currentPage === 'index' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9632;</span> Dashboard
                </a>
                <a href="<?= e($appRoot) ?>students/index.php" class="nav-item <?= str_contains($_SERVER['PHP_SELF'], '/students/') ? 'active' : '' ?>">
                    <span class="nav-icon">&#9786;</span> Students
                </a>
                <div class="nav-section">Enrollment Process</div>
                <a href="<?= e($appRoot) ?>enrollment/evaluation.php" class="nav-item <?= str_contains($_SERVER['PHP_SELF'], 'evaluation') ? 'active' : '' ?>">
                    <span class="nav-icon">&#9998;</span> Evaluation
                </a>
                <a href="<?= e($appRoot) ?>enrollment/accounting.php" class="nav-item <?= str_contains($_SERVER['PHP_SELF'], 'accounting') ? 'active' : '' ?>">
                    <span class="nav-icon">&#8369;</span> Accounting
                </a>
                <a href="<?= e($appRoot) ?>enrollment/clearance.php" class="nav-item <?= str_contains($_SERVER['PHP_SELF'], 'clearance') ? 'active' : '' ?>">
                    <span class="nav-icon">&#10003;</span> Clearance
                </a>
                <a href="<?= e($appRoot) ?>enrollment/registrar.php" class="nav-item <?= str_contains($_SERVER['PHP_SELF'], 'registrar') ? 'active' : '' ?>">
                    <span class="nav-icon">&#128196;</span> Registrar
                </a>
                <a href="<?= e($appRoot) ?>enrollment/status.php" class="nav-item <?= str_contains($_SERVER['PHP_SELF'], 'status') ? 'active' : '' ?>">
                    <span class="nav-icon">&#128202;</span> Enrollment Status
                </a>
            </nav>
            <div class="sidebar-footer">
                <span class="term-badge"><?= e(currentTerm()) ?></span>
            </div>
        </aside>
        <main class="main-content">
            <?php $flash = getFlash(); if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>
