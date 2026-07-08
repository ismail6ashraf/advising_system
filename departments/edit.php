<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM departments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$dept = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$dept) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $code = trim($_POST['code']);

    if ($name === "" || $code === "") {
        $error = "الرجاء تعبئة جميع الحقول";
    } else {
        $stmt = $conn->prepare("UPDATE departments SET name = ?, code = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $code, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$base      = "../";
$active    = "departments";
$pageTitle = "تعديل قسم";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> تعديل بيانات القسم</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">اسم القسم</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($dept['name']) ?>" required>

        <label for="code">رمز القسم</label>
        <input type="text" id="code" name="code" value="<?= htmlspecialchars($dept['code']) ?>" required>

        <button class="btn btn-edit auth-submit" type="submit">
            <i class="bi bi-arrow-repeat"></i> تحديث
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>