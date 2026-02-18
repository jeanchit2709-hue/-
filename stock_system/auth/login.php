<?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE username='$u' AND password='$p'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)==1){
        $_SESSION['user'] = $u;
        header("Location: ../index.php");
    }else{
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ | ระบบจัดการสต๊อกสินค้า</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="login-page">

<div class="login-box">
    <div class="login-header">
        <h1>📦 Stock System</h1>
        <p>ระบบจัดการสต๊อกสินค้า</p>
    </div>

    <?php if(isset($error)){ ?>
        <div class="error"><?= $error; ?></div>
    <?php } ?>

    <form method="post">
        <label>ชื่อผู้ใช้</label>
        <input type="text" name="username" placeholder="Username" required>

        <label>รหัสผ่าน</label>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">เข้าสู่ระบบ</button>
    </form>

    <div class="login-footer">
        <small>รายวิชา การพัฒนาเว็บไซต์ | ระดับ ปวช</small>
    </div>
</div>

</body>
</html>
