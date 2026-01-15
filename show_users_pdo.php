<?php
include "db_connect_pdo.php";

/* ===== AJAX ===== */
if (isset($_POST['action'])) {

    /* ADD */
    if ($_POST['action'] == 'add') {
        $sql = "INSERT INTO users(name,sex,phone,email,birthday)
                VALUES (?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['name'],
            $_POST['sex'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['birthday']
        ]);
        exit;
    }

    /* EDIT */
    if ($_POST['action'] == 'edit') {
        $sql = "UPDATE users SET
                name=?, sex=?, phone=?, email=?, birthday=?
                WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['name'],
            $_POST['sex'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['birthday'],
            $_POST['id']
        ]);
        exit;
    }

    /* DELETE */
    if ($_POST['action'] == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$_POST['id']]);
        exit;
    }
}

/* ===== READ ===== */
$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>CRUD PDO</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="container mt-4">

<h3>ระบบจัดการ Users (PDO + Ajax)</h3>
<button class="btn btn-success mb-2" onclick="addUser()">➕ เพิ่มข้อมูล</button>

<table class="table table-bordered">
<tr>
    <th>ID</th><th>ชื่อ</th><th>เพศ</th><th>โทร</th><th>Email</th><th>วันเกิด</th><th>จัดการ</th>
</tr>
<?php foreach ($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['sex'] ?></td>
<td><?= $u['phone'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['birthday'] ?></td>
<td>
<button class="btn btn-warning btn-sm"
onclick='editUser(<?= json_encode($u) ?>)'>✏️ แก้ไข</button>
<button class="btn btn-danger btn-sm"
onclick="deleteUser(<?= $u['id'] ?>)">🗑 ลบ</button>
</td>
</tr>
<?php endforeach; ?>
</table>

<!-- MODAL -->
<div class="modal fade" id="userModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">ข้อมูลผู้ใช้</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" id="id">
<input class="form-control mb-2" id="name" placeholder="ชื่อ">
<input class="form-control mb-2" id="sex" placeholder="เพศ">
<input class="form-control mb-2" id="phone" placeholder="โทร">
<input class="form-control mb-2" id="email" placeholder="Email">
<input type="date" class="form-control mb-2" id="birthday">
</div>

<div class="modal-footer">
<button class="btn btn-primary" onclick="saveUser()">บันทึก</button>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
let action = 'add';
let modal = new bootstrap.Modal(document.getElementById('userModal'));

function addUser(){
    action='add';
    $('#id').val('');
    $('input').val('');
    modal.show();
}

function editUser(u){
    action='edit';
    $('#id').val(u.id);
    $('#name').val(u.name);
    $('#sex').val(u.sex);
    $('#phone').val(u.phone);
    $('#email').val(u.email);
    $('#birthday').val(u.birthday);
    modal.show();
}

function saveUser(){
    $.post('',{
        action:action,
        id:$('#id').val(),
        name:$('#name').val(),
        sex:$('#sex').val(),
        phone:$('#phone').val(),
        email:$('#email').val(),
        birthday:$('#birthday').val()
    },()=>location.reload());
}

function deleteUser(id){
    if(confirm('ยืนยันการลบข้อมูล?')){
        $.post('',{action:'delete',id:id},()=>location.reload());
    }
}
</script>

</body>
</html>
