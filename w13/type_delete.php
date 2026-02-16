<?php
include 'connectdb.php';
$id = $_GET['id'];
$sql = "DELETE FROM project_type WHERE pt_id = $id";
if(mysqli_query($conn, $sql)) {
    header("location: type_list.php");
}
?>