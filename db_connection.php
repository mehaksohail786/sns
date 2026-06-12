<?php

// db_connection.php
$conn = mysqli_connect('localhost', 'root', '', 'salon_management');

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}



?>
