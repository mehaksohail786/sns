<?php
include "db_connection.php";
$deleteid=$_GET['id'];

$query="delete from appointment  where id='{$deleteid}';";

$sql=mysqli_query($conn,$query);
header('Location:aptinfo.php');
?>