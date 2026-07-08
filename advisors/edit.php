<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM advisors WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $dept  = (int) $_POST['department_id'];

    if ($name === "" || $email === "" || $dept <= 0) {
        $error = "الرجاء تعبئة جميع الحقول بشكل صحيح";
    } else {
        $stmt = $conn->prepare("UPDATE advisors SET name = ?, email = ?, department_id = ? WHERE id = ?");
        $stmt->bind_param("ssii", $name, $email, $dept, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$departments = $conn->query("SELECT id, name FROM departments ORDER BY name");

$base      = "../";
$active    = "advisors";
$pageTitle = "تعديل مرشد";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> تعديل بيانات المرشد</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>

        <label for="department_id">القسم</label>
        <select id="department_id" name="department_id" required>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>" <?= $d['id'] == $row['department_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn btn-edit auth-submit" type="submit">
            <i class="bi bi-arrow-repeat"></i> تحديث
        </button>
    </form>

</div>

<?php include "../includes/footer.php"; ?>