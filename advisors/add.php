<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $dept  = (int) $_POST['department_id'];

    if ($name === "" || $email === "" || $dept <= 0) {
        $error = "الرجاء تعبئة جميع الحقول بشكل صحيح";
    } else {
        $stmt = $conn->prepare("INSERT INTO advisors (name, email, department_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $email, $dept);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$departments = $conn->query("SELECT id, name FROM departments ORDER BY name");

$base      = "../";
$active    = "advisors";
$pageTitle = "إضافة مرشد";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-person-plus-fill"></i> إضافة مرشد جديد</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" placeholder="مثال: أحمد الخريش" required>

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" placeholder="example@university.edu" required>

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