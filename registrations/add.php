<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student = (int) $_POST['student_id'];
    $course  = (int) $_POST['course_id'];
    $semester = trim($_POST['semester']);
    $year     = trim($_POST['academic_year']);

    if ($student <= 0 || $course <= 0 || $semester === "" || $year === "") {
        $error = "الرجاء تعبئة جميع الحقول";
    } else {
        $stmt = $conn->prepare("INSERT INTO registrations (student_id, course_id, semester, academic_year) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $student, $course, $semester, $year);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$students = $conn->query("SELECT id, name FROM students ORDER BY name");
$courses  = $conn->query("SELECT id, code, name FROM courses ORDER BY code");

$base      = "../";
$active    = "registrations";
$pageTitle = "إضافة تسجيل";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-clipboard-plus"></i> إضافة تسجيل جديد</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="student_id">الطالب</label>
        <select id="student_id" name="student_id" required>
            <option value="">اختر الطالب</option>
            <?php while ($s = $students->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="course_id">المقرر</label>
        <select id="course_id" name="course_id" required>
            <option value="">اختر المقرر</option>
            <?php while ($c = $courses->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['code'] . ' - ' . $c['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="semester">الفصل الدراسي</label>
        <select id="semester" name="semester" required>
            <option value="">اختر</option>
            <option value="الفصل الأول">الفصل الأول</option>
            <option value="الفصل الثاني">الفصل الثاني</option>
            <option value="الفصل الصيفي">الفصل الصيفي</option>
        </select>

        <label for="academic_year">السنة الأكاديمية</label>
        <input type="text" id="academic_year" name="academic_year" placeholder="مثال: 2025/2026" required>

        <button class="btn btn-add auth-submit" type="submit">
            <i class="bi bi-check-lg"></i> حفظ
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>