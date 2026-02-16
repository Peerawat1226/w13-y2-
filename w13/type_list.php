<?php include 'connectdb.php'; ?>
<!DOCTYPE html>
<html>
<head>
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
    <h2>รายการประเภทโครงงาน</h2>
    <a href="type_form.php">เพิ่มประเภทใหม่</a>
    <br><br>
    <table border="1" width="50%">
        <thead>
            <tr>
                <th>รหัส</th>
                <th>ชื่อประเภท</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM project_type ORDER BY pt_id ASC";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_array($result)) {
            ?>
            <tr>
                <td><?php echo $row['pt_id']; ?></td>
                <td><?php echo $row['pt_name']; ?></td>
                <td>
                    <a href="type_form.php?id=<?php echo $row['pt_id']; ?>">แก้ไข</a> | 
                    <a href="type_delete.php?id=<?php echo $row['pt_id']; ?>" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>