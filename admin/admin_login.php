<?php
session_start();
include "../db/connection.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) == 1){
        $row = mysqli_fetch_assoc($res);

        if(password_verify($password, $row['password'])){
            $_SESSION['admin'] = true;
            echo "<script>alert('Admin login successful'); window.location='dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid admin login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
   <style>
        padding: 40px;
        background : #81a<style>
      body{
          height: 100vh;
          display: flex;
          justify-content: center;
          background-color: rgb(166, 175, 175);
      }

      .container{
        max-width: 320px;
        width: 100%;dee;
         text-align: center;
        border-radius: 12px;
        margin: 100px  0 200px ;
        padding: 40px;
        box-shadow: 0 10px 30px #0000001a;
        animation: fadeIn 1.5s ease-out;
      }
      button{
        background: #254660;
        border-radius: 50px;
        padding: 10px auto;
      }
      h3{
        width: 500px;
        color: #333;  
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 25px;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: left;
    }
    input-group{
        position: relative;
        margin-bottom: 20px;
    }
      
    </style>
</head>
<body>
<div class="container">
<h3>Admin Login</h3>
<div class="input-group">
<form method="POST">
    <input type="email" name="email" placeholder="Admin Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button name="login">Login</button>
</form>
</div>
</div>
</body>
</html>
