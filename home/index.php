<?php 
session_start();
include "../incude/db.php";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
   <link rel="stylesheet" href="./css/styles.css">
</head>

<body id="hom">
    <div class="div-all">
        <div class="header">
            <div class="header_link">
                <div class="div-1"> وهيب المحيا</div>
                <div class="loge">
                    <img src="../image/logo.png" alt="auhv">
                </div>
                <div class="div-2"> <a href="#hom">الصفحة الرئيسية </a></div>
                <div class="div-2"> <a href="#profile">معرض الاقسام </a></div>
                <div class="div-2"> <a href="../logen/">تسجيل الدخول</a></div>
                <div class="div-2"> <a href="../logen/res.php">حسابي</a></div>
                <div class="div-1">
                    <?php if(isset($_SESSION['user']['name'])):?>
                    <label>مرحبا</label>  :  <span><?php echo $_SESSION['user']['name'];?></span>
                    <?php endif;?>
                </div>
            </div>
  
            <br><br><br>
            <div class="imglogo"  id="imgfile"><br>
            <?php 
    $select="SELECT * FROM portfolio_items";
    $query=mysqli_query($conn,$select);
    $images = [];
    while($row = mysqli_fetch_assoc($query)) {
        $images[] = $row;
    }
    
    // عرض الصور مع جعل الأولى نشطة
    foreach($images as $index => $row):?>
        <img src="../<?php echo $row['path']?>" alt="a" class="<?php echo $index === 0 ? 'active' : ''; ?>">
    <?php endforeach; ?>
            </div><br><br><br><br><br>
            <hr><br><br><br>
            <div class="div-text">
                <h1> اهلان بكم في عالم الصور والتصميم البداعي </h1>
                <p>كن مستعدن لخذ رحلة مشوقه في جميع اقسام الموقع المتنوعه وتتبع العروض المغريه واطلع على المنتجات
                    الجديده</p>
            </div>
            <div class="text-this" id="myi">
                <div class="div_rigth">
                    <h1>من نحن </h1>
                    <p> اولان نتشرف بي زيارتكم في صحتنا الاكترونية نرحب بكم ونتمنا إعجابكم
                        محلات الطيب للتجارة العامة في عالم الخردوات من الاقسام الذي يقدمة المحلا ادوات مدرسية
                        وادوات تجميل والعاب اطفال ومستلزمات التنظيف وغيره الكثير
                    </p>
                </div>
            </div>
            <div class="text-this" id="alhdiv">
                <div class="div_rigth">
                    <h1>الأهداف</h1>
                    <p>
   عرض الأعمال بشكل مرتب وجذاب يعكس هوية المبدع.<br>
   تسهيل وصول الزوار إلى تفاصيل كل عمل بوضوح واحترافية.<br>
     بناء منصة شخصية تعزز فرص التواصل والتعاون مع الآخرين.<br>
     تحديث المعرض باستمرار لمواكبة التجديد والإبداع.<br>
                    </p>
                </div>
            </div>
             <div class="text-this" id="mypost">
                <div class="div_rigth">
                    <h1>رسالتنا</h1>
                    <p>تقديم محتوى فني منظم وسهل التصفح يعكس جودة الأعمال.
توفير تجربة مشاهدة ممتعة تعزز التقدير للفن والإبداع.
المساهمة في بناء مساحة شخصية تُبرز التميز وتدعم فرص التعاون.</p>
                </div>
                 <div class="div_left">
                    <img src="../image/logo.png" alt="img">
                </div>
            </div>
 <div class="text-this" id="roaih">
                <div class="div_rigth">
                    <h1>الرؤية</h1>
                   <p>يهدف المعرض إلى تقديم الأعمال بطريقة تعكس الإبداع والاحترافية.
يسعى إلى إبراز الهوية الفنية بأسلوب واضح وجذاب.
الغاية هي إلهام الزوار وفتح آفاق جديدة للتواصل والإبداع.</p>
                </div>
                <div class="div_left">
                    <img src="../image/logo.png" alt="img">
                </div>
            </div>
        </div><br><br><br>
        <center><h1>اكثر الاقسام زيارة</h1></center><br><br>
        <div class="tab_sh" >
            <div class="container_sh" id="ttrending">
            </div>    
        </div>
<br>
<center><h1>معرض الاقسام  </h1></center><br><br>
<div class="main" id="profile">
    <?php 
    $select="SELECT id,classl,path FROM portfolio_items GROUP BY classl";
    $query=mysqli_query($conn,$select);
    while($row=mysqli_fetch_assoc($query)):
    ?>
<div class="dept-div">
<?php 
$URL=$row['path'];
  $array=$row;
?>
 <img src="../<?php echo $URL; ?> " alt="لاتوجد صورة  ">
 <h3><?php echo $row['classl']; ?></h3>  
  
   <p><a href="descimage.php?idclassl=<?php echo $row['id'];?>">
    المزيد من التفاصيل 
   </a> </p>
 
   </div>
                <!---->
               
                 <!---->
              
<?php 
endwhile;
?>
</div>
        <br>
        <footer>
            <div class="column">
                <h3>روابط سريعة </h3>
                <ul>
                    <li><a href="#">الرئيسية </a></li>
                    <li><a href="#profile">  الاقسام </a></li>
                    <li><a href="#myi"> من نحن </a></li>
                    <li><a href="#imgfile"> معرض الصور </a></li>
                    <li><a href="#ttrending"> الاكثر مشاهدة </a></li>
                    <li><a href="#alhdiv"> الاهداف </a></li>
                    <li><a href="#roaih"> رؤيتنا  </a></li>
                    <li><a href="#mypost">رسالتنا</a></li>
                </ul>
            </div>
             <div class="column">
                <h3>خدماتنا</h3>
                <ul>
                    <li><a href="#">تصميم قوالب</a></li>
                    <li><a href="#"> برمجة وتطوير الويب </a></li>
                    <li><a href="#">تصميم الصور الاحترافية </a></li>
                </ul>
            </div>
            <div class="column">
                <h3> معلومات التواصل </h3>
                <ul>
                    <li><a href="mailto:waheebameenal@gmail.com">بريد إلكتروني</a></li>
                    <li><a href="tel:+967730226681"> اتصال</a></li>
                    <li><a href="https://wa.me/734439126">وتس اب </a></li>
                </ul>
            </div>
             <div class="column">
                <h3>تابعنا</h3>
                <ul>
                    <li><a href="#"> قناة وتس </a></li>
                    <li><a href="#">فيسبوك</a></li>
                    <li><a href="#">انستغرام </a></li>
                </ul>
            </div>
             <div class="footer"> 
            <center><span class="chip"> برمجة: <strong> وهيب المحيا </strong></span><br><br>
            <span class="chip">  جميع الحقوق محفوضة <strong> &copy; 2025 waheeb ameen</strong></span>
            </center>
            </div>
        </footer>
    </div>
<script src="./js/home.js"></script>

<script>
    /*
     <div class="footer">
      <a href="#">اعداد الحساب   </a>
      <a href="#"> الامدونة  </a>
      <a href="#"> عن الموقع  </a>
      <a href="#"> السيرة الذاتية لمبرمج الموقع  </a>
      <a href="#"> من نحن </a>
      <a href="#">معرض الاقسام </a>
      <a href="#">البريد الكتروني</a>
            </div>
     */
    // دالة لتشغيل الشريط المتحرك للصور
    function startImageSlider() {
        const images = document.querySelectorAll('.imglogo img');
        let currentIndex = 0;
        
        if (images.length === 0) return;
        
        // تأكد من أن الصورة الأولى فقط مرئية في البداية
        images.forEach((img, index) => {
            if (index === 0) {
                img.classList.add('active');
            } else {
                img.classList.remove('active');
            }
        });
        
        // تغيير الصورة كل 3 ثوان
        setInterval(() => {
            // إخفاء الصورة الحالية
            images[currentIndex].classList.remove('active');
            
            // الانتقال للصورة التالية
            currentIndex = (currentIndex + 1) % images.length;
            
            // إظهار الصورة الجديدة
            images[currentIndex].classList.add('active');
        }, 2000);
    }
    
    // بدء التشغيل عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', startImageSlider);
</script>
</body>

</html>