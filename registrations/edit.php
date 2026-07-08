<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM registrations WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$reg = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reg) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student  = (int) $_POST['student_id'];
    $course   = (int) $_POST['course_id'];
    $semester = trim($_POST['semester']);
    $year     = trim($_POST['academic_year']);

    if ($student <= 0 || $course <= 0 || $semester === "" || $year === "") {
        $error = "الرجاء تعبئة جميع الحقول";
    } else {
        $stmt = $conn->prepare("UPDATE registrations SET student_id = ?, course_id = ?, semester = ?, academic_year = ? WHERE id = ?");
        $stmt->bind_param("iissi", $student, $course, $semester, $year, $id);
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
$pageTitle = "تعديل تسجيل";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> تعديل بيانات التسجيل</h2>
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
                <option value="<?= $s['id'] ?>" <?= $s['id'] == $reg['student_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="course_id">المقرر</label>
        <select id="course_id" name="course_id" required>
            <?php while ($c = $courses->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $reg['course_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['code'] . ' - ' . $c['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="semester">الفصل الدراسي</label>
        <select id="semester" name="semester" required>
            <?php foreach (['الفصل الأول', 'الفصل الثاني', 'الفصل الصيفي'] as $sem): ?>
                <option value="<?= $sem ?>" <?= $reg['semester'] === $sem ? 'selected' : '' ?>><?= $sem ?></option>
            <?php endforeach; ?>
        </select>

        <label for="academic_year">السنة الأكاديمية</label>
        <input type="text" id="academic_year" name="academic_year" value="<?= htmlspecialchars($reg['academic_year']) ?>" required>

        <button class="btn btn-edit auth-submit" type="submit">
            <i class="bi bi-arrow-repeat"></i> تحديث
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>