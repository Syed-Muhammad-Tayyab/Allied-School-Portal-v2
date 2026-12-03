<?php
// Allied School Portal — Header Component Template
// Path: includes/header.php
// Developed by Syed Muhammad Tayyab

require_once dirname(__DIR__) . '/config/db.php';
startSecureSession();
$__user    = currentAdmin();
$__student = currentStudent();
$__json    = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(isset($pageTitle) ? $pageTitle : 'Allied School Portal', ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="Allied School Portal — announcements, classes, notes, admissions and fee challans in one place.">
    <meta name="author" content="Syed Muhammad Tayyab">
    <meta name="theme-color" content="#0a1628">
    <link rel="manifest" href="manifest.json">
    <link rel="icon" type="image/svg+xml" href="app-icon.svg">
    <link rel="apple-touch-icon" href="app-icon.svg">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Allied School">
    <script>
        // Apply theme immediately to prevent flash
        (function() {
            var t = localStorage.getItem('allied_theme');
            if (t) {
                document.documentElement.setAttribute('data-pending-theme', t);
                document.addEventListener('DOMContentLoaded', function() {
                    document.body.setAttribute('data-theme', t);
                });
            }
        })();

        // Securely inject Server-Side Sessions directly into JavaScript execution context
        window.currentUser = <?php echo $__user ? json_encode($__user, $__json) : 'null'; ?>;
        window.currentStudent = <?php echo $__student ? json_encode($__student, $__json) : 'null'; ?>;
        window.csrfToken = <?php echo json_encode($_SESSION['csrf']); ?>;
    </script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-3d.js"></script>
</head>
<body data-theme="light">

    <div id="loader">
        <div class="loader-sphere"></div>
        <div class="loader-text">ALLIED SCHOOL</div>
    </div>
    <div id="hamburger" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</div>

    <nav id="sidebar">
        <div class="logo"><i class="fa-solid fa-school-flag"></i> Allied School</div>
        <a class="nav-link" data-page="dashboard"><i class="fa-solid fa-border-all"></i> Dashboard <span class="badge" id="sidebar-role-badge">Guest</span></a>
        <a class="nav-link" data-page="announcements"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
        <a class="nav-link" data-page="news"><i class="fa-regular fa-newspaper"></i> News</a>
        <a class="nav-link" data-page="teachers"><i class="fa-solid fa-chalkboard-user"></i> Teachers</a>
        <a class="nav-link" data-page="classes"><i class="fa-solid fa-school"></i> Classes</a>
        <a class="nav-link" data-page="papers"><i class="fa-regular fa-file-lines"></i> Past Papers</a>
        <a class="nav-link" data-page="notes"><i class="fa-solid fa-book-open"></i> Notes</a>
        <a class="nav-link" data-page="sports"><i class="fa-solid fa-futbol"></i> Sports</a>
        <a class="nav-link" data-page="admissions"><i class="fa-solid fa-id-card"></i> Admissions</a>
        <a class="nav-link" data-page="campus"><i class="fa-solid fa-building-columns"></i> Campus</a>
        <a class="nav-link" data-page="buses"><i class="fa-solid fa-bus"></i> Buses</a>
        <a class="nav-link" data-page="gaming"><i class="fa-solid fa-gamepad"></i> Gaming</a>
        <a class="nav-link" data-page="students" id="nav-students"><i class="fa-solid fa-user-graduate"></i> Students</a>
        <a class="nav-link" data-page="challan" id="nav-challan"><i class="fa-solid fa-file-invoice-dollar"></i> Fee Challan</a>
        <a class="nav-link" data-page="inbox" id="nav-inbox"><i class="fa-solid fa-inbox"></i> Inbox <span class="badge" id="inbox-badge" style="display:none;">0</span></a>
        <button class="btn btn-ghost sidebar-auth-btn" id="sidebar-auth-btn" onclick="sidebarAuthClick()"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
        <button id="install-btn" class="btn btn-primary" style="display:none;margin:10px 12px 0;">Install App</button>
        <div class="theme-palette">
            <button class="theme-toggle-btn" id="themes-toggle-btn" onclick="toggleThemesPanel()"><i class="fa-solid fa-palette"></i> Themes <span id="themes-arrow">▾</span></button>
            <div class="themes-panel" id="themes-panel">
                <div class="theme-btn" data-theme="light"><i class="fa-solid fa-sun"></i> Light</div>
                <div class="theme-btn" data-theme="dark"><i class="fa-solid fa-moon"></i> Dark</div>
            </div>
        </div>
        <div class="sidebar-credit">Developed by <strong>Syed Muhammad Tayyab</strong></div>
    </nav>
