<?php
include "db/connection.php";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";
    mysqli_query($conn, $sql);

    echo "<script>alert('Registration successful. Please login'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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

    }</style>
</head>
<body>

<div class="container">
    <h3>User Registration</h3>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>
</div>

</body>
</html>
