<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$result = $conn->query("
    SELECT courses.id, courses.code, courses.name, courses.credit_hours, departments.name AS department_name
    FROM courses
    LEFT JOIN departments ON courses.department_id = departments.id
    ORDER BY courses.id DESC
");

$base      = "../";
$active    = "courses";
$pageTitle = "المقررات";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-journal-bookmark-fill"></i> قائمة المقررات</h2>
    <a class="btn btn-add" href="add.php"><i class="bi bi-plus-lg"></i> إضافة مقرر</a>
</div>

<div class="table-card">
    <table>
        <tr>
            <th>#</th>
            <th>الرمز</th>
            <th>اسم المقرر</th>
            <th>الساعات</th>
            <th>القسم</th>
            <th>إجراءات</th>
        </tr>

        <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="6" style="text-align:center; color:var(--color-text-muted); padding:24px;">لا يوجد مقررات بعد</td></tr>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['code']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= (int) $row['credit_hours'] ?></td>
            <td><?= htmlspecialchars($row['department_name'] ?? '—') ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>"><i class="bi bi-pencil-fill"></i> تعديل</a>
                <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('هل أنت متأكد من حذف هذا المقرر؟');">
                   <i class="bi bi-trash-fill"></i> حذف
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>