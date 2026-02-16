<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ระบบจัดการโครงงาน W13</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 50px; }
    </style>
</head>
<body>



<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">w13</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="status_list.php">สถานะ</a></li>
                <li class="nav-item"><a class="nav-link" href="type_list.php">ประเภท</a></li>
                <li class="nav-item"><a class="nav-link" href="program_list.php">สาขาวิชา</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
<?php
include 'connectdb.php';

$pt_id = $_POST['prg_id'];
$prg_name = $_POST['prg_name'];

if($prg_id == "") {
    // ถ้าไม่มี ID ให้เพิ่มใหม่
    $sql = "INSERT INTO program (prg_name) VALUES ('$prg_name')";
} else {
    // ถ้ามี ID ให้แก้ไขของเดิม
    $sql = "UPDATE program SET prg_name = '$prg_name' WHERE prg_id = $prg_id";
}

if(mysqli_query($conn, $sql)) {
    header("location: program_list.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>


</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>