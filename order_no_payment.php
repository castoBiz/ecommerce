<?php
session_start();
include "db/connection.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['place_order'])){

    $phone = $_POST['phone'];

    $res = mysqli_query($conn,"
        SELECT products.name, products.price, cart.quantity
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id='$user_id'
    ");

    $total = 0;
    $products = "";

    while($row = mysqli_fetch_assoc($res)){
        $total += $row['price'] * $row['quantity'];
        $products .= $row['name']." (".$row['quantity']."), ";
    }

    mysqli_query($conn,"
        INSERT INTO orders
        (user_id, products, total, payment_method, phone_number, order_status)
        VALUES
        ('$user_id','$products','$total','No Payment','$phone','Pending')
    ");

    mysqli_query($conn,"DELETE FROM cart WHERE user_id='$user_id'");

    echo "<script>alert('Order placed successfully (No Payment)');window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Without Payment</title>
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
        width: 500px;dee;
        border-radius: 12px;
        margin: 150px  0 200px ;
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
        width: 400px;
        background-color: rgba(130, 132, 133, 0.07);
        color: #333;  
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 25px;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-align: left;
        margin-right: 2px;

    }</style>
</head>
<body>

<div class="container">
<h3>Order Without Payment</h3>

<form method="POST">
    <label>Phone Number</label><br><br>
    <input type="text" name="phone" required><br><br>

    <button type="submit" name="place_order">Place Order</button>
</form>
</div>

</body>
</html>
