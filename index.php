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
<main>

<section id="welcome">
    <h1>استكشاف المملكة العربية السعودية</h1>
<p>
مرحبًا بكم في موقع لاستكشاف المملكة العربية السعودية 
<a href="Regions.php">ابدأ رحلتك</a>
</p>
</section>


<div class ="box">
<section id ="introduction">
    <h2>موقع استكشاف جمال المملكة العربية السعودية</h2>
    <p>  المملكة العربية السعودية، هي دولة تقع في الشرق الأوسط. تشتهر بتاريخها الغني، وثقافتها المتنوعة， ومعالمها السياحية الرائعة من الصحراء الشاسعة إلى المدن الحديثة， تقدم المملكة العربية السعودية تجربة فريدة للمسافرين.</p>
</section>
</div>
<div class = "container">
<div class ="box">
<section id="purpose">
<h2>الهدف</h2>
<p>هدف هذا الموقع هو توفير معلومات شاملة ومفيدة للمسافرين و المقيمين الذين يرغبون في استكشاف المملكة العربية السعودية. سواء كنت تخطط لزيارة المعالم السياحية الشهيرة， أو ترغب في استكشاف الثقافة المحلية，  فإن هذا الموقع سيكون دليلك المثالي.</p>
</section>
</div>
<div class ="box">
<section id="regions">
    <h2>المناطق</h2>
    <p>  صفحة المناطق تقدم معلومات عن مختلف المناطق في المملكة العربية السعودية. وتضم:صور وعناوين والروابط</p>
</section>
</div>

<div class ="box">
<section id="details">
    <h2>التفاصيل </h2>
    <p>صفحة لعرض وصفا وصورا ومعلومات تاريخية عن كل منطقة مختارة</p>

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