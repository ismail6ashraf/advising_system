<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

$id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$course) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $code  = trim($_POST['code']);
    $name  = trim($_POST['name']);
    $hours = (int) $_POST['credit_hours'];
    $dept  = (int) $_POST['department_id'];

    if ($code === "" || $name === "" || $hours <= 0 || $dept <= 0) {
        $error = "الرجاء تعبئة جميع الحقول بشكل صحيح";
    } else {
        $stmt = $conn->prepare("UPDATE courses SET code = ?, name = ?, credit_hours = ?, department_id = ? WHERE id = ?");
        $stmt->bind_param("ssiii", $code, $name, $hours, $dept, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}

$departments = $conn->query("SELECT id, name FROM departments ORDER BY name");

$base      = "../";
$active    = "courses";
$pageTitle = "تعديل مقرر";
include "../includes/header.php";
?>

<div class="page-head">
    <h2><i class="bi bi-pencil-square"></i> تعديل بيانات المقرر</h2>
    <a href="index.php" class="btn-back"><i class="bi bi-arrow-right"></i> رجوع للقائمة</a>
</div>

<div class="form-box">

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="code">رمز المقرر</label>
        <input type="text" id="code" name="code" value="<?= htmlspecialchars($course['code']) ?>" required>

        <label for="name">اسم المقرر</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($course['name']) ?>" required>

        <label for="credit_hours">عدد الساعات المعتمدة</label>
        <input type="number" id="credit_hours" name="credit_hours" min="1" max="6" value="<?= (int) $course['credit_hours'] ?>" required>

        <label for="department_id">القسم</label>
        <select id="department_id" name="department_id" required>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>" <?= $d['id'] == $course['department_id'] ? 'selected' : '' ?>>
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