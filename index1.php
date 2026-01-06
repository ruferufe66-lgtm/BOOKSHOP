<?php
session_start();
require_once "db.php";

$books = mysqli_query($conn, "SELECT * FROM book ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>مكتبة الكتب</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family: Tahoma, Arial;
    background:#f4f4f4;
    direction: rtl;
}

a{
    text-decoration:none;
}

/* ===== header ===== */
header{
    background:#222;
    color:white;
    padding:15px 40px;
}
header h1{
    margin:0;
    font-size:24px;
}
nav{
    margin-top:10px;
}
nav a{
    color:white;
    margin-left:15px;
    font-size:14px;
}

/* ===== المحتوى ===== */
.container{
    width:90%;
    margin:30px auto;
}
.section-title{
    text-align:center;
    margin-bottom:30px;
    font-size:26px;
}

.books{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:25px;
}

.book{
    background:white;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    overflow:hidden;
    transition:.3s;
}
.book:hover{
    transform:translateY(-5px);
}
.book img{
    width:100%;
    height:260px;
    object-fit:cover;
}
.book .info{
    padding:15px;
}
.book h3{
    margin:0 0 10px;
    font-size:18px;
}
.book p{
    font-size:14px;
    color:#555;
    height:60px;
    overflow:hidden;
}
.price{
    color:#009688;
    font-weight:bold;
    margin-top:10px;
    font-size:16px;
}

/* زر السلة */
.cart{
    display:block;
    margin-top:10px;
    padding:8px;
    background:#009688;
    color:white;
    text-align:center;
    border-radius:5px;
    font-size:14px;
}
.cart:hover{
    background:#00796b;
}

/* ===== footer ===== */
footer{
    background:#222;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:40px;
    font-size:14px;
}
</style>
</head>

<body>

<header>
    <h1>📚 مكتبة الكتب</h1>
    <nav>
        <a href="index.php">الرئيسية</a>

        <?php if(isset($_SESSION['user'])){ ?>
            <a href="logout.php">تسجيل الخروج</a>
        <?php }else{ ?>
            <a href="reqister.php">إنشاء حساب</a>
            <a href="login22.php">تسجيل الدخول</a>
        <?php } ?>
    </nav>
</header>

<div class="container">
    <h2 class="section-title">جميع الكتب</h2>

    <div class="books">
        <?php while($row = mysqli_fetch_assoc($books)){ ?>
            <div class="book">
                <img src="uploads/<?php echo $row['img']; ?>" alt="كتاب">
                <div class="info">
                    <h3><?php echo $row['name']; ?></h3>
                    <p><?php echo $row['dis']; ?></p>
                    <div class="price"><?php echo $row['price']; ?> $</div>

                    <?php if(isset($_SESSION['user'])){ ?>
                        <a class="cart" href="#">إضافة إلى السلة</a>
                    <?php } ?>

                </div>
            </div>
        <?php } ?>
    </div>
</div>

<footer>
    جميع الحقوق محفوظة © <?php echo date("Y"); ?> | مكتبة الكتب
</footer>

</body>
</html>
