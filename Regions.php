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
<main style="padding:100px">
<h1 style="margin:10px 100px;"> معرض المناطق </h1>
<p style="margin:0px 100px; font-size 15px;">ابحث او صف النتائج ثم اضغط على أي منطقة للإنتقال إلى صفحة التفاصيل</p>
<form  method="POST">
     <div id="searchBox">
     <select id="direction" name="region" onchange="this.form.submit()">
       <option  selected>كل المناطق</option>
       <option <?php if(isset($_POST["region"]) && $_POST["region"]=="غربية") echo "selected"; ?>>غربية</option>
       <option<?php if(isset($_POST["region"]) && $_POST["region"]=="شمالية") echo "selected"; ?>>شمالية</option>
       <option<?php if(isset($_POST["region"]) && $_POST["region"]=="شرقية") echo "selected"; ?>>شرقية</option>
       <option<?php if(isset($_POST["region"]) && $_POST["region"]=="جنوبية") echo "selected"; ?>>جنوبية</option>
       <option<?php if(isset($_POST["region"]) && $_POST["region"]=="وسطى") echo "selected"; ?>>وسطى</option>
       
       
       </select>
    
    <input id="search"
        type="search"
        name="search"
        placeholder="ابحث عن منطقة أو مدينة... "
        
    >
  </div>
</form>
<div class="containerR">
<?php
include "db.php";
$query = "SELECT * FROM المناطق WHERE 1";

if(!empty($_POST["search"])){
    $search = $_POST["search"];

    $query .= " AND (
        name LIKE '%$search%'
        OR location LIKE '%$search%'
        OR type LIKE '%$search%'
    )";
}

if(!empty($_POST["region"])){
    $type = $_POST["region"];

    if($type != "كل المناطق"){
        $query .= " AND type='$type'";
    }
}
        $doc = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($doc)){
?>
<a 
href="details.php?id=<?php echo $row['id']; ?>"
class="card-link"
>
<div class="boxR">

    <img src="images/<?php echo $row['main_image'];?>"width="100%"height="200px">
     <p id="loc">
        <?php echo htmlspecialchars($row["type"]); ?>
    </p>
    <h2>
        <?php echo htmlspecialchars($row["name"]); ?>

    </h2>

    

    <p>
        <?php echo htmlspecialchars($row["Features"]); ?>
        
    </p>

</div>
</a>

<?php } ?>
   
</div>
</main>
<footer>
 <blockquote> اكتشف السعودية_ جامعة الملك سعود</blockquote>
</footer>
<script src="interaction.js"></script>
</body>

</html>