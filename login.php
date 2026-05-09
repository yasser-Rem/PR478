<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>استكشاف المملكة العربية السعودية</title>
    <link rel="stylesheet" href="Style.css">
    <script>
    if(localStorage.getItem("theme") === "dark"){
    document.documentElement.classList.add("dark");
        
    }
    
</script>
</head>
<body >
<header>
    <button id="darkBtn" onclick="dark(this)">الوضع الليلي </button>
    <nav> 
            <a href="index.php" id="return">العودة للموقع</a>    
    </nav>
    
    <p>لوحة المشرف </p>
</header>
<main >
<?php 
session_start();
include "db.php";
$error = "";
if (isset($_POST["login"])){

$username=$_POST["username"];
$pass=$_POST["pass"];
  $val = "SELECT * FROM Admin
        WHERE name='$username'
        AND password='$pass'";
        $vald = mysqli_query($conn, $val);

if( mysqli_num_rows($vald) > 0){
    $_SESSION["admin"]=$username;
    header("Location:dashboard.php");
    exit();
}
 else{
        $error= "اسم المستخدم أو كلمة المرور غير صحيحة";
    }

}

?>
<div id="login">
<form method="POST" id="logbox">
  <p class="login-title">تسجيل دخول المشرف</p>
  <label>اسم المستخدم</label>
 
  <br>
   <input type="text" name="username" placeholder="admin" >
  <br>
  
  <label>كلمة المرور</label>
  <br>
  
  <input type="password" name="pass" placeholder="1234" style="color:white" required>
   <br>
  <button name="login">  دخول </button>
  <?php if($error != ""){ ?>

    <p id="error">
        <?php echo $error; ?>
    </p>

    <?php } ?>
</form>
</div>
</main>
<footer>
 <blockquote> اكتشف السعودية_ جامعة الملك سعود</blockquote>
</footer>
<script src="interaction.js"></script>
</body>

</html>