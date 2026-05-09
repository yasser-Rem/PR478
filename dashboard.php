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
<body>
<header>
    
    <form method="POST">

    <button name="log_out" id="logout" style="background-color:#8B0000" >
        تسجيل خروج
    </button>
    
   </form>
   <button id="darkBtn"  onclick="dark(this)" style="margin-right:67%">الوضع الليلي </button>
   <?php

  session_start();
   include "db.php";
  if(isset($_POST['log_out'])){
    session_unset();

    session_destroy();

    header("Location: login.php");

    exit();
  }
   if(!isset($_SESSION["admin"])){ header("Location: login.php"); exit();}

   if(isset($_POST["add"])){ header("Location: add.php"); exit();}

   if(isset($_POST["del"])){

    $id = $_POST["del"];

    $delete = "DELETE FROM المناطق WHERE id='$id'";

    if(mysqli_query($conn, $delete))
         $success = "تم حذف السجل بنجاح";
    header("Location: dashboard.php?msg=deleted");
    exit();
}
if(isset($_POST["edit"])){
    $id=$_POST["edit"];
    header("Location: Edite.php?id=$id");
}
  ?>
    
    <p>لوحة تحكم المشرف  </p>
</header>
<main style="padding:100px">
<section>
  

<?php if(isset($_GET["msg"]) && $_GET["msg"] == "deleted"){ ?>
    <p style="color:green;">تم حذف السجل بنجاح</p>
<?php } ?>
    <h1>إدارة المحتوى
  </h1>
    <p id="hint"> استخدم هذه الصفحة لإدارة محتوى الموقع من خلال عرض السجلات وإضافة أو تعديل أو حذف المحتوى</p>

    <form method="POST">
    <button name="add" id="add"> إضافة محتوى جديد</button>
    </form>

</section>
 <div id="table">
  <table>
   <tr> <th >الإجراءات</th> <th>الوصف</th> <th>التصنيف </th> <th>المنطقة</th><th>الاسم</th><th>ID</th> </tr>
   <?php 
  
  

   

   $query="SELECT * FROM المناطق";
   $doc=mysqli_query($conn,$query);
    
   while($row=mysqli_fetch_assoc($doc)){
     ?>
    <tr> <td> <form method="POST"> <button onclick="return confirm('هل أنت متأكد من حذف هذا المكان؟')" name="del" class="del" value="<?php echo $row['id']; ?>" >حذف</button>  <button name="edit" class="edit" value="<?php echo $row['id']; ?>">تعديل</button></form></td> <td > <div class="des"><?php echo htmlspecialchars($row["description"]); ?></div></td> 
     <td><?php echo htmlspecialchars($row["type"]); ?></td>  <td><?php echo htmlspecialchars($row["location"]); ?></td> <td><?php echo htmlspecialchars($row["name"]); ?></td>  <td><?php echo htmlspecialchars($row["id"]); ?></td> </tr>
   <?php } ?>


  </table>
</div>


</main>
<footer>
 <blockquote> اكتشف السعودية_ جامعة الملك سعود</blockquote>
</footer>
<script src="interaction.js"></script>
</body>

</html>