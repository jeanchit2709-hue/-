<?php
include 'connect.php';

if (isset($_POST['sell'])) {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // เช็คสต็อกก่อน
    $check = mysqli_query($conn, "SELECT stock FROM products WHERE id = $product_id");
    $row = mysqli_fetch_assoc($check);

    if ($row['stock'] >= $quantity) {

        // บันทึกการขาย
        mysqli_query($conn, "INSERT INTO sales (product_id, quantity)
                             VALUES ($product_id, $quantity)");

        // ตัดสต็อก
        mysqli_query($conn, "UPDATE products 
                             SET stock = stock - $quantity 
                             WHERE id = $product_id");

        echo "ขายสินค้าเรียบร้อย";
    } else {
        echo "สต็อกไม่พอ";
    }
}
?>

<form method="POST">
    <select name="product_id">
        <?php
        $products = mysqli_query($conn, "SELECT * FROM products");
        while ($p = mysqli_fetch_assoc($products)) {
            echo "<option value='{$p['id']}'>{$p['name']} (คงเหลือ {$p['stock']})</option>";
        }
        ?>
    </select>

    <input type="number" name="quantity" placeholder="จำนวน" required>
    <button type="submit" name="sell">ขายสินค้า</button>
</form>
