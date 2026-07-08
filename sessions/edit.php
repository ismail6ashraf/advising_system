<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM sessions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$session = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$session) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student = (int) $_POST['student_id'];
    $advisor = (int) $_POST['advisor_id'];
    $date    = $_POST['session_date'];
    $time    = $_POST['session_time'];
    $notes   = trim($_POST['notes']);

    if ($student <= 0 || $advisor <= 0 || $date === "" || $time === "") {
        $error = "الرجاء تعبئة جميع الحقول المطلوبة";
    } else {
        $stmt = $conn->prepare("UPDATE sessions SET student_id = ?, advisor_id = ?, session_date = ?, session_time = ?, notes = ? WHERE id = ?");
        $stmt->bind_param("iisssi", $student, $advisor, $date, $time, $notes, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$students = $conn->query("SELECT id, name FROM students ORDER BY name");
$advisors = $conn->query("SELECT id, name FROM advisors ORDER BY name");

$base      = "../";
$active    = "sessions";
$pageTitle = "تعديل جلسة";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> تعديل بيانات الجلسة</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="student_id">الطالب</label>
        <select id="student_id" name="student_id" required>
            <?php while ($s = $students->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id'] == $session['student_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="advisor_id">المرشد</label>
        <select id="advisor_id" name="advisor_id" required>
            <?php while ($a = $advisors->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>" <?= $a['id'] == $session['advisor_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="session_date">تاريخ الجلسة</label>
        <input type="date" id="session_date" name="session_date" value="<?= htmlspecialchars($session['session_date']) ?>" required>

        <label for="session_time">وقت الجلسة</label>
        <input type="time" id="session_time" name="session_time" value="<?= htmlspecialchars($session['session_time']) ?>" required>

        <label for="notes">ملاحظات</label>
        <textarea id="notes" name="notes" rows="4"><?= htmlspecialchars($session['notes'] ?? '') ?></textarea>

        <button class="btn btn-edit auth-submit" type="submit">
            <i class="bi bi-arrow-repeat"></i> تحديث
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>