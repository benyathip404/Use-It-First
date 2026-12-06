<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "config/database.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "กรุณากรอกชื่อผู้ใช้และรหัสผ่านให้ครบนะ";
    } else {
        $check = mysqli_prepare($connect, "SELECT id FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($check, "s", $username);
        mysqli_stmt_execute($check);
        $exists = mysqli_fetch_assoc(mysqli_stmt_get_result($check));

        if ($exists) {
            $error = "ชื่อผู้ใช้นี้มีคนใช้แล้ว ลองเปลี่ยนชื่ออื่นนะ";
        } else {
            // บันทึกรหัสผ่านตรงๆ ตามที่กรอกมา
            $stmt = mysqli_prepare($connect, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $username, $password);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['user_id'] = mysqli_insert_id($connect);
                $_SESSION['username'] = $username;
                header("Location: index.php");
                exit();
            } else {
                $error = "สมัครสมาชิกไม่สำเร็จ ลองใหม่อีกครั้งนะ";
            }
        }
    }
}

include "include/header.php";
?>

<div class="auth-wrap">
    <h1 class="page-title">สมัครสมาชิก</h1>
    <p class="page-subtitle">สร้างบัญชีเพื่อเริ่มเช็กตู้เย็นของเธอ</p>

    <?php if ($error !== ""): ?>
        <div class="alert-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="use-card auth-card">
        <div class="form-group">
            <label for="username">ชื่อผู้ใช้</label>
            <input type="text" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="password">รหัสผ่าน</label>
            <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
        </div>

        <button type="submit" class="btn-confirm-use auth-submit">สมัครสมาชิก</button>

        <p class="auth-switch">
            มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบที่นี่</a>
        </p>
    </form>
</div>

<?php include "include/footer.php"; ?>