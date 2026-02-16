<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>จัดการสถานะ W13</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 50px; }
    </style>
</head>
<body>
    
<?php 
include 'connectdb.php'; 
$ps_id = "";
$ps_name = "";

// เช็คว่าเป็นการกด "แก้ไข" หรือไม่
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM project_status WHERE ps_id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result);
    $ps_id = $row['ps_id'];
    $ps_name = $row['ps_name'];
}
?>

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
    <h2><?php echo $ps_id == "" ? "เพิ่ม" : "แก้ไข"; ?>สถานะโครงงาน</h2>
    <form action="status_save.php" method="post">
        <input type="hidden" name="ps_id" value="<?php echo $ps_id; ?>">
        ชื่อสถานะ: <input type="text" name="ps_name" value="<?php echo $ps_name; ?>" required>
        <button type="submit">บันทึก</button>
        <a href="status_list.php">ยกเลิก</a>
    </form>
    </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>