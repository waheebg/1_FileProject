
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>تفاصيل الصورة — معرض الفئة</title>
<link rel="stylesheet" href="./css/styledescT.css">
<style>
  .search{
    background-color: #fff;
    color:#000;
  }
 

</style>
</head>
<body>

  
  <div class="app">
    <!-- تفاصيل الصورة -->
    <aside class="panel details" aria-labelledby="photo-title" id="BoxphotoTitle">   
        
    </aside>
    <!-- صور تابعة لنفس الفئة -->
    <main class="panel gallery" aria-labelledby="gallery-title">
      <div class="gallery-head">
     <h2 id="gallery-title" class="gallery-title">صور من نفس الفئة</h2>
        <div class="filters" role="group" aria-label="عناصر التصفية">
          <label class="sr-only" for="select-sort">  ترتيب حسب </label>
          <select id="select-sort" class="select" aria-label="ترتيب حسب">
            <option  value="" disabled selected > ترتيب حسب </option>
            <option value="latest">الأحدث</option>
            <option value="oldest">الأقدم</option>
            <option value="Mviewed">الأكثر مشاهدة</option>
          </select>
          <label class="sr-only" for="search">بحث</label>
          <input id="search" class="search"  type="text"  placeholder="ابحث في صور الفئة" />
        </div>
      </div>

      <section class="grid"  id="gridimg" aria-label="شبكة الصور">
        <!-- بطاقة صورة -->
      </section>

    
    </main>
  </div>
 
  <script src="./js/descas.js"></script>
  
</body>
</html>
