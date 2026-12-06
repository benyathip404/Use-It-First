<?php
require_once "config/database.php";
include "include/header.php";

$sql = "SELECT * FROM foods WHERE status = 'Active' ORDER BY expiry_date ASC";
$result = mysqli_query($connect, $sql);
$today = strtotime(date('d-M-Y'));

$expired_items = [];
$urgent_items = [];
$soon_items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $days_left = (int)((strtotime($row['expiry_date']) - $today) / (60 * 60 * 24));
    $row['days_left'] = $days_left;

    if ($days_left < 0) $expired_items[] = $row;
    elseif ($days_left <= 3) $urgent_items[] = $row;
    elseif ($days_left <= 7) $soon_items[] = $row;
}
?>

<h1 class="page-title">ใกล้หมดอายุรึยังนะ?</h1>
<p class="page-subtitle">เช็กของที่ใกล้หมดอายุเรียงตามความเร่งด่วน</p>

<h2 class="section-title">หมดอายุแล้ว (<?= count($expired_items) ?>)</h2>
<div class="card-grid">
<?php foreach ($expired_items as $item): ?>
    <div class="food-card">
        <div>
            <span class="badge badge-danger">เลยกำหนด <?= abs($item['days_left']) ?> วัน</span>
            <h3><?= htmlspecialchars($item['name']) ?></h3>
            <p class="food-meta">จำนวน: <?= htmlspecialchars($item['quantity']) ?></p>
        </div>
        <a href="action.php?type=expired&id=<?= $item['id'] ?>" class="btn btn-bin">ทิ้ง</a>
    </div>
<?php endforeach; ?>
</div>

<h2 class="section-title">ควรรีบใช้ใน 1–3 วัน (<?= count($urgent_items) ?>)</h2>
<div class="card-grid">
<?php foreach ($urgent_items as $item): ?>
    <div class="food-card">
        <div>
            <span class="badge badge-soon">เหลือ <?= $item['days_left'] ?> วัน</span>
            <h3><?= htmlspecialchars($item['name']) ?></h3>
            <p class="food-meta">จำนวน: <?= htmlspecialchars($item['quantity']) ?></p>
        </div>
        <a href="use_item.php?type=used&id=<?= $item['id'] ?>" class="btn btn-used">ใช้หมดแล้ว</a>
    </div>
<?php endforeach; ?>
</div>

<h2 class="section-title">ใกล้หมดอายุใน 4–7 วัน (<?= count($soon_items) ?>)</h2>
<div class="card-grid">
<?php foreach ($soon_items as $item): ?>
    <div class="food-card">
        <div>
            <span class="badge badge-fresh">เหลือ <?= $item['days_left'] ?> วัน</span>
            <h3><?= htmlspecialchars($item['name']) ?></h3>
            <p class="food-meta">จำนวน: <?= htmlspecialchars($item['quantity']) ?></p>
        </div>
        <a href="use_item.php?type=used&id=<?= $item['id'] ?>" class="btn btn-used">ใช้หมดแล้ว</a>
    </div>
<?php endforeach; ?>
</div>

<?php include "include/footer.php"; ?>