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
   <button id="darkBtn" onclick="dark(this)" style="margin-right:0%">الوضع الليلي </button>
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
    $id=$_GET["id"];
    $query="SELECT * FROM المناطق WHERE id=$id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    $Oname = $row["name"];
    $Odescription = $row["description"];
    $Olocation = $row["location"];
    $Otype = $row["type"];
    $Ofeatures = $row["Features"];
    $Oactivities = $row["Activities"];
    $Olandmarks = $row["Landmarks"];
    $Oimage1 = $row["image"];
    $Omain_image=$row["main_image"];

    $query1="SELECT * FROM الصور WHERE region_id=$id";
    $result1 = mysqli_query($conn, $query1);
   $images=[];
   $imagesid=[];
    while( $row = mysqli_fetch_assoc($result1)){
     $images[]=$row["image"];
     $imagesid[]=$row["id"];
    }
    if(isset($_POST["del"])){
        
        $delete = "DELETE FROM المناطق WHERE id='$id'";

        mysqli_query($conn, $delete);
        header("Location: dashboard.php");
     exit();
    }
    if(isset($_POST["stay"])){
      header("Location: Edite.php?id=$id");
         exit();
    }

  if(isset($_POST["Edit"])){
    
    if(empty($_POST["name"]) ||empty($_POST["description"]) ||empty($_POST["location"]) ||empty($_POST["type"]) ||empty($_POST["features"]) ||

    empty($_POST["activities"]) ||empty($_POST["landmarks"]) 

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
    
    if(empty($_FILES["image1"]["name"])){$image1=$Oimage1; }
    else{$image1 = $_FILES["image1"]["name"];}
    if(empty($_FILES["main_image"]["name"])){$main_image=$Omain_image; }
    else{$main_image = $_FILES["main_image"]["name"];}
    

    

    move_uploaded_file(
        $_FILES["main_image"]["tmp_name"],
        "images/" . $main_image
    );
    move_uploaded_file(
    $_FILES["image1"]["tmp_name"],
    "images/" . $image1
   );
   
    

    $sql = "UPDATE المناطق SET

     type='$type',
     name='$name',
    main_image='$main_image',
    description='$description',
    location='$location',
    Features='$features',
    Activities='$activities',
    Landmarks='$landmarks',
    image='$image1'

     WHERE id='$id'";
    
    mysqli_query($conn, $sql);
    $region_id = $id;

   
 for($i = 2; $i <= 3; $i++){

    if(!empty($_FILES["image$i"]["name"])){
        
        $image = $_FILES["image$i"]["name"];
        move_uploaded_file(
            $_FILES["image$i"]["tmp_name"],
            "images/" . $image
        );
         $sql_image =  "UPDATE الصور SET
                        image='$image'
                        WHERE region_id='$region_id'
                        AND   id='$image_id'";

        mysqli_query($conn, $sql_image);
    }
   
        
        
       
       
    
}

    $correct= "تم تعديل بنجاح";
     }}


  
  ?>
    
    <p>لوحة تحكم المشرف  </p>
</header>
<main style="padding:30px 25%">

 <h1 style="padding-right:70px">تحديث المكان</h1>
 <div id="all">
 
 <div id="add-box" style="width:100%">
  <form method="POST" enctype="multipart/form-data">
   <h1>تعديل البيانات</h1><br>
   <?php if($error != ""){?><p id="error" style="color:red"><?php echo $error; ?> </p>

<?php } ?>
<?php if($correct != ""){?><p id="error" style="color:green"><?php echo $correct; ?> </p>

<?php } ?>
   <label>اسم المكان </label>

 <input  class="input" type="text" name="name" value="<?php echo htmlspecialchars($Oname); ?>" type="text"> <br>
 
   <label>تحديث الصورة الرئيسية للمكان</label> <input id="main-image" type="file" name="main_image" ><br>

   <label>الوصف </label> <textarea  style="overflow: auto;" placeholder="مثال: مدينة تاريخية تشتهر بالمعالم السياحية والأسواق التقليدية" name="description"> <?php echo htmlspecialchars($Odescription); ?></textarea><br>
   <label>الموقع</label><br> 
     <select name="location" value="<?php echo htmlspecialchars($Olocation); ?>">
     <option disabled > اختر المنطقة</option>
       <option <?php if($Otype=="منطقة الرياض") echo "selected"; ?>>منطقة الرياض</option>
       <option<?php if($Otype=="منطقة مكة المكرمة") echo "selected"; ?>>منطقة مكة المكرمة</option>
       <option<?php if($Otype=="منطقة القصيم ") echo "selected"; ?>>منطقة القصيم </option>
       <option<?php if($Otype=="المنطفة الشرقية") echo "selected"; ?>>المنطفة الشرقية</option>
       <option<?php if($Otype=="منطقة المدينة المنورة") echo "selected"; ?>>منطقة المدينة المنورة</option>
       <option<?php if($Otype==" منطقة حائل") echo "selected"; ?>> منطقة حائل</option>
       <option<?php if($Otype=="منطفة تبوك") echo "selected"; ?>>منطفة تبوك</option>
       <option<?php if($Otype=="منطقة الحدود الشمالية") echo "selected"; ?>>منطقة الحدود الشمالية</option>
       <option<?php if($Otype=="منطقة جازان") echo "selected"; ?>>منطقة جازان</option>
       <option<?php if($Otype=="منطقة نجران") echo "selected"; ?>>منطقة نجران</option>
       <option<?php if($Otype=="منطفة الباحة") echo "selected"; ?>>منطفة الباحة</option>
       <option<?php if($Otype=="منطقة الجوف") echo "selected"; ?>>منطقة الجوف</option>
       <option<?php if($Otype=="منطقة عسير") echo "selected"; ?>>منطقة عسير</option>
       
       </select ><br>

       <label>التصنيف</label><br> <select name="type" value="<?php echo htmlspecialchars($Otype); ?>">
       
       <option <?php if($Otype=="غربية") echo "selected"; ?>>غربية</option>
       <option <?php if($Otype=="شمالية") echo "selected"; ?>>شمالية</option>
       <option <?php if($Otype=="شرقية") echo "selected"; ?>>شرقية</option>
       <option <?php if($Otype=="جنوبية") echo "selected"; ?>>جنوبية</option>
       <option <?php if($Otype=="وسطى") echo "selected"; ?>>وسطى</option>
       
       
       </select><br>

   <label>المميزات</label> <input value="<?php echo htmlspecialchars($Ofeatures); ?>"style="overflow: auto;" type="text" placeholder="مثال:طبيعة جبلية، طقس معتدل، تراث تاريخي" name="features"><br>
   <label>الأنشطة</label> <input value="<?php echo htmlspecialchars($Oactivities); ?>"  style="overflow: auto;" type="text" placeholder="مثال:التخييم، التصوير، التسوق، الرحلات" name="activities"><br>
   <label>المعالم(أفصل بينها بفاصلة) </label> <input value="<?php echo htmlspecialchars($Olandmarks); ?>"  style="overflow: auto;" type="text" placeholder="مثال: قلعة تبوك، جبل اللوز، السوق القديم" name="landmarks"><br>
 <br>
   <h2>تحديث صور المعرض(اختياري) </h2><br>
   <label>صورة العرض الأولى</label><input type="file" name="image1"><br>
   <label> صورة العرض الثانية(اختياري) </label><input   type="file" name="image2"><br>
   <label>صورة العرض الثالثة (اختياري) </label><input  type="file" name="image3"><br>
   <br>

   <button name="Edit" >حفظ التعديلات</button>

   

  </form>
 </div>
 <div id="update">
      <section>
        <h2>المكان المحدد لتحديث</h2>
        <h3>اسم المكان</h3>
         <p style="font-size:20px"> <?php echo htmlspecialchars($Oname);?></p>
         <form method="POST">
        <button name="del" id="del">احذف المكان</button>
        <button name="stay" id="stay">البقاء على التحديثات الحالية</button></form>
</section>
  <section>
   <h3>المعاينة</h3>
   <h4>الصورة الرئيسية الحالية</h4>
   <img src="images/<?php echo htmlspecialchars($Omain_image);?>" >

   <h4>صور المعرض الحالية</h4>

   <div id="current">
    <?php foreach($images as $imageC){?>
    <img src="images/<?php echo htmlspecialchars($imageC);?>" width="100%" height="38%">
  <?php } ?>
    <div>
   </section>
</div>
</div>
</main>
<footer>
 <blockquote> اكتشف السعودية_ جامعة الملك سعود</blockquote>
</footer>
<script src="interaction.js"></script>
</body>

</html>