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
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            direction: rtl;
        }

        body {
            background: linear-gradient(-145deg, #A6E0EE, #17bfe9b2, #A16ECA, #ffffff);
            font-family: 'Almarai', sans-serif;
            min-height: 100vh;
        }

        .div-all {
            width: 100%;
            overflow-x: hidden;
        }

        /* تحسينات للرأس */
        .header_link {
            width: 100%;
            height: auto;
            min-height: 60px;
            background-color: rgba(0, 0, 0, 0.658);
            box-shadow: 0 2px 1px rgba(0, 0, 0, 0.5);
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header_link div {
            margin: 0;
        }

        .div-1, .div-2 a {
            text-decoration: none;
            color: white;
            padding: 0.6rem 1rem;
            border-radius: 10px;
            display: inline-block;
        }

        .div-2 a {
            border: 1px solid orange;
        }

        .div-2 a:hover {
            background-color: rgba(255, 166, 0, 0.3);
        }

        .loge {
            width: 80px;
            height: 52px;
            border-radius: 10px;
        }

        .loge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* تحسينات للشريط المتحرك */
        .imglogo {
            width: 70%;
            height: 500px;
            min-height: 300px;
            margin: 20px auto;
            padding: 10px;
            background: linear-gradient(-145deg, #A6E0EE, #A16ECA, #ffffff, #CA2D68);
            box-shadow: 0 12px 5px rgba(0, 0, 0, 0.9);
            position: relative;
            border-radius: 10px;
            overflow: hidden;
        }

        .imglogo img {
            width: 100%;
            height: 100%;
            position: absolute;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            z-index: 1;
            border-radius: 0px 30px 10px 20px;
            object-fit: cover;
            align-items: center;
        }

        .imglogo img.active {
            opacity: 1;
            z-index: 2;
        }

        /* تحسينات للنصوص */
        .div-text {
            width: 90%;
            height: auto;
            text-align: center;
            padding: 20px;
            margin: 20px auto;
        }

        .div-text h1 {
            margin-bottom: 15px;
        }

        /* تحسينات لمن نحن */
        .text-this {
            width: 90%;
            height: auto;
            background-color: #a6dfee5b;
            margin: 20px auto;
            position: relative;
            border-radius: 30px;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .div_rigth {
            width: 100%;
            padding: 15px;
            position: relative;
        }

        .div_rigth h1 {
            margin-bottom: 10px;
        }

        .div_rigth p {
            line-height: 35px;
            margin-bottom: 20px;
        }

        .div_rigth .link_d {
            width: auto;
            height: auto;
            background-color: rgba(0, 0, 0, 0.685);
            text-decoration: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border: 1px solid orange;
            border-radius: 10px;
            display: inline-block;
            margin-top: 10px;
        }

        .div_rigth .link_d:hover {
            background-color: rgb(209, 129, 32);
        }

        .div_left {
            width: 100%;
            text-align: center;
            margin-top: 20px;
        }

        .div_left img {
            width: 100%;
            max-width: 290px;
            height: auto;
        }

        /* تحسينات للأقسام */
        .tab_sh {
            width: 90%;
            background-color: #a6dfee5b;
            height: auto;
            margin: 20px auto;
            padding: 20px;
            position: relative;
            overflow: hidden;
            border-radius: 0px;
        }

        .container_sh {
            font-family: arial;
            width: 100%;
            height: auto;
            position: relative;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            transform: none;
            left: auto;
            top: auto;
        }

        .box_sh {
            width: 100%;
            max-width: 300px;
            height: auto;
            min-height: 350px;
            text-align: center;
            background: rgb(255, 252, 252);
            border-radius: 7px;
            margin-top: 20px;
            overflow: hidden;
            box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
            flex: 1 1 300px;
        }

        .box_sh:nth-child(2) {
            position: relative;
            bottom: 0;
        }

        .title {
            color: white;
            height: 60px;
            line-height: 60px;
            background: #299177;
            font-weight: 400;
            font-size: 25px;
        }

        .dbox {
            text-align: center;
            align-items: center;
            justify-items: center;
            padding: 10px;
        }

        .dbox img {
            width: 100%;
            max-width: 200px;
            height: 150px;
            border: 1px rgba(136, 122, 122, 0.24) solid;
            border-radius: 2px;
            padding: 2px;
            object-fit: cover;
        }

        .price {
            margin-top: 20px;
            font-size: 30px;
        }

        button {
            cursor: pointer;
            width: 80%;
            margin: 10px auto;
            height: 40px;
            font-size: 18px;
            border: none;
            background: #299177;
            border-radius: 7px;
            color: white;
            font-weight: 100;
            display: block;
        }

        /* تحسينات للمعرض */
        .main {
            width: 95%;
            height: auto;
            background-color: #a6dfee5b;
            margin: auto;
            padding: 10px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            justify-content: center;
            border-radius: 0px;
        }

        .dept-div {
            width: 100%;
            height: auto;
            background: #fffefeb9;
            backdrop-filter: blur(1px);
            border: 1px solid rgb(41, 41, 37);
            padding: 15px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .dept-div a {
            text-decoration: none;
        }

        .dept-div img {
            width: 100%;
            height: 160px;
            border: 1px rgba(92, 85, 85, 0.336) solid;
            border-radius: 5px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .dept-div p {
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
            color: #1d1c1c;
        }

        /* تحسينات للفوتر */
        .footer {
            width: 95%;
            height: auto;
            background-color: #16191af1;
            margin: 0 auto;
            color: #fff;
            border: black 1px solid;
            border-radius: 0px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }

        .footer a {
            padding: 10px;
            text-align: center;
            text-decoration: none;
            color: #fff;
            flex: 1 1 150px;
        }

        .waheeb {
            background-color: #051114;
            margin: 0 auto;
            color: #fff;
            width: 100%;
            text-align: center;
            padding: 10px;
        }

        /* وسائط استعلام للشاشات المتوسطة */
        @media (min-width: 768px) {
            .text-this {
                flex-direction: row;
            }

            .div_rigth {
                width: 60%;
            }

            .div_left {
                width: 40%;
                margin-top: 0;
            }

            .box_sh:nth-child(2) {
                bottom: 30px;
            }
        }

        /* وسائط استعلام للشاشات الكبيرة */
        @media (min-width: 1024px) {
            .header_link {
                padding-right: 30px;
                padding-left: 30px;
                gap: 30px;
            }

            .imglogo {
                height: 500px;
            }

            .container_sh {
                flex-wrap: nowrap;
            }

            .box_sh {
                width: 28%;
                margin-top: 40px;
            }
        }

        /* وسائط استعلام للشاشات الصغيرة جدًا */
        @media (max-width: 480px) {
            .header_link {
                justify-content: center;
            }

            .div-1, .div-2 a {
                padding: 0.4rem 0.8rem;
                font-size: 14px;
            }

            .imglogo {
                height: 250px;
            }

            .div-text h1 {
                font-size: 1.5rem;
            }

            .div-text p {
                font-size: 0.9rem;
            }

            .main {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                <div class="div-2"> <a href="#profile">معرض الصور  </a></div>
                <div class="div-2"> <a href="../logen/">تسجيل الدخول</a></div>
                <div class="div-2"> <a href="../logen/res.php">حسابي</a></div>
                <div class="div-1">
                    <?php if(isset($_SESSION['user']['name'])):?>
                    <label>مرحبا</label>  :  <span><?php echo $_SESSION['user']['name'];?></span>
                    <?php endif;?>
                </div>
            </div>
  
            <br><br><br>
            <div class="imglogo"><br>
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
            <div class="text-this">
                <div class="div_rigth">
                    <h1>من نحن </h1>
                    <p> اولان نتشرف بي زيارتكم في صحتنا الاكترونية نرحب بكم ونتمنا إعجابكم
                        محلات الطيب للتجارة العامة في عالم الخردوات من الاقسام الذي يقدمة المحلا ادوات مدرسية
                        وادوات تجميل والعاب اطفال ومستلزمات التنظيف وغيره الكثير
                    </p>
                    <center>
                        <a href="#" class="link_d"> استكشاف المزيد</a>
                    </center>

                </div>
                <div class="div_left">
                    <img src="../image/logo.png" alt="img">
                </div>

            </div>

        </div><br><br><br>
        <center><h1>اكثر الاقسام زيارة</h1></center><br><br>
        <div class="tab_sh">
           
            <div class="container_sh">
                <div class="box_sh">
                    <div class="title">العاب</div><br>
                    <div class="dbox"><img src="img1.png" alt=""></div>
                     <div class="price"></div><p>200  .<span>view</span></p>    
                     <button type="btn">Buy Now</button>
                </div>
                <div class="box_sh">
                    <div class="title" style="background: #cc2929;">مدرسية </div><br>
                    <div class="dbox"><img src="../image/logo.png" alt=""></div>
                  
                    <div class="price"></div><p>1000  .<span>view</span></p>
                     <button type="btn" style="background: #cc2929;">زيارة</button>
                </div>
                <div class="box_sh">
                    <div class="title">تجميل</div><br>
                    <div class="dbox"><img src="logo.png" alt=""></div>
                    
                     <div class="price"></div><p>200  .<span>view</span></p>
                     <button type="btn">Buy Now</button>
                </div>
               <div class="pre">
                
               </div>
                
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
            <div class="footer">
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
      <a href="#">one </a>
            </div>
            <div class="footer">
            <center><br><br> <p> waheeb ameen&copy; 2025 جميع الحقوق محفوضة </p><br><br></center>
            </div>
            <div class="footer">برمجة | وهيب المحيا</div>
        </footer>
        
    </div>


<script>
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