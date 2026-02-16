<?php
include 'connectdb.php';

$pt_id = $_POST['pt_id'];
$pt_name = $_POST['pt_name'];

if($pt_id == "") {
    // ถ้าไม่มี ID ให้เพิ่มใหม่
    $sql = "INSERT INTO project_type (pt_name) VALUES ('$pt_name')";
} else {
    // ถ้ามี ID ให้แก้ไขของเดิม
    $sql = "UPDATE project_type SET pt_name = '$pt_name' WHERE pt_id = $pt_id";
}

if(mysqli_query($conn, $sql)) {
    header("location: type_list.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>