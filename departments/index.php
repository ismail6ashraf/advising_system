<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$result = $conn->query("SELECT * FROM departments ORDER BY id DESC");

$base      = "../";
$active    = "departments";
$pageTitle = "الأقسام";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-building"></i> قائمة الأقسام</h2>
    <a class="btn btn-add" href="add.php"><i class="bi bi-plus-lg"></i> إضافة قسم</a>
</div>

<div class="table-card">
    <table>
        <tr>
            <th>#</th>
            <th>اسم القسم</th>
            <th>الرمز</th>
            <th>إجراءات</th>
        </tr>

        <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="4" style="text-align:center; color:var(--color-text-muted); padding:24px;">لا يوجد أقسام بعد</td></tr>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['code']) ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>"><i class="bi bi-pencil-fill"></i> تعديل</a>
                <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('هل أنت متأكد من حذف هذا القسم؟ سيؤثر على الطلاب والمرشدين والمقررات المرتبطة به.');">
                   <i class="bi bi-trash-fill"></i> حذف
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>