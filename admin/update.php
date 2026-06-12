<?php

// Assign POST variables to separate variables
 $id = $_POST['id'];
$name = $_POST['name'];
$haircuts = $_POST['haircuts'];
$shave = $_POST['shave'];
$facial = $_POST['facial'];
$package = $_POST['package'];
$staff = $_POST['staff'];
$date = $_POST['date'];
$time = $_POST['time'];

include 'db_connection.php';

// Fix the SQL query
$query = "UPDATE appointment SET name='{$name}', haircuts='{$haircuts}', shave='{$shave}', facial='{$facial}', package='{$package}', staff='{$staff}', date='{$date}', time='{$time}' WHERE id='{$id}'";

$sql = mysqli_query($conn, $query);
if($sql) {
    // Redirect if query executed successfully
    header ('location: aptinfo.php');
} else {
    // Handle the case where the query fails
    echo "Error: " . mysqli_error($conn);
}

?>
