<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $gender = $_POST['gender'];
    $level  = $_POST['level'];
    $dept   = (int) $_POST['department_id'];
    $advisor = (int) $_POST['advisor_id'];

    if ($name === "" || $email === "" || $gender === "" || $level === "" || $dept <= 0) {
        $error = "الرجاء تعبئة الحقول المطلوبة بشكل صحيح";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, email, gender, level, department_id, advisor_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssii", $name, $email, $gender, $level, $dept, $advisor);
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
$pageTitle = "إضافة طالب";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-person-plus-fill"></i> إضافة طالب جديد</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" placeholder="مثال: سارة أحمد" required>

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" placeholder="example@university.edu" required>

        <label for="gender">الجنس</label>
        <select id="gender" name="gender" required>
            <option value="">اختر</option>
            <option value="ذكر">ذكر</option>
            <option value="أنثى">أنثى</option>
        </select>

        <label for="level">المستوى الدراسي</label>
        <select id="level" name="level" required>
            <option value="">اختر</option>
            <option value="سنة أولى">سنة أولى</option>
            <option value="سنة ثانية">سنة ثانية</option>
            <option value="سنة ثالثة">سنة ثالثة</option>
            <option value="سنة رابعة">سنة رابعة</option>
            <option value="سنة خامسة">سنة خامسة</option>
        </select>

        <label for="department_id">القسم</label>
        <select id="department_id" name="department_id" required>
            <option value="">اختر القسم</option>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="advisor_id">المرشد الأكاديمي</label>
        <select id="advisor_id" name="advisor_id">
            <option value="0">بدون مرشد حاليًا</option>
            <?php while ($a = $advisors->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <button class="btn btn-add auth-submit" type="submit">
            <i class="bi bi-check-lg"></i> حفظ
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>