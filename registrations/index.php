<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$result = $conn->query("
    SELECT registrations.id, registrations.semester, registrations.academic_year,
           students.name AS student_name, courses.code AS course_code, courses.name AS course_name
    FROM registrations
    LEFT JOIN students ON registrations.student_id = students.id
    LEFT JOIN courses ON registrations.course_id = courses.id
    ORDER BY registrations.id DESC
");

$base      = "../";
$active    = "registrations";
$pageTitle = "التسجيلات";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-clipboard-check-fill"></i> قائمة التسجيلات</h2>
    <a class="btn btn-add" href="add.php"><i class="bi bi-plus-lg"></i> إضافة تسجيل</a>
</div>

<div class="table-card">
    <table>
        <tr>
            <th>#</th>
            <th>الطالب</th>
            <th>المقرر</th>
            <th>الفصل الدراسي</th>
            <th>السنة الأكاديمية</th>
            <th>إجراءات</th>
        </tr>

        <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="6" style="text-align:center; color:var(--color-text-muted); padding:24px;">لا يوجد تسجيلات بعد</td></tr>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['student_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars(($row['course_code'] ?? '') . ' - ' . ($row['course_name'] ?? '—')) ?></td>
            <td><?= htmlspecialchars($row['semester']) ?></td>
            <td><?= htmlspecialchars($row['academic_year']) ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>"><i class="bi bi-pencil-fill"></i> تعديل</a>
                <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('هل أنت متأكد من حذف هذا التسجيل؟');">
                   <i class="bi bi-trash-fill"></i> حذف
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>