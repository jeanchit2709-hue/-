<?php
include('../config/db.php');

$sql = "SELECT * FROM products WHERE qty > 0";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>ขายสินค้า</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

.container{
    width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

select,input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
}

button{
    width:100%;
    padding:12px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#218838;
}

/* กล่องแจ้งเตือนขายสำเร็จ */
.success-box{
    background:#d4edda;      /* สีพื้นหลังเขียวอ่อน */
    color:#155724;           /* สีตัวอักษรเขียวเข้ม */
    padding:15px;            /* เว้นขอบด้านใน */
    border-radius:8px;       /* มุมโค้ง */
    margin-bottom:20px;      /* เว้นระยะด้านล่าง */
    text-align:center;       /* จัดข้อความกึ่งกลาง */
    font-weight:bold;        /* ตัวหนา */
    box-shadow:0 4px 8px rgba(0,0,0,0.1); /* เงา */
    animation:fadeIn 0.5s ease-in-out; /* เอฟเฟกต์ */
}

/* เอฟเฟกต์เลื่อนลงนิดๆ ตอนแสดง */
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(-10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
.back-btn{
    width:100%;              /* เต็มความกว้าง */
    padding:12px;            /* ความสูงปุ่ม */
    margin-top:12px;         /* เว้นระยะจากปุ่มบน */
    background:#6c757d;      /* สีเทา */
    color:white;             /* ตัวหนังสือสีขาว */
    border:none;             /* เอาเส้นขอบออก */
    border-radius:8px;       /* มุมโค้ง */
    font-size:15px;
    cursor:pointer;          /* เมาส์เป็นรูปมือ */
    transition:all 0.3s ease;
}

/* ตอนเอาเมาส์ชี้ */
.back-btn:hover{
    background:#545b62;      /* เทาเข้ม */
    transform:translateY(-2px);  /* ขยับขึ้นนิดนึง */
}

</style>

</head>
<body>

<div class="container">

<?php if(isset($_GET['success'])): ?>
<div class="success-box">
    ✅ ขายสินค้าเรียบร้อยแล้ว
</div>
<?php endif; ?>



<h2>🛒 ขายสินค้า</h2>

<form action="sell_process.php" method="POST">

<label>เลือกสินค้า</label>
<select name="product_id" required>
<option value="">-- เลือกสินค้า --</option>

<?php while($row = $result->fetch_assoc()): ?>
<option 
    value="<?= $row['id']; ?>"
    data-price="<?= $row['price']; ?>"
>
<?= $row['name']; ?> 
(คงเหลือ <?= $row['qty']; ?> ชิ้น)
</option>
<?php endwhile; ?>

</select>

<label>จำนวนที่ขาย</label>
<input type="number" name="sell_qty" min="1" required>

<label>ราคาต่อชิ้น</label>
<input type="text" id="price" readonly>

<label>ราคารวม</label>
<input type="text" id="total" readonly>

<script>

const productSelect = document.querySelector("select[name='product_id']");
const qtyInput = document.querySelector("input[name='sell_qty']");
const priceInput = document.getElementById("price");
const totalInput = document.getElementById("total");

function calculateTotal() {

    let selectedOption = productSelect.options[productSelect.selectedIndex];
    let price = selectedOption.getAttribute("data-price");

    if(price){
        priceInput.value = parseFloat(price).toFixed(2);
    } else {
        priceInput.value = '';
    }

    let qty = qtyInput.value;

    if(price && qty){
        let total = price * qty;
        totalInput.value = parseFloat(total).toFixed(2);
    } else {
        totalInput.value = '';
    }
}

productSelect.addEventListener("change", calculateTotal);
qtyInput.addEventListener("input", calculateTotal);

</script>


<button type="submit">💰 กดซื้อสินค้า</button>

<button type="button" class="back-btn" onclick="goHome()">
    🏠 กลับหน้าหลัก
</button>



</form>

</div>

<script>
setTimeout(function(){
    const box = document.querySelector(".success-box");
    if(box){
        box.style.display = "none";
    }
},3000);
</script>

<script>
function goHome(){
    window.location.href = "../index.php";
}
</script>

</body>
</html>

