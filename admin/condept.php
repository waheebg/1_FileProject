
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة التحكم - إدارة المنشورات</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      background-color: #f4f4f4;
      color: #333;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
    }

    header {
      background-color: rgba(148, 0, 211, 0.8);
      padding: 20px;
      text-align: center;
      color: #fff;
      box-shadow: 0 0 10px rgba(148, 0, 211, 0.3);
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
    }

    .container {
      padding: 20px;
    }

    .add-btn {
      margin-bottom: 15px;
      padding: 10px 20px;
      background-color: #2196F3;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    .add-btn:hover {
      background-color: #1976D2;
    }

    .table-wrapper {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      min-width: 600px;
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
    }

    th {
      background-color: rgba(148, 0, 211, 0.8);
      color: #fff;
      text-transform: uppercase;
    }

    td {
      border-bottom: 1px solid #ccc;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .btn {
      padding: 5px 12px;
      border: none;
      border-radius: 5px;
      background: #2196F3;
      color: white;
      cursor: pointer;
      transition: 0.3s;
      font-weight: bold;
    }

    .btn:hover {
      background-color: #1976D2;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      inset: 0;
      background-color: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .modal-content {
      background-color: #fff;
      padding: 20px;
      width: 100%;
      max-width: 400px;
      border-radius: 10px;
      box-shadow: 0 0 10px #000;
      text-align: right;
    }

    .modal-content h2 {
      margin-top: 0;
      font-size: 1.5rem;
    }

    .modal-content input {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }

    .modal-content .close-btn {
      background-color: red;
      color: white;
      margin-top: 10px;
    }

    @media (max-width: 768px) {
      header h1 {
        font-size: 1.5rem;
      }

      .modal-content {
        padding: 15px;
      }

      .modal-content h2 {
        font-size: 1.2rem;
      }

      .modal-content input {
        font-size: 0.95rem;
      }

      .btn,
      .add-btn {
        font-size: 0.9rem;
        padding: 8px 14px;
      }
    }

    @media (max-width: 480px) {
      .modal-content h2 {
        font-size: 1rem;
      }

      .modal-content input {
        font-size: 0.85rem;
      }

      .btn,
      .add-btn {
        font-size: 0.85rem;
        padding: 7px 10px;
      }
    }
  </style>
</head>
<script>    // لكي لايعيد ارسال النموذج مره اخرا 
  if(window.history.replaceState){
    window.history.replaceState(null,null,window.location.href);
  }
 </script>
<body>
  <header>
    <h1>لوحة التحكم - إدارة الاقسام </h1>
  </header>

  <div class="container">
    <button class="add-btn" onclick="openModal()">إضافة مشروع</button>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>رقم</th>
            <th>اسم الاقسم </th>
            <th>الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>أول منشور</td>
            <td>
              <button class="btn">تعديل</button>
              <button class="btn">حذف</button>
            </td>
          </tr>
          
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal" id="modal">
    <div class="modal-content">
      <h2>إضافة مشروع جديد</h2>
      <form id="myfrom">
      <input type="text" placeholder="اسم الاقسم" />
      <button class ="btn">save</button>
      <button class="btn close-btn" onclick="closeModal()">إغلاق</button>
      </form>
    </div>
  </div>

  <script>
    function openModal() {
      document.getElementById('modal').style.display = 'flex';
    }

    function closeModal() {
      document.getElementById('modal').style.display = 'none';
    }

    window.onclick = function(event) {
      const modal = document.getElementById('modal');
      if (event.target === modal) {
        closeModal();
      }
    }
    let butt;
    
      
    
  </script>
</body>
</html>
