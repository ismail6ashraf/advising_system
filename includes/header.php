<?php
/**
 * includes/header.php
 *
 * متغيرات لازم تكون معرّفة بالصفحة قبل ما تعمل include لهاد الملف:
 *   $base       = "../"  لو الصفحة جوا مجلد فرعي (advisors/, courses/...)
 *               = ""     لو الصفحة بالجذر (dashboard.php)
 *   $active     = اسم القسم الحالي، نفس قيم data-section بالأسفل
 *                 ("dashboard" | "students" | "courses" | "advisors" |
 *                  "departments" | "registrations" | "sessions" | "reports")
 *   $pageTitle  = عنوان الصفحة (اختياري)
 */
$base      = $base ?? "";
$active    = $active ?? "";
$pageTitle = $pageTitle ?? "لوحة التحكم";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?> | نظام الإرشاد الأكاديمي</title>
    <link rel="stylesheet" href="<?= $base ?>assets/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="app-shell">

    <!-- SIDEBAR ثابت بكل الصفحات -->
    <aside class="sidebar">
        <div class="brand"><i class="bi bi-mortarboard-fill"></i> <span>الإرشاد الأكاديمي</span></div>
        <nav>
            <a href="<?= $base ?>dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i><span>الرئيسية</span>
            </a>
            <a href="<?= $base ?>students/index.php" class="<?= $active === 'students' ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i><span>الطلاب</span>
            </a>
            <a href="<?= $base ?>courses/index.php" class="<?= $active === 'courses' ? 'active' : '' ?>">
                <i class="bi bi-journal-bookmark-fill"></i><span>المقررات</span>
            </a>
            <a href="<?= $base ?>advisors/index.php" class="<?= $active === 'advisors' ? 'active' : '' ?>">
                <i class="bi bi-person-badge-fill"></i><span>المرشدون</span>
            </a>
            <a href="<?= $base ?>departments/index.php" class="<?= $active === 'departments' ? 'active' : '' ?>">
                <i class="bi bi-building"></i><span>الأقسام</span>
            </a>
            <a href="<?= $base ?>registrations/index.php" class="<?= $active === 'registrations' ? 'active' : '' ?>">
                <i class="bi bi-clipboard-check-fill"></i><span>التسجيلات</span>
            </a>
            <a href="<?= $base ?>sessions/index.php" class="<?= $active === 'sessions' ? 'active' : '' ?>">
                <i class="bi bi-calendar-event-fill"></i><span>الجلسات</span>
            </a>
            <a href="<?= $base ?>reports/index.php" class="<?= $active === 'reports' ? 'active' : '' ?>">
                <i class="bi bi-bar-chart-fill"></i><span>التقارير</span>
            </a>
        </nav>
        <div class="logout">
            <a href="<?= $base ?>auth/logout.php"><i class="bi bi-box-arrow-right"></i><span>تسجيل الخروج</span></a>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <div class="user">
                <span><?= htmlspecialchars($_SESSION['user'] ?? '') ?></span>
                <div class="avatar"><?= mb_substr($_SESSION['user'] ?? '?', 0, 1) ?></div>
            </div>
        </div>

        <div class="dashboard">