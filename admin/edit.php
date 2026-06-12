<!-- Look at console -->
<html>
<head>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <link href="style.css" rel="stylesheet" type="text/css">
  <script> </script>
</head>

<style>
    url(https://fonts.googleapis.com/css?family=Roboto:300);
/* Look at console */
.login-page {
  width: 360px;
  padding: 8% 0 0;
  margin: auto;
}
.form {
  animation-name: launch;
  animation-duration: 4s;
  position: relative;
  z-index: 1;
  background: #FFFFFF;
  max-width: 360px;
  margin: 0 auto 100px;
  padding: 45px;
  text-align: center;
  box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.2), 0 5px 5px 0 rgba(0, 0, 0, 0.24);
}
.form input {
  font-family: "Roboto", sans-serif;
  outline: 0;
  background: #f2f2f2;
  width: 100%;
  border: 0;
  margin: 0 0 15px;
  padding: 15px;
  box-sizing: border-box;
  font-size: 14px;
}
.form button {
  font-family: "Roboto", sans-serif;
  text-transform: uppercase;
  outline: 0;
  background:#385ECE;
  width: 100%;
  border: 0;
  padding: 15px;
  color: #FFFFFF;
  font-size: 14px;
  -webkit-transition: all 0.3 ease;
  transition: all 0.3 ease;
  cursor: pointer;
}
.form button:hover,.form button:active,.form button:focus {
  background: #7463D2;
}
.form .message {
  margin: 15px 0 0;
  color: #b3b3b3;
  font-size: 16px;
}
.form .message a {
  color: #FF7F50;
  text-decoration: none;
}
.form .login-form {
  display: none;
}
.container {
  position: relative;
  z-index: 1;
  max-width: 300px;
  margin: 0 auto;
}
.container:before, .container:after {
  content: "";
  display: block;
  clear: both;
}
.container .info {
  margin: 50px auto;
  text-align: center;
}
.container .info h1 {
  margin: 0 0 15px;
  padding: 0;
  font-size: 36px;
  font-weight: 300;
  color: #1a1a1a;
}
.container .info span {
  color: #4d4d4d;
  font-size: 12px;
}
.container .info span a {
  color: #000000;
  text-decoration: none;
}
.container .info span .fa {
  color: #FF7F50;
}


@media only screen and (max-width: 400px) {
  .login-page {
    width: 100%;
    height: 100%;
  }
}

#create-username.error {
  color: red;
}

#create-password.error {
  color: red;
}

#create-email.error {
  color: red;
}
#zayan.error {
  color: red;
}
#zohaib.error {
  color: red;
}
h1 {
            text-align: center;
            color: #3E63D2;
            font-weight: bold;
            margin-top: 20px;
            font-size: 24px;
        }

</style>


<?php
include "db_connection.php";
 $editid = $_GET['id'];
 $query = "SELECT * FROM appointment WHERE id = '{$editid}'";


$sql = mysqli_query($conn, $query);
if(mysqli_num_rows($sql)>0){
    while($data = mysqli_fetch_assoc($sql)){
        ?>
<body>
<h1>Update Form</h1>
<div class="login-page">
  <div class="form">
    <form class="register-form" action="update.php" method="POST">
    <input id="create-username" name="id" hidden value="<?php echo $data['id']  ?>" type="text" placeholder="name"/>

    <input id="create-username" name="name" value="<?php echo $data['name']  ?>" type="text" placeholder="name"/>
      <input id="username" name="haircuts" type="text"  value="<?php echo $data['haircuts']  ?>" placeholder="haircut"/>
      <input id="create-password" name="shave" type="text"  value="<?php echo $data['shave']  ?>" placeholder="shave"/>
      <input id="password" name="facial" type="text"  value="<?php echo $data['facial']  ?>" placeholder="facial"/>
      <input id="email address" name="package" type="text"  value="<?php echo $data['package']  ?>" placeholder="packag"/>
      <input id="create-button" name="staff" type="text"  value="<?php echo $data['staff']  ?>" placeholder="staff"/>
      <input id="zayan" name="date" type="date"  value="<?php echo $data['date']  ?>" placeholder="date"/>
      <input id="zohaib" name="time" type="time"  value="<?php echo $data['time']  ?>" placeholder="time"/>
      <button name="create-button" type="submit" id="create-button" value="update">Update</button>
   
    </form>
    
     
    
  </div>
</div>

<?php
    }
}
?>


</body>
</html>













































