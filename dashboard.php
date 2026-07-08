<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

// Counts
$students      = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$courses       = $conn->query("SELECT COUNT(*) as total FROM courses")->fetch_assoc()['total'];
$advisors      = $conn->query("SELECT COUNT(*) as total FROM advisors")->fetch_assoc()['total'];
$departments   = $conn->query("SELECT COUNT(*) as total FROM departments")->fetch_assoc()['total'];
$registrations = $conn->query("SELECT COUNT(*) as total FROM registrations")->fetch_assoc()['total'];
$sessionsCount = $conn->query("SELECT COUNT(*) as total FROM sessions")->fetch_assoc()['total'];

$base      = "";
$active    = "dashboard";
$pageTitle = "لوحة التحكم";
include "includes/header.php";
?>

<div class="cards">

    <div class="card">
        <div class="icon"><i class="bi bi-people-fill"></i></div>
        <div class="info">
            <p><?= $students ?></p>
            <h2>الطلاب</h2>
        </div>
    </div>

    <div class="card">
        <div class="icon success"><i class="bi bi-journal-bookmark-fill"></i></div>
        <div class="info">
            <p><?= $courses ?></p>
            <h2>المقررات</h2>
        </div>
    </div>

    <div class="card">
        <div class="icon warning"><i class="bi bi-person-badge-fill"></i></div>
        <div class="info">
            <p><?= $advisors ?></p>
            <h2>المرشدون</h2>
        </div>
    </div>

    <div class="card">
        <div class="icon"><i class="bi bi-building"></i></div>
        <div class="info">
            <p><?= $departments ?></p>
            <h2>الأقسام</h2>
        </div>
    </div>

    <div class="card">
        <div class="icon success"><i class="bi bi-clipboard-check-fill"></i></div>
        <div class="info">
            <p><?= $registrations ?></p>
            <h2>التسجيلات</h2>
        </div>
    </div>

    <div class="card">
        <div class="icon danger"><i class="bi bi-calendar-event-fill"></i></div>
        <div class="info">
            <p><?= $sessionsCount ?></p>
            <h2>الجلسات</h2>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>