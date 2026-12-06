<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username'] ?? 'สมาชิก');

include "include/header.php";
?>

<div class="profile-wrap">
    <h1 class="page-title">โปรไฟล์</h1>
    <p class="page-subtitle">ชื่อผู้ใช้: <strong><?= $username ?></strong></p>

    <div class="use-card" style="text-align: center;">
        <a href="logout.php" class="btn-cancel-use">ออกจากระบบ</a>
    </div>
</div>

<?php include "include/footer.php"; ?>