<?php
include 'connectdb.php';
$id = $_GET['id'];
$sql = "DELETE FROM project_status WHERE ps_id = $id";
if(mysqli_query($conn, $sql)) {
    header("location: status_list.php");
}
?>