<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$result = $conn->query("
    SELECT sessions.id, sessions.session_date, sessions.session_time, sessions.notes,
           students.name AS student_name, advisors.name AS advisor_name
    FROM sessions
    LEFT JOIN students ON sessions.student_id = students.id
    LEFT JOIN advisors ON sessions.advisor_id = advisors.id
    ORDER BY sessions.session_date DESC, sessions.session_time DESC
");

$base      = "../";
$active    = "sessions";
$pageTitle = "الجلسات الإرشادية";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-calendar-event-fill"></i> قائمة الجلسات الإرشادية</h2>
    <a class="btn btn-add" href="add.php"><i class="bi bi-plus-lg"></i> إضافة جلسة</a>
</div>

<div class="table-card">
    <table>
        <tr>
            <th>#</th>
            <th>الطالب</th>
            <th>المرشد</th>
            <th>التاريخ</th>
            <th>الوقت</th>
            <th>ملاحظات</th>
            <th>إجراءات</th>
        </tr>

        <?php if ($result->num_rows === 0): ?>
            <tr><td colspan="7" style="text-align:center; color:var(--color-text-muted); padding:24px;">لا يوجد جلسات بعد</td></tr>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['student_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($row['advisor_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($row['session_date']) ?></td>
            <td><?= htmlspecialchars($row['session_time']) ?></td>
            <td><?= htmlspecialchars(mb_strimwidth($row['notes'] ?? '', 0, 40, '…')) ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>"><i class="bi bi-pencil-fill"></i> تعديل</a>
                <a class="btn btn-delete" href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('هل أنت متأكد من حذف هذه الجلسة؟');">
                   <i class="bi bi-trash-fill"></i> حذف
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include "../includes/footer.php"; ?>