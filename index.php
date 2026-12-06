<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$display_name = htmlspecialchars($_SESSION['username'] ?? 'เพื่อน');

include "include/header.php";

$total_active = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM foods WHERE status='Active'"))['c'];
$total_used = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS c FROM food_history WHERE action='Used'"))['c'];

$expiring_count = 0;
$expired_count = 0;
$use_first = [];
$today = strtotime(date('Y-m-d'));

$res = mysqli_query($connect, "SELECT * FROM foods WHERE status='Active' ORDER BY expiry_date ASC");
while ($row = mysqli_fetch_assoc($res)) {
    $days = (int)((strtotime($row['expiry_date']) - $today) / (60 * 60 * 24));
    if ($days < 0) {
        $expired_count++;
    } elseif ($days <= 3) {
        $expiring_count++;
        $row['days_left'] = $days;
        $use_first[] = $row;
    }
}
?>

<h1 class="page-title">สวัสดี <?= $display_name ?> มาเช็กตู้เย็นของเธอกันเถอะ</h1>
<p class="page-subtitle">ก่อนหมดอายุ ใช้ให้คุ้ม! — เอ๊ะ วันนี้เหลืออะไรนะ </p>

<div class="stat-grid">
    <a href="pantry.php" class="stat-card">
        <div class="stat-label">รายการทั้งหมด</div>
        <div class="stat-number"><?= $total_active ?></div>
    </a>
    <a href="expiring.php" class="stat-card pastel-yellow">
        <div class="stat-label">ใกล้หมดอายุ (1–3 วัน)</div>
        <div class="stat-number"><?= $expiring_count ?></div>
    </a>
    <a href="expiring.php" class="stat-card pastel-pink">
        <div class="stat-label">หมดอายุแล้ว</div>
        <div class="stat-number"><?= $expired_count ?></div>
    </a>
    <a href="history.php" class="stat-card pastel-green">
        <div class="stat-label">ใช้ไปแล้ว</div>
        <div class="stat-number"><?= $total_used ?></div>
    </a>
</div>

<h2 class="section-title">Use First Today</h2>

<?php if (count($use_first) > 0): ?>
    <div class="card-grid">
        <?php foreach ($use_first as $item):
            $img_path = (!empty($item['image']) && file_exists("uploads/" . $item['image']))
                ? "uploads/" . $item['image']
                : "image/logo.jpg";
        ?>
            <div class="food-card">
                <div>
                    <img src="<?= htmlspecialchars($img_path) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <span class="badge badge-soon">เหลือ <?= $item['days_left'] ?> วัน</span>
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <p class="food-meta">จำนวน: <?= htmlspecialchars($item['quantity']) ?></p>
                </div>
                <a href="use_item.php?type=used&id=<?= $item['id'] ?>" class="btn btn-used">ใช้</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-box">ยังไม่มีรายการที่ต้องรีบใช้ใน 3 วันนี้</div>
<?php endif; ?>

<?php include "include/footer.php"; ?>