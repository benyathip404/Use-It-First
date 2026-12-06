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
        $error = "กรุณากรอกชื่อผู้ใช้และรหัสผ่านนะจ๊ะ";
    } else {
        $stmt = mysqli_prepare($connect, "SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้องนะ";
        }
    }
}

include "include/header.php";
?>

<div class="auth-wrap">
    <h1 class="page-title">ลงชื่อเข้าใช้</h1>
    <p class="page-subtitle">ยินดีต้อนรับกลับเข้าสู่ตู้เย็นของเธอ</p>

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

        <button type="submit" class="btn-confirm-use auth-submit">เข้าสู่ระบบ</button>

        <p class="auth-switch">
            ยังไม่มีบัญชีผู้ใช้? <a href="register.php">ลงทะเบียนที่นี่</a>
        </p>
    </form>
</div>

<?php include "include/footer.php"; ?>