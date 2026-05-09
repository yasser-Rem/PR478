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
    <button id="darkBtn" onclick="dark(this)">الوضع الليلي </button>
    <nav> 
            <a href="index.php">الرئيسية</a>
            <a href="Regions.php">المناطق</a>
            <a href="login.php">دخول المشرف </a>
            
            
    </nav>
    
    <p>اكتشف السعودية</p>
</header>
<main style="padding:10px 400px 10px 400px">
<div id="details_box">
<?php
include 'db.php';
$id=$_GET["id"];
$sql="SELECT * FROM المناطق WHERE id='$id'";
$result=mysqli_query($conn, $sql);
$row=mysqli_fetch_assoc($result);
$lan = explode("،", $row["Landmarks"]);
$query="SELECT *
FROM الصور 
WHERE الصور.region_id = '$id' ";
$res=mysqli_query($conn, $query);


?>
<img src="images/<?php echo $row['main_image'];?>" width="100%" height="38%">

<h1><?php echo htmlspecialchars($row["name"]);?></h1>

<p><?php echo htmlspecialchars($row["description"]); ?></p>

<div id="small-box">
<h2>معلومات سريعة</h2>
<ul>

<li>الموقع :<?php echo htmlspecialchars($row["location"]);?> </li>


<li>أهم المميزات : <?php echo htmlspecialchars($row["Features"]);?> </li>


<li>أشهر الأنشطة :<?php echo htmlspecialchars($row["Activities"]);?> </li>
</ul>
</div>

<h2>أبرز المعالم</h2>
<ul>
<?php foreach ($lan as $land){?> 
<li><?php echo htmlspecialchars($land); ?></li>
<?php } ?>

</ul>
<h2>معرض الصور</h2>
<div class="container">

<?php if(!empty($image['image'])){ while($image=mysqli_fetch_assoc($res)){ ?>
         <div class="boxi"> 
         <img  src="images/<?php echo htmlspecialchars($image['image']);?>" alt="مافي صور" ></div>
<?php }}else{ ?> <p> 🖼️ لا توجد صور لهذا المكان</p><?php } ?>


</div>
</main>
<footer>
 <blockquote> اكتشف السعودية_ جامعة الملك سعود</blockquote>
</footer>
<script src="interaction.js"></script>
</body>

</html>