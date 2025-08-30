<?php
$students = [
  ['stdNo' => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', 'stdGPA' => 88.7],
  ['stdNo' => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com', 'stdGPA' => 78.5],
  ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com', 'stdGPA' => 98.7],
  ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com', 'stdGPA' => 91.2],
  ['stdNo' => '10007', 'stdName' => 'Mohammed Ahmed', 'stdEmail' => 'mohamed@gmail.com', 'stdGPA' => 85.4]
];
?>


<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title> قائمة الطلاب</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">


  <style> 
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap");

body {
  background: linear-gradient(135deg, #d0dbef, #d8d8e9, #e6d2df, #f5ccd4);
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
  font-family: "Poppins", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  color: #333;
}

.container-card {
  background: #fff;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  width: 95%;
  max-width: 1200px;
}

h2 {
  text-align: center;
  margin-bottom: 30px;
  color: #333;
  font-weight: 500;
}

.table {
  border: none !important;
  border-radius: 15px;
  overflow: hidden;
  border-collapse: separate;
  border-spacing: 0;
}

.table td,
.table th {
  border: none !important;
  padding: 12px 15px;
  text-align: center;
  font-size: 0.85rem;
}

.table th {
  background-color: #afd2f7;
  color: white;
}

.table tbody tr {
  transition: all 0.3s ease;
}

.table tbody tr:hover {
  background-color: #dae3ff;
  transform: translateY(-3px);
  box-shadow: 0 4px 10px #d0d9f0;
}

.btn,
.dropdown-toggle {
  border-radius: 20px;
  transition: all 0.3s;
}

/* Hover effect */
.btn:hover {
  filter: brightness(0.9);
}

.dropdown-toggle {
  background-color: #d6e9ff;
  color: #000;
  border: none;
}

.btn-success {
  background-color: #d6e9ff;
  color: #000;
  border: none;
  padding: 6px 25px !important;
}

.btn-warning {
  background-color: #d6e9ff;
  color: #000;
  border: none;
  margin: 5px;
  padding: 6px 25px !important;
}

.btn-danger {
  background-color: #d06965;
  color: #fff;
  border: none;
  margin: 5px;
  padding: 6px 25px !important;
}

/* Hover effect للأزرار */
.dropdown-toggle:hover,
.btn-success:hover,
.btn-warning:hover,
.btn-danger:hover {
  filter: brightness(0.9);
}

#searchInput,
.dropdown-toggle,
.btn-success {
  font-size: 0.85rem;
  height: 36px;
  padding: 5px 10px;
}

.btn-warning,
.btn-danger {
  padding: 6px 12px;
  border-radius: 20px;
}

.btn-warning {
  margin-right: 5px;
}

.btn-danger {
  margin-left: 5px;
}

.modal .btn-secondary {
  background-color: #f0f0f0;
  color: #333;
  border: none;
  border-radius: 25px;
  padding: 8px 20px;
  transition: all 0.3s;
  display: inline-block;
  margin: 0 5px;
  padding: 6px 25px !important;
}

.modal .btn-secondary:hover {
  background-color: #e0e0e0;
  filter: brightness(0.95);
}

.modal .btn-primary {
  background-color: #d6e9ff;
  color: #000;
  border: none;
  border-radius: 25px;
  padding: 8px 20px;
  transition: all 0.3s;
  display: inline-block;
  margin: 0 5px;
}

.modal .btn-primary:hover {
  filter: brightness(0.9);
}

.modal-footer {
  justify-content: center;
}

  </style>
</head>
<body>

<div class="container-card">

  <h2>قائمة الطلاب </h2>

  <!-- شريط البحث + Dropdown ترتيب + زر إضافة على نفس السطر -->
  <div class="mb-4 d-flex flex-wrap gap-2 justify-content-center align-items-center">

    <!-- حقل البحث -->
    <input type="text" id="searchInput" class="form-control" style="flex: 1 1 200px;" placeholder="🔍 ابحث باسم أو رقم الطالب..." onkeyup="searchTable()">

    <!-- Dropdown الترتيب -->
    <div class="dropdown">
      <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
        🔽 ترتيب الطلاب
      </button>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" onclick="sortTable(1,'asc')">الرقم تصاعدي</a></li>
        <li><a class="dropdown-item" onclick="sortTable(1,'desc')">الرقم تنازلي</a></li>
        <li><a class="dropdown-item" onclick="sortTable(2,'asc')">الاسم تصاعدي</a></li>
        <li><a class="dropdown-item" onclick="sortTable(2,'desc')">الاسم تنازلي</a></li>
        <li><a class="dropdown-item" onclick="sortTable(4,'asc')">المعدل تصاعدي</a></li>
        <li><a class="dropdown-item" onclick="sortTable(4,'desc')">المعدل تنازلي</a></li>
      </ul>
    </div>

    <!-- زر إضافة الطالب -->
    <button class="btn btn-success" type="button" data-bs-toggle="collapse" data-bs-target="#addStudentForm">
      ➕ إضافة طالب
    </button>

  </div>

  <!-- نموذج إضافة الطالب -->
  <div class="collapse mt-3" id="addStudentForm">
    <form onsubmit="addStudent(event)" class="row g-2 justify-content-center">
      <div class="col-md-3">
        <input type="text" id="stdNo" class="form-control" placeholder="رقم الطالب" required>
      </div>
      <div class="col-md-3">
        <input type="text" id="stdName" class="form-control" placeholder="اسم الطالب" required>
      </div>
      <div class="col-md-3">
        <input type="email" id="stdEmail" class="form-control" placeholder="البريد الإلكتروني" required>
      </div>
      <div class="col-md-2">
        <input type="number" step="0.1" id="stdGPA" class="form-control" placeholder="المعدل" required>
      </div>
      <div class="col-md-1 d-grid">
        <button type="submit" class="btn btn-success">حفظ</button>
      </div>
    </form>
  </div>

  <!-- جدول الطلاب -->
  <div class="table-responsive mt-4">
    <table class="table table-bordered table-striped" id="studentsTable">
      <thead>
        <tr>
          <th>#</th>
          <th>الرقم</th>
          <th>الاسم</th>
          <th>البريد الإلكتروني</th>
          <th>المعدل</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $i => $st): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= $st['stdNo'] ?></td>
            <td><?= $st['stdName'] ?></td>
            <td><?= $st['stdEmail'] ?></td>
            <td><?= $st['stdGPA'] ?></td>
            <td>
              <button class="btn btn-sm btn-warning" onclick="openEditModal(this)"> تعديل</button>
              <button class="btn btn-sm btn-danger" onclick="deleteRow(this)"> حذف</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div>

<!-- Modal تعديل -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">تعديل بيانات الطالب</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="editForm">
          <input type="hidden" id="editIndex">
          <div class="mb-3">
            <label>رقم الطالب</label>
            <input type="text" id="editNo" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>اسم الطالب</label>
            <input type="text" id="editName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>البريد الإلكتروني</label>
            <input type="email" id="editEmail" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>المعدل</label>
            <input type="number" step="0.1" id="editGPA" class="form-control" required>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
        <button class="btn btn-primary" onclick="saveEdit()"> حفظ التغييرات</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentRow;

// البحث
function searchTable(){
  let input=document.getElementById("searchInput").value.toLowerCase();
  document.querySelectorAll("#studentsTable tbody tr").forEach(row=>{
    row.style.display=row.innerText.toLowerCase().includes(input)?"":"none";
  });
}

// الترتيب
function sortTable(colIndex,order){
  let table=document.getElementById("studentsTable");
  let rows=Array.from(table.rows).slice(1);
  rows.sort((a,b)=>{
    let valA=a.cells[colIndex].innerText.toLowerCase();
    let valB=b.cells[colIndex].innerText.toLowerCase();
    if(!isNaN(valA)&&!isNaN(valB)){valA=Number(valA);valB=Number(valB);}
    return order==='asc'?(valA>valB?1:-1):(valA<valB?1:-1);
  });
  table.tBodies[0].append(...rows);
  table.querySelectorAll("tbody tr").forEach((r,i)=>r.cells[0].innerText=i+1);
}

// إضافة طالب
function addStudent(e){
  e.preventDefault();
  let no=document.getElementById("stdNo").value;
  let name=document.getElementById("stdName").value;
  let email=document.getElementById("stdEmail").value;
  let gpa=document.getElementById("stdGPA").value;
  let table=document.getElementById("studentsTable").tBodies[0];
  let row=table.insertRow();
  row.innerHTML=`<td>${table.rows.length}</td><td>${no}</td><td>${name}</td><td>${email}</td><td>${gpa}</td>
  <td><button class="btn btn-sm btn-warning" onclick="openEditModal(this)"> تعديل</button>
  <button class="btn btn-sm btn-danger" onclick="deleteRow(this)"> حذف</button></td>`;
  document.querySelector("form").reset();
  bootstrap.Collapse.getInstance(document.getElementById('addStudentForm')).hide();
}

// حذف مع تأكيد
function deleteRow(btn){
  if(confirm("هل أنت متأكد أنك تريد حذف هذا الطالب؟")){
    let row=btn.closest("tr");
    row.remove();
    document.querySelectorAll("#studentsTable tbody tr").forEach((r,i)=>r.cells[0].innerText=i+1);
  }
}

// فتح Modal تعديل
function openEditModal(btn){
  currentRow=btn.closest("tr");
  document.getElementById("editIndex").value=currentRow.rowIndex;
  document.getElementById("editNo").value=currentRow.cells[1].innerText;
  document.getElementById("editName").value=currentRow.cells[2].innerText;
  document.getElementById("editEmail").value=currentRow.cells[3].innerText;
  document.getElementById("editGPA").value=currentRow.cells[4].innerText;
  new bootstrap.Modal(document.getElementById("editModal")).show();
}

// حفظ التعديلات
function saveEdit(){
  currentRow.cells[1].innerText=document.getElementById("editNo").value;
  currentRow.cells[2].innerText=document.getElementById("editName").value;
  currentRow.cells[3].innerText=document.getElementById("editEmail").value;
  currentRow.cells[4].innerText=document.getElementById("editGPA").value;
  bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
}
</script>

</body>
</html>
