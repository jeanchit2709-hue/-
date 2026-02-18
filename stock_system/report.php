<?php
require_once "config.php";

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>รายงานสินค้า</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin:0;
            padding:20px;
        }

        .container{
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        h1{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#007bff;
            color:white;
            padding:10px;
        }

        td{
            padding:10px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }

        tr:hover{
            background:#f1f1f1;
        }

        .total-box{
            margin-top:20px;
            font-size:18px;
            font-weight:bold;
            text-align:right;
        }

        .btn-print{
            background:#28a745;
            color:white;
            padding:8px 15px;
            border:none;
            border-radius:5px;
            cursor:pointer;
            float:right;
            margin-bottom:15px;
        }

        .btn-print:hover{
            background:#218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📊 รายงานสินค้า</h1>
    <a href="index.php" class="btn-back">⬅ กลับหน้าหลัก</a>
    <button class="btn-print" onclick="window.print()">🖨 พิมพ์รายงาน</button>

    <table>
        <tr>
            <th>รหัสสินค้า</th>
            <th>ชื่อสินค้า</th>
            <th>ราคา</th>
            <th>จำนวนคงเหลือ</th>
        </tr>

        <?php
        $total = 0;
        while($row = mysqli_fetch_assoc($result)){
            $total += $row['price'] * $row['qty'];
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo number_format($row['price']); ?> บาท</td>
            <td><?php echo $row['qty']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <div class="total-box">
        มูลค่าสินค้าทั้งหมด:
        <?php echo number_format($total); ?> บาท
    </div>
</div>

</body>
</html>
