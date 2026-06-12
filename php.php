     <!-- Signup__Section --> 



     <?php
include "db_connection.php";

if(isset($_POST['signup_submit'])){
    
    $name = $_POST['user_name'];
    $number = $_POST['phone_number'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $password=$_POST['password'];

    $query = "INSERT INTO signup (user_name, phone_number, address, email, password) VALUES ('{$name}', '{$number}', '{$address}', '{$email}', '{$password}')";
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

if (isset($_POST['login_submit'])) {
    $name = $_POST['user_name']; 
    $password = $_POST['password']; 

    $query = "SELECT * FROM signup WHERE user_name='{$name}' AND password='{$password}'";
    $sql = mysqli_query($conn, $query); 
    $total_rows = mysqli_num_rows($sql);  
    if ($total_rows > 0) { 
       
        while ($data = mysqli_fetch_assoc($sql)) {
            
            $_SESSION['user_name'] = $data['user_name'];
            $_SESSION['email'] = $data['email'];
        }
        
        echo "<script>window.location.href='main.php';</script>";
        exit; 
    } else {
        echo "<script>alert('Username or Password is incorrect');</script>";
        echo "<script>window.location.href='index.php';</script>";
    }
}

?>

 <!-- Contact__Section -->


 
 <?php
include "db_connection.php";

if(isset($_POST['contact_submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];
   

    $query = "INSERT INTO contact (name, email, phone, message) VALUES ('{$name}', '{$email}', '{$phone}', '{$message}')";
    $sql = mysqli_query($conn, $query);
    if ($sql) {
        echo "<script>alert('You are Successfully Submit');</script>";
        header('Location: contact.php');
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
}


?>


  <!-- Book__Section -->


 <!-- Signup__Section --> 



 <?php
include "db_connection.php";
session_start();
if(isset($_POST['book_submit'])){
    $name=$_SESSION['user_name'];
    $haircuts = isset($_POST['haircuts']) ? $_POST['haircuts'] : '';
    $shave = isset($_POST['shave']) ? $_POST['shave'] : '';
    $facial = isset($_POST['facial']) ? $_POST['facial'] : '';
    $pakage = isset($_POST['package']) ? $_POST['package'] : '';
    $staff = isset($_POST['staff']) ? $_POST['staff'] : '';
    $date = isset($_POST['date']) ? $_POST['date'] : '';
    $time = isset($_POST['time']) ? $_POST['time'] : '';
    $aptnumber = mt_rand(100000000, 999999999);
  

    $query = "INSERT INTO appointment (name, haircuts, shave, facial, package, staff, date, time, aptnumber) 
    VALUES ('{$name}', '{$haircuts}', '{$shave}', '{$facial}', '{$pakage}', '{$staff}', '{$date}', '{$time}', '{$aptnumber}')";
    
    $sql = mysqli_query($conn, $query);
    
    if ($sql) {
        header('Location: thankyou.php');
        $_SESSION['aptnumber']= $aptnumber;

        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
}
?>
