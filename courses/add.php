<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $code  = trim($_POST['code']);
    $name  = trim($_POST['name']);
    $hours = (int) $_POST['credit_hours'];
    $dept  = (int) $_POST['department_id'];

    if ($code === "" || $name === "" || $hours <= 0 || $dept <= 0) {
        $error = "الرجاء تعبئة جميع الحقول بشكل صحيح";
    } else {
        $stmt = $conn->prepare("INSERT INTO courses (code, name, credit_hours, department_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $code, $name, $hours, $dept);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$departments = $conn->query("SELECT id, name FROM departments ORDER BY name");

$base      = "../";
$active    = "courses";
$pageTitle = "إضافة مقرر";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-journal-plus"></i> إضافة مقرر جديد</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="code">رمز المقرر</label>
        <input type="text" id="code" name="code" placeholder="مثال: CS101" required>

        <label for="name">اسم المقرر</label>
        <input type="text" id="name" name="name" placeholder="مثال: مقدمة في البرمجة" required>

        <label for="credit_hours">عدد الساعات المعتمدة</label>
        <input type="number" id="credit_hours" name="credit_hours" min="1" max="6" placeholder="مثال: 3" required>

        <label for="department_id">القسم</label>
        <select id="department_id" name="department_id" required>
            <option value="">اختر القسم</option>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <button class="btn btn-add auth-submit" type="submit">
            <i class="bi bi-check-lg"></i> حفظ
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>