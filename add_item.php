<?php
require_once "config/database.php";
include "include/header.php";

$error_msg = "";

// 1. เมื่อผู้ใช้กดปุ่ม "บันทึกอาหาร"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name          = mysqli_real_escape_string($connect, $_POST['name']);
    $category      = mysqli_real_escape_string($connect, $_POST['category']);
    $quantity      = mysqli_real_escape_string($connect, $_POST['amount_num'] . " " . $_POST['unit']);
    $purchase_date = mysqli_real_escape_string($connect, $_POST['purchase_date']);
    $expiry_date   = mysqli_real_escape_string($connect, $_POST['expiry_date']);
    $image_name    = "";

    // 2. ถ้ามีการเลือกรูปภาพ ให้อัปโหลดลงโฟลเดอร์ uploads
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] == 0) {
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true); // สร้างโฟลเดอร์ถ้ายังไม่มี
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($ext, $allowed_ext)) {
            $image_name = time() . "_" . rand(100, 999) . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
        }
    }

    // 3. บันทึกลงฐานข้อมูล
    $sql = "INSERT INTO foods (name, category, quantity, purchase_date, expiry_date, image, status)
            VALUES ('$name', '$category', '$quantity', '$purchase_date', '$expiry_date', '$image_name', 'Active')";

    if (mysqli_query($connect, $sql)) {
        // สำเร็จ -> ไปหน้า pantry.php (ใช้ JS สำรองเผื่อ header เคยส่ง output ไปแล้ว)
        echo "<script>window.location.href='pantry.php';</script>";
        exit();
    } else {
        $error_msg = "บันทึกไม่สำเร็จ: " . mysqli_error($connect);
    }
}
?>

<h1 class="page-title">เพิ่มรายการ</h1>
<p class="page-subtitle">เพิ่มรายการอาหารและอัปโหลดรูปภาพของคุณ</p>

<?php if ($error_msg != ""): ?>
    <div class="empty-box" style="color: #B42318;">
        <?= htmlspecialchars($error_msg) ?>
    </div>
<?php endif; ?>

<!-- enctype="multipart/form-data" จำเป็นมากเวลาส่งไฟล์รูปภาพ -->
<form method="POST" enctype="multipart/form-data" class="form-card">
    <div class="form-group">
        <label>ชื่ออาหาร</label>
        <input type="text" name="name" placeholder="เช่น นมสด, ไข่ไก่" required>
    </div>

    <div class="form-group">
        <label>หมวดหมู่</label>
        <select name="category" required>
            <option value="">-- เลือกหมวดหมู่ --</option>
            <option value="dairy">Dairy ผลิตภัณฑ์นม</option>
            <option value="meat">Meat เนื้อสัตว์</option>
            <option value="vegetable">Vegetables ผัก</option>
            <option value="fruit">Fruits ผลไม้</option>
            <option value="drink">Drinks เครื่องดื่ม</option>
        </select>
    </div>

    <div class="form-group">
        <label>จำนวน</label>
        <div style="display: flex; gap: 10px;">
            <input type="number" name="amount_num" min="1" step="any" placeholder="เช่น 2" required style="flex: 1;">
            <select name="unit" required style="flex: 1;">
                <option value="แพ็ก">แพ็ก</option>
                <option value="ขวด">ขวด</option>
                <option value="กล่อง">กล่อง</option>
                <option value="ชิ้น">ชิ้น</option>
                <option value="ฟอง">ฟอง</option>
                <option value="ถุง">ถุง</option>
                <option value="กระป๋อง">กระป๋อง</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>วันที่ซื้อ</label>
        <input type="date" name="purchase_date" value="<?= date('Y-m-d') ?>" required>
    </div>

    <div class="form-group">
        <label>วันหมดอายุ</label>
        <input type="date" name="expiry_date" required>
    </div>

    <div class="form-group">
        <label>(เลือกรูปจากเครื่องหรือถ่ายรูป)</label>
        <div class="upload-box">
            <input type="file" name="image" id="imageInput" accept="image/*">
            <img id="previewImg" class="upload-preview" alt="Preview">
        </div>
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%;">บันทึกอาหาร</button>
</form>

<script>
// พิมพ์รูปตัวอย่างให้เห็นทันทีเมื่อเลือกรูป
document.getElementById('imageInput').onchange = function () {
    const file = this.files[0];
    if (file) {
        const img = document.getElementById('previewImg');
        img.src = URL.createObjectURL(file);
        img.style.display = 'inline-block';
    }
};
</script>

<?php include "include/footer.php"; ?>