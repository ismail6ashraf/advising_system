<?php
session_start();
include "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Prepared statement — prevents SQL injection
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // المقارنة هون نص عادي (plain text) لأن عمود password بالداتابيز VARCHAR(50)
        // وما بيتسع لبصمة password_hash. هاي طريقة غير آمنة للإنتاج الحقيقي،
        // بس مقبولة لمشروع تعليمي/تخرج بدون تشفير الـ schema.
        if ($password === $user['password']) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user['username'];
            header("Location: ../dashboard.php");
            exit;
        } else {
            $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
        }
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول | نظام الإرشاد الأكاديمي</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-logo">
            <i class="bi bi-mortarboard-fill"></i>
        </div>

        <h2>تسجيل الدخول</h2>
        <p class="auth-sub">نظام الإرشاد الأكاديمي</p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label for="username">اسم المستخدم</label>
            <input type="text" id="username" name="username" placeholder="ادخل اسم المستخدم" required autofocus>

            <label for="password">كلمة المرور</label>
            <input type="password" id="password" name="password" placeholder="ادخل كلمة المرور" required>

            <button type="submit" class="btn btn-primary auth-submit">
                <i class="bi bi-box-arrow-in-left"></i> دخول
            </button>
        </form>

    </div>
</div>

</body>
</html>