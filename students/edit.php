<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $gender  = $_POST['gender'];
    $level   = $_POST['level'];
    $dept    = (int) $_POST['department_id'];
    $advisor = (int) $_POST['advisor_id'];

    if ($name === "" || $email === "" || $gender === "" || $level === "" || $dept <= 0) {
        $error = "الرجاء تعبئة الحقول المطلوبة بشكل صحيح";
    } else {
        $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, gender = ?, level = ?, department_id = ?, advisor_id = ? WHERE id = ?");
        $stmt->bind_param("ssssiii", $name, $email, $gender, $level, $dept, $advisor, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$departments = $conn->query("SELECT id, name FROM departments ORDER BY name");
$advisors    = $conn->query("SELECT id, name FROM advisors ORDER BY name");

$base      = "../";
$active    = "students";
$pageTitle = "تعديل طالب";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> تعديل بيانات الطالب</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>

        <label for="gender">الجنس</label>
        <select id="gender" name="gender" required>
            <option value="ذكر" <?= $student['gender'] === 'ذكر' ? 'selected' : '' ?>>ذكر</option>
            <option value="أنثى" <?= $student['gender'] === 'أنثى' ? 'selected' : '' ?>>أنثى</option>
        </select>

        <label for="level">المستوى الدراسي</label>
        <select id="level" name="level" required>
            <?php foreach (['سنة أولى', 'سنة ثانية', 'سنة ثالثة', 'سنة رابعة', 'سنة خامسة'] as $lvl): ?>
                <option value="<?= $lvl ?>" <?= $student['level'] === $lvl ? 'selected' : '' ?>><?= $lvl ?></option>
            <?php endforeach; ?>
        </select>

        <label for="department_id">القسم</label>
        <select id="department_id" name="department_id" required>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>" <?= $d['id'] == $student['department_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="advisor_id">المرشد الأكاديمي</label>
        <select id="advisor_id" name="advisor_id">
            <option value="0">بدون مرشد حاليًا</option>
            <?php while ($a = $advisors->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>" <?= $a['id'] == $student['advisor_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn btn-edit auth-submit" type="submit">
            <i class="bi bi-arrow-repeat"></i> تحديث
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>