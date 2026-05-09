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
   <button id="darkBtn" onclick="dark(this)" style="margin-right:83%">الوضع الليلي </button>
   <a href="dashboard.php" id="back">العودة</a>
   <?php

  session_start();
   $error="";
   $correct= "";
   if(!isset($_SESSION["admin"])){ header("Location: login.php"); exit();}
  if(isset($_POST['log_out'])){
    session_unset();

    session_destroy();

    header("Location: login.php");

    exit();
  }
  include "db.php";
  if(isset($_POST["write"])){
    
    if(empty($_POST["name"]) ||empty($_POST["description"]) ||empty($_POST["location"]) ||empty($_POST["type"]) ||empty($_POST["features"]) ||

    empty($_POST["activities"]) ||empty($_POST["landmarks"]) || empty($_FILES["main_image"]["name"]) || empty($_FILES["image1"]["name"])

){

    $error= "يرجى تعبئة جميع الحقول المطلوبة";

}
else{

    


    $name = $_POST["name"];
    $description = $_POST["description"];
    $location = $_POST["location"];
    $type = $_POST["type"];
    $features = $_POST["features"];
    $activities = $_POST["activities"];
    $landmarks = $_POST["landmarks"];
    $image1 = $_FILES["image1"]["name"];
    

    $main_image = $_FILES["main_image"]["name"];

    move_uploaded_file(
        $_FILES["main_image"]["tmp_name"],
        "images/" . $main_image
    );
    move_uploaded_file(
    $_FILES["image1"]["tmp_name"],
    "images/" . $image1
   );
   
    

    $sql = "INSERT INTO المناطق
    (type,name, main_image, description, location,  Features, Activities, Landmarks,image)
    VALUES
    ('$type','$name', '$main_image', '$description', '$location',  '$features', '$activities', '$landmarks','$image1')";
    
    mysqli_query($conn, $sql);
    $region_id = mysqli_insert_id($conn);

   
 for($i = 2; $i <= 3; $i++){

    if(!empty($_FILES["image$i"]["name"])){

        $image = $_FILES["image$i"]["name"];

        move_uploaded_file(
            $_FILES["image$i"]["tmp_name"],
            "images/" . $image
        );

        $sql_image = "INSERT INTO الصور (region_id, image)
                      VALUES ('$region_id', '$image')";

        mysqli_query($conn, $sql_image);
    }
}

    $correct= "تمت الإضافة بنجاح";
     }}


  
  ?>
    
    <p>لوحة تحكم المشرف  </p>
</header>
<main style="padding:30px 25%">
 <div id="add-box">
  <form method="POST" enctype="multipart/form-data">
   <h1>إضافة مكان جديد</h1><br>
   <?php if($error != ""){?><p id="error" style="color:red"><?php echo $error; ?> </p>

<?php } ?>
<?php if($correct != ""){?><p id="error" style="color:green"><?php echo $error; ?> </p>

<?php } ?>
   <label>اسم المكان </label>

 <input  class="input" type="text" name="name" placeholder="مثال:العلا" type="text"> <br>
 
   <label>الصوورة الرئيسية للمكان</label> <input id="main-image" type="file" name="main_image" ><br>

   <label>الوصف </label> <textarea style="overflow: auto;" placeholder="مثال: مدينة تاريخية تشتهر بالمعالم السياحية والأسواق التقليدية" name="description"></textarea><br>
   <label>الموقع</label><br> 
     <select name="location">
     <option disabled selected> اختر المنطقة</option>
       <option>منطقة الرياض</option>
       <option>منطقة مكة المكرمة</option>
       <option>منطقة القصيم </option>
       <option>المنطفة الشرقية</option>
       <option>منطقة المدينة المنورة</option>
       <option> منطقة حائل</option>
       <option>منطفة تبوك</option>
       <option>منطقة الحدود الشمالية</option>
       <option>منطقة جازان</option>
       <option>منطقة نجران</option>
       <option>منطفة الباحة</option>
       <option>منطقة الجوف</option>
       <option>منطقة عسير</option>
       
       </select ><br>

       <label>التصنيف</label><br> <select name="type">
       <option disabled selected> اختر الجهة</option>
       <option>غربية</option>
       <option>شمالية</option>
       <option>شرقية</option>
       <option>جنوبية</option>
       <option>وسطى</option>
       
       
       </select><br>

   <label>المميزات</label> <input style="overflow: auto;" type="text" placeholder="مثال:طبيعة جبلية، طقس معتدل، تراث تاريخي" name="features"><br>
   <label>الأنشطة</label> <input style="overflow: auto;" type="text" placeholder="مثال:التخييم، التصوير، التسوق، الرحلات" name="activities"><br>
   <label>المعالم(أفصل بينها بفاصلة) </label> <input style="overflow: auto;" type="text" placeholder="مثال: قلعة تبوك، جبل اللوز، السوق القديم" name="landmarks"><br>
 <br>
   <h2>صور المعرض</h2><br>
   <label>صورة العرض الأولى</label><input type="file" name="image1"><br>
   <label> صورة العرض الثانية(اختياري) </label><input type="file" name="image2"><br>
   <label>صورة العرض الثالثة (اختياري) </label><input type="file" name="image3"><br>
   <br>

   <button name="write" >إضافة المكان</button>

   

  </form>
 </div>

</main>
<footer>
 <blockquote> اكتشف السعودية_ جامعة الملك سعود</blockquote>
</footer>
<script src="interaction.js"></script>
</body>

</html>