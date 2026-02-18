<?php
include('../config/db.php');

/* รับค่าจากฟอร์ม */
$product_id = $_POST['product_id'];
$sell_qty   = $_POST['sell_qty'];

/* 1️⃣ ดึงข้อมูลสินค้าจากฐานข้อมูล */
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

/* เช็คว่ามีสินค้าหรือไม่ */
if(!$product){
    die("ไม่พบสินค้า");
}

/* 2️⃣ เช็คสต๊อกพอไหม */
if($product['qty'] < $sell_qty){
    die("สินค้าไม่พอในสต๊อก");
}

/* 3️⃣ คำนวณราคารวม */
$total_price = $product['price'] * $sell_qty;

/* 4️⃣ ตัดสต๊อก */
$new_qty = $product['qty'] - $sell_qty;

$update = $conn->prepare("UPDATE products SET qty = ? WHERE id = ?");
$update->bind_param("ii", $new_qty, $product_id);
$update->execute();

/* 5️⃣ บันทึกประวัติการขาย */
$insert = $conn->prepare("INSERT INTO sales (product_id, qty, total_price) VALUES (?, ?, ?)");
$insert->bind_param("iid", $product_id, $sell_qty, $total_price);
$insert->execute();

echo "<h2>✅ ขายสำเร็จ</h2>";
echo "<a href='index.php'>← กลับหน้าขาย</a>";

header("Location: index.php?success=1");
exit();
?>
