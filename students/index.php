<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$result = $conn->query("
    SELECT students.id, students.name, students.email, students.gender, students.level,
           departments.name AS department_name, advisors.name AS advisor_name
    FROM students
    LEFT JOIN departments ON students.department_id = departments.id
    LEFT JOIN advisors ON students.advisor_id = advisors.id
    ORDER BY students.id DESC
");

$base      = "../";
$active    = "students";
$pageTitle = "الطلاب";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-people-fill"></i> قائمة الطلاب</h2>
    <a class="btn btn-add" href="add.php"><i class="bi bi-plus-lg"></i> إضافة طالب</a>
</div>

<div class="table-card">
    <table>
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>البريد الإلكتروني</th>
            <th>الجنس</th>
            <th>المستوى</th>
            <th>القسم</th>
            <th>المرشد</th>
            <th>إجراءات</th>
        </tr>

        <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="8" style="text-align:center; color:var(--color-text-muted); padding:24px;">لا يوجد طلاب بعد</td></tr>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
            <td><?= htmlspecialchars($row['level']) ?></td>
            <td><?= htmlspecialchars($row['department_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($row['advisor_name'] ?? '—') ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>"><i class="bi bi-pencil-fill"></i> تعديل</a>
                <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('هل أنت متأكد من حذف هذا الطالب؟');">
                   <i class="bi bi-trash-fill"></i> حذف
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>