<?php
session_start();
include "db/connection.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            echo "<script>alert('Login successful'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Wrong password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
     <style>
      body{
          height: 100vh;
          display: flex;
          justify-content: center;
          background-color: rgb(108, 110, 107);
      }

      .container{
        max-width: 320px;
        width: 100%;dee;
        border-radius: 12px;
        margin: 100px  0 200px ;
        padding: 40px;
        box-shadow: 0 10px 30px #0101021a;
        animation: fadeIn 1.5s ease-out;
        background-color: #e9f7ea;

      }
      button{
        background: #2b29d3;
        color: #f1f3f3;
        border-radius: 12px;
        padding: 5px ;
        margin: 20px;
        font-size: 15px;
      }
      h3{
        width: 500px;
        background-color: rgba(130, 132, 133, 0.07);
        color: #333;  
        font-size: 23px;
        font-weight: 600;
        margin-bottom: 25px;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: left;
        margin-left: 40px;

    }</style>
</head>
<body>


<div class="container">
    <h3>User Login</h3>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
