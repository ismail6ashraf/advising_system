<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

// تقرير 1: عدد الطلاب لكل قسم
$byDepartment = $conn->query("
    SELECT departments.name AS department_name, COUNT(students.id) AS total
    FROM departments
    LEFT JOIN students ON students.department_id = departments.id
    GROUP BY departments.id, departments.name
    ORDER BY total DESC
");

// تقرير 2: عدد الطلاب لكل مرشد
$byAdvisor = $conn->query("
    SELECT advisors.name AS advisor_name, COUNT(students.id) AS total
    FROM advisors
    LEFT JOIN students ON students.advisor_id = advisors.id
    GROUP BY advisors.id, advisors.name
    ORDER BY total DESC
");

// تقرير 3: عدد التسجيلات لكل مقرر
$byCourse = $conn->query("
    SELECT courses.code, courses.name AS course_name, COUNT(registrations.id) AS total
    FROM courses
    LEFT JOIN registrations ON registrations.course_id = courses.id
    GROUP BY courses.id, courses.code, courses.name
    ORDER BY total DESC
");

// تقرير 4: عدد الجلسات الإرشادية لكل مرشد
$sessionsByAdvisor = $conn->query("
    SELECT advisors.name AS advisor_name, COUNT(sessions.id) AS total
    FROM advisors
    LEFT JOIN sessions ON sessions.advisor_id = advisors.id
    GROUP BY advisors.id, advisors.name
    ORDER BY total DESC
");

$base      = "../";
$active    = "reports";
$pageTitle = "التقارير";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-bar-chart-fill"></i> التقارير الإحصائية</h2>
    <button class="btn btn-primary" onclick="window.print()">
        <i class="bi bi-printer-fill"></i> طباعة
    </button>
</div>

<div class="report-grid">

    <!-- عدد الطلاب لكل قسم -->
    <div class="table-card">
        <div class="report-title"><i class="bi bi-building"></i> عدد الطلاب لكل قسم</div>
        <table>
            <tr><th>القسم</th><th>عدد الطلاب</th></tr>
            <?php if ($byDepartment->num_rows === 0): ?>
                <tr><td colspan="2" style="text-align:center; color:var(--color-text-muted); padding:20px;">لا توجد بيانات</td></tr>
            <?php endif; ?>
            <?php while ($row = $byDepartment->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['department_name']) ?></td>
                <td><?= (int) $row['total'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- عدد الطلاب لكل مرشد -->
    <div class="table-card">
        <div class="report-title"><i class="bi bi-person-badge-fill"></i> عدد الطلاب لكل مرشد</div>
        <table>
            <tr><th>المرشد</th><th>عدد الطلاب</th></tr>
            <?php if ($byAdvisor->num_rows === 0): ?>
                <tr><td colspan="2" style="text-align:center; color:var(--color-text-muted); padding:20px;">لا توجد بيانات</td></tr>
            <?php endif; ?>
            <?php while ($row = $byAdvisor->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['advisor_name']) ?></td>
                <td><?= (int) $row['total'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- عدد التسجيلات لكل مقرر -->
    <div class="table-card">
        <div class="report-title"><i class="bi bi-journal-bookmark-fill"></i> عدد التسجيلات لكل مقرر</div>
        <table>
            <tr><th>المقرر</th><th>عدد التسجيلات</th></tr>
            <?php if ($byCourse->num_rows === 0): ?>
                <tr><td colspan="2" style="text-align:center; color:var(--color-text-muted); padding:20px;">لا توجد بيانات</td></tr>
            <?php endif; ?>
            <?php while ($row = $byCourse->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['code'] . ' - ' . $row['course_name']) ?></td>
                <td><?= (int) $row['total'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- عدد الجلسات لكل مرشد -->
    <div class="table-card">
        <div class="report-title"><i class="bi bi-calendar-event-fill"></i> عدد الجلسات لكل مرشد</div>
        <table>
            <tr><th>المرشد</th><th>عدد الجلسات</th></tr>
            <?php if ($sessionsByAdvisor->num_rows === 0): ?>
                <tr><td colspan="2" style="text-align:center; color:var(--color-text-muted); padding:20px;">لا توجد بيانات</td></tr>
            <?php endif; ?>
            <?php while ($row = $sessionsByAdvisor->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['advisor_name']) ?></td>
                <td><?= (int) $row['total'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

<?php include "../includes/footer.php"; ?>