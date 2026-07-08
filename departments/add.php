<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $code = trim($_POST['code']);

    if ($name === "" || $code === "") {
        $error = "الرجاء تعبئة جميع الحقول";
    } else {
        $stmt = $conn->prepare("INSERT INTO departments (name, code) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $code);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$base      = "../";
$active    = "departments";
$pageTitle = "إضافة قسم";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-building-add"></i> إضافة قسم جديد</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">اسم القسم</label>
        <input type="text" id="name" name="name" placeholder="مثال: هندسة الحاسوب" required>

        <label for="code">رمز القسم</label>
        <input type="text" id="code" name="code" placeholder="مثال: CE" required>

        <button class="btn btn-add auth-submit" type="submit">
            <i class="bi bi-check-lg"></i> حفظ
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>