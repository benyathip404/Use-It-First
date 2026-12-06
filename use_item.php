<?php
require_once "config/database.php";

if (!isset($_GET['id'])) {
    header("Location: pantry.php");
    exit();
}

$id = (int)$_GET['id'];
$res = mysqli_query($connect, "SELECT * FROM foods WHERE id = $id");
$food = mysqli_fetch_assoc($res);

if (!$food) {
    header("Location: pantry.php");
    exit();
}

// แยกตัวเลขและหน่วยออกจากคอลัมน์ quantity เช่น "5 ชิ้น" -> 5, "ชิ้น"
$raw_qty = trim($food['quantity']);
preg_match('/^([0-9]+(?:\.[0-9]+)?)\s*(.*)$/u', $raw_qty, $matches);
$current_num = isset($matches[1]) ? (float)$matches[1] : 1;
$unit_label  = isset($matches[2]) && $matches[2] !== '' ? $matches[2] : 'ชิ้น';

$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mode = $_POST['use_mode'] ?? 'partial';
    $today = date('Y-m-d');
    $food_name_esc = mysqli_real_escape_string($connect, $food['name']);
    $unit_esc = mysqli_real_escape_string($connect, $unit_label);

    if ($mode === 'all') {
        mysqli_query($connect, "INSERT INTO food_history (food_id, food_name, action, action_date)
                                VALUES ($id, '$food_name_esc', 'Used', '$today')");
        mysqli_query($connect, "UPDATE foods SET quantity = '0 $unit_esc', status = 'Used' WHERE id = $id");

        header("Location: pantry.php");
        exit();
    } else {
        $use_amount = (float)($_POST['use_amount'] ?? 0);

        if ($use_amount <= 0) {
            $error_msg = "กรุณาระบุจำนวนที่ต้องการใช้ให้มากกว่า 0 นะจ๊ะ";
        } elseif ($use_amount >= $current_num) {
            mysqli_query($connect, "INSERT INTO food_history (food_id, food_name, action, action_date)
                                    VALUES ($id, '$food_name_esc', 'Used', '$today')");
            mysqli_query($connect, "UPDATE foods SET quantity = '0 $unit_esc', status = 'Used' WHERE id = $id");

            header("Location: pantry.php");
            exit();
        } else {
            $remain = $current_num - $use_amount;
            $remain_str = (floor($remain) == $remain) ? (string)(int)$remain : (string)$remain;
            $new_qty_text = mysqli_real_escape_string($connect, $remain_str . " " . $unit_label);

            mysqli_query($connect, "INSERT INTO food_history (food_id, food_name, action, action_date)
                                    VALUES ($id, '$food_name_esc', 'Used', '$today')");
            mysqli_query($connect, "UPDATE foods SET quantity = '$new_qty_text' WHERE id = $id");

            header("Location: pantry.php");
            exit();
        }
    }
}

$img_src = "";
if (!empty($food['image'])) {
    if (file_exists(__DIR__ . "/" . $food['image'])) {
        $img_src = $food['image'];
    } elseif (file_exists(__DIR__ . "/uploads/" . $food['image'])) {
        $img_src = "uploads/" . $food['image'];
    }
}

include "include/header.php";
?>

<div class="use-page-wrap">
    <h1 class="page-title">ใช้งานอาหาร</h1>
    <p class="page-subtitle">เลือกจำนวนที่ต้องการใช้สำหรับ <?= htmlspecialchars($food['name']) ?></p>

    <div class="use-note-box">
        📌 หมายเหตุ: อาหารที่ถูกใช้แล้วจะถูกบันทึกไปอยู่ในหน้า <strong>ประวัติการใช้</strong> นะจ๊ะ
    </div>

    <?php if ($error_msg != ""): ?>
        <div class="alert-err"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <form method="POST" class="use-card">
        <div class="food-preview-row">
            <?php if ($img_src !== ""): ?>
                <img src="<?= htmlspecialchars($img_src) ?>" alt="<?= htmlspecialchars($food['name']) ?>" class="food-preview-img">
            <?php else: ?>
                <div class="food-preview-placeholder">ไม่มีรูป</div>
            <?php endif; ?>

            <div>
                <h2 class="food-preview-title"><?= htmlspecialchars($food['name']) ?></h2>
                <p class="food-preview-sub">คงเหลือในคลัง: <strong><?= htmlspecialchars($food['quantity']) ?></strong></p>
            </div>
        </div>

        <span class="use-section-label">เลือกรูปแบบการใช้งาน</span>
        <div class="mode-options">
            <label class="mode-option">
                <input type="radio" name="use_mode" value="partial" checked onchange="toggleAmountBox()">
                <span class="mode-text">ใช้บางส่วน (ระบุจำนวน)</span>
            </label>
            <label class="mode-option">
                <input type="radio" name="use_mode" value="all" onchange="toggleAmountBox()">
                <span class="mode-text">ใช้ทั้งหมด (<?= htmlspecialchars($food['quantity']) ?>)</span>
            </label>
        </div>

        <div class="qty-box" id="amountBox">
            <label for="useAmountInput" class="use-section-label" style="margin-bottom: 6px;">
                จำนวนที่ใช้ (<?= htmlspecialchars($unit_label) ?>)
            </label>
            <input type="number" name="use_amount" id="useAmountInput" min="0.1" step="any" max="<?= $current_num ?>" value="1" required>
        </div>

        <div class="use-actions">
            <button type="submit" class="btn-confirm-use">ยืนยันการใช้</button>
            <a href="pantry.php" class="btn-cancel-use">ยกเลิก</a>
        </div>
    </form>
</div>

<script>
function toggleAmountBox() {
    const mode = document.querySelector('input[name="use_mode"]:checked').value;
    const box = document.getElementById('amountBox');
    const input = document.getElementById('useAmountInput');

    if (mode === 'all') {
        box.style.display = 'none';
        input.required = false;
    } else {
        box.style.display = 'block';
        input.required = true;
    }
}
</script>

<?php include "include/footer.php"; ?>