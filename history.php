<?php
require_once "config/database.php";
include "include/header.php";

$res_used = mysqli_query($connect, "SELECT COUNT(*) AS total FROM food_history WHERE LOWER(TRIM(action)) = 'used'");
$used_count = mysqli_fetch_assoc($res_used)['total'];

$res_exp = mysqli_query($connect, "SELECT COUNT(*) AS total FROM food_history WHERE action IS NULL OR LOWER(TRIM(action)) != 'used'");
$expired_count = mysqli_fetch_assoc($res_exp)['total'];

$total_items = $used_count + $expired_count;
$score = ($total_items > 0) ? round(($used_count / $total_items) * 100, 1) : 0;

$res_history = mysqli_query($connect, "SELECT * FROM food_history ORDER BY id DESC");
?>

<h1 class="page-title">ประวัติอาหารการใช้</h1>
<p class="page-subtitle">ประวัติการใช้อาหารและคะแนนลด Food Waste</p>

<div class="score-card">
    <div class="stat-label">อัตราการใช้อาหารทันเวลา (Food Waste Score)</div>
    <div class="score-percent"><?= $score ?>%</div>
    <div class="stat-label">ใช้ทันเวลา: <?= $used_count ?> รายการ | หมดอายุ/ทิ้ง: <?= $expired_count ?> รายการ</div>
</div>

<div class="table-box">
    <table>
        <thead>
            <tr>
                <th>ชื่ออาหาร</th>
                <th>สถานะ</th>
                <th>วันที่บันทึก</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($res_history)): ?>
            <tr>
                <td><?= htmlspecialchars($row['food_name']) ?></td>
                <td>
                    <?php if (strtolower(trim($row['action'])) == 'used'): ?>
                        <span class="badge badge-fresh">ใช้หมดแล้ว</span>
                    <?php else: ?>
                        <span class="badge badge-danger">หมดอายุ / ทิ้ง</span>
                    <?php endif; ?>
                </td>
                <td><?= date('d/m/Y', strtotime($row['action_date'])) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "include/footer.php"; ?>