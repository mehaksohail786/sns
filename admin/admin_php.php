     <!-- Signup__Section --> 



     <?php
include "db_connection.php";

if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password=md5($_POST['password']);

    $query = "INSERT INTO admin(name, email,phone, password) VALUES ('{$name}','{$email}','{$phone}', '{$password}')";
    $sql = mysqli_query($conn, $query);
    if ($sql) {
        header('Location: index.php');
        echo "<script>alert('You are Successfully Registered');</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
}


?>


      <!-- Login__Section -->


      <?php

session_start();
include "db_connection.php";

if (isset($_POST['login'])) {
    $name = $_POST['name']; 
    $password=md5($_POST['password']);

    $query = "SELECT * FROM admin WHERE name='{$name}' AND password='{$password}'";
    $sql = mysqli_query($conn, $query); 
    $total_rows = mysqli_num_rows($sql);  
    if ($total_rows > 0) { 
       
        while ($data = mysqli_fetch_assoc($sql)) {
            
            $_SESSION['name'] = $data['name'];
            $_SESSION['email'] = $data['email'];
        }
        
        echo "<script>window.location.href='dashboard.php';</script>";
        exit; 
    } else {
        echo "<script>alert('Username or Password is incorrect');</script>";
        echo "<script>window.location.href='index.php';</script>";
    }
}

?>


