<?php
require_once "config/database.php";
include "include/header.php";

$search = $_GET['search'] ?? '';
$cate = $_GET['category'] ?? '';
$cate_name = [
    'dairy'     => 'Dairy ผลิตภัณฑ์นม',
    'meet'   => 'Meat เนื้อสัตว์',
    'vagatable' => 'Vegetables ผัก',
    'fruit'     => 'Fruits ผลไม้',
    'drink'     => 'Drinks เครื่องดื่ม',
];

$sql = "SELECT * FROM foods WHERE status = 'Active'";
if ($search != '') {
    $safe_search = mysqli_real_escape_string($connect, $search);
    $sql .= " AND name LIKE '%$safe_search%'";
}
if ($cate != '') {
    $safe_cate = mysqli_real_escape_string($connect, $cate);
    $sql .= " AND category = '$safe_cate'";
}
$sql .= " ORDER BY expiry_date ASC";
$result = mysqli_query($connect, $sql);
?>

<h1 class="page-title">ตู้เย็นของฉัน</h1>
<p class="page-subtitle">รายการอาหารทั้งหมดที่เธอมีในตู้เย็นตอนนี้</p>

<form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="ค้นหาอาหาร..." value="<?= htmlspecialchars($search) ?>">
    <select name="category">
        <option value="">หมวดหมู่ทั้งหมด</option>
        <option value="dairy" <?= $cate == 'dairy' ? 'selected' : '' ?>>Dairy ผลิตภัณฑ์นม</option>
        <option value="eggmeet" <?= $cate == 'meet' ? 'selected' : '' ?>>Meat เนื้อสัตว์</option>
        <option value="vagatable" <?= $cate == 'vagatable' ? 'selected' : '' ?>>Vegetables ผัก</option>
        <option value="fruit" <?= $cate == 'fruit' ? 'selected' : '' ?>>Fruits ผลไม้</option>
        <option value="drink" <?= $cate == 'drink' ? 'selected' : '' ?>>Drinks เครื่องดื่ม</option>
    </select>
    <button type="submit" class="btn btn-primary">ค้นหา</button>
</form>

<div class="card-grid">
    <?php while ($row = mysqli_fetch_assoc($result)):
        $today = strtotime(date('Y-m-d'));
        $exp_date = strtotime($row['expiry_date']);
        $days_left = (int)(($exp_date - $today) / (60 * 60 * 24));

        if ($days_left < 0) {
            $status_text = "Expired"  . abs($days_left) .  "Day";
            $badge_class = "badge-danger";
        } elseif ($days_left <= 3) {
            $status_text = "เหลืออีก $days_left วัน";
            $badge_class = "badge-soon";
        } else {
            $status_text = "เหลืออีก $days_left วัน";
            $badge_class = "badge-fresh";
        }

        // เช็กว่ามีรูปที่อัปโหลดไหม ถ้าไม่มีให้ใช้โลโก้แทน
        $img_path = (!empty($row['image']) && file_exists("uploads/" . $row['image']))
            ? "uploads/" . $row['image']
            : "image/logo.jpg";
    ?>
        <div class="food-card">
            <div>
                <img src="<?= htmlspecialchars($img_path) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                <span class="badge <?= $badge_class ?>"><?= $status_text ?></span>
                <h3><?= htmlspecialchars($row['name']) ?></h3>

                <?php
                $thai_months = [
                    1 => 'ม.ค.',
                    2 => 'ก.พ.',
                    3 => 'มี.ค.',
                    4 => 'เม.ย.',
                    5 => 'พ.ค.',
                    6 => 'มิ.ย.',
                    7 => 'ก.ค.',
                    8 => 'ส.ค.',
                    9 => 'ก.ย.',
                    10 => 'ต.ค.',
                    11 => 'พ.ย.',
                    12 => 'ธ.ค.'
                ];
                $ts = strtotime($row['expiry_date']);
                $thai_date = date('j', $ts) . ' ' . $thai_months[(int)date('n', $ts)] . ' ' . (date('Y', $ts) + 543);
                ?>

                <p class="food-meta">
                    หมวดหมู่: <?= $cate_name[$row['category']] ?? htmlspecialchars($row['category']) ?><br>
                    จำนวน: <?= htmlspecialchars($row['quantity']) ?><br>
                    วันหมดอายุ: <?= $thai_date ?>
                </p>
            </div>

            <div class="btn-group">
                <a href="use_item.php?type=used&id=<?= $row['id'] ?>" class="btn btn-used">ใช้</a>
                <a href="action.php?type=expired&id=<?= $row['id'] ?>" class="btn btn-bin" onclick="return confirm('ยืนยันว่าทิ้งรายการนี้?')">ทิ้ง</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include "include/footer.php"; ?>