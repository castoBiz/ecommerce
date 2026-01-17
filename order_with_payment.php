<?php
session_start();
include "db/connection.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['place_order'])){

    if(empty($_POST['payment_type'])){
        die("Payment type not selected");
    }

    $payment_method = $_POST['payment_type'];
    $phone_number = NULL;
    $card_number  = NULL;

    if($payment_method == "Mobile Money"){
        if(empty($_POST['phone'])){
            die("Phone number required");
        }
        $phone_number = $_POST['phone'];
    }

    if($payment_method == "Bank Card"){
        if(empty($_POST['card'])){
            die("Card number required");
        }
        $card_number = $_POST['card'];
    }

    // Get cart items
    $res = mysqli_query($conn,"
        SELECT products.name, products.price, cart.quantity
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id='$user_id'
    ");

    if(mysqli_num_rows($res) == 0){
        die("Cart is empty");
    }

    $total = 0;
    $products = "";

    while($row = mysqli_fetch_assoc($res)){
        $total += $row['price'] * $row['quantity'];
        $products .= $row['name']." (".$row['quantity']."), ";
    }

    // Insert order
    $insert = mysqli_query($conn,"
        INSERT INTO orders
        (user_id, products, total, payment_method, phone_number, card_number, order_status)
        VALUES
        ('$user_id','$products','$total','$payment_method','$phone_number','$card_number','Pending')
    ");

    if(!$insert){
        die("ORDER FAILED: ".mysqli_error($conn));
    }

    // Clear cart
    mysqli_query($conn,"DELETE FROM cart WHERE user_id='$user_id'");

    echo "<script>alert('Order placed successfully');window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order With Payment</title>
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
<h3>Order With Payment</h3>

<form method="POST">

    <label>Payment Type</label><br>
    <select name="payment_type" id="payment_type" onchange="showFields()" required>
        <option value="">--Select--</option>
        <option value="Mobile Money">Mobile Money</option>
        <option value="Bank Card">Bank Card</option>
    </select><br><br>

    <div id="mobile_money" style="display:none;">
        <label>Network</label><br>
        <select name="network">
            <option>Airtel</option>
            <option>Tigo</option>
            <option>Vodacom</option>
            <option>Halotel</option>
        </select><br><br>

        <input type="text" name="phone" placeholder="Phone Number"><br><br>
    </div>

    <div id="bank_card" style="display:none;">
        <input type="text" name="card" placeholder="Card Number"><br><br>
    </div>

    <button type="submit" name="place_order">Place Order</button>

</form>
</div>

<script>
function showFields(){
    let type = document.getElementById("payment_type").value;

    document.getElementById("mobile_money").style.display =
        (type === "Mobile Money") ? "block" : "none";

    document.getElementById("bank_card").style.display =
        (type === "Bank Card") ? "block" : "none";
}
</script>

</body>
</html>
