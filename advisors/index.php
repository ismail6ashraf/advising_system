<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$result = $conn->query("
    SELECT advisors.id, advisors.name, advisors.email, departments.name AS department_name
    FROM advisors
    LEFT JOIN departments ON advisors.department_id = departments.id
    ORDER BY advisors.id DESC
");

$base      = "../";
$active    = "advisors";
$pageTitle = "المرشدون";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-person-badge-fill"></i> قائمة المرشدين</h2>
    <a class="btn btn-add" href="add.php"><i class="bi bi-plus-lg"></i> إضافة مرشد</a>
</div>

<div class="table-card">
    <table>
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>البريد الإلكتروني</th>
            <th>القسم</th>
            <th>إجراءات</th>
        </tr>

        <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="5" style="text-align:center; color:var(--color-text-muted); padding:24px;">لا يوجد مرشدون بعد</td></tr>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['department_name'] ?? '—') ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>"><i class="bi bi-pencil-fill"></i> تعديل</a>
                <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('هل أنت متأكد من حذف هذا المرشد؟');">
                   <i class="bi bi-trash-fill"></i> حذف
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>