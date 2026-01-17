<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Options</title>
    <link rel="stylesheet" href="css/style.css">

 <style>   *{
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

body{
    margin: 0;
    background-color: #f4f6fb;
    color: #333;
}

/* ===== HEADER ===== */
header{
    background-color: #1f2a8a;
    color: white;
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h2{
    margin: 0;
    font-size: 22px;
}

nav a{
    color: #fff;
    text-decoration: none;
    margin-left: 20px;
    font-weight: 500;
}

nav a:hover{
    text-decoration: underline;
}

/* ===== CONTAINER ===== */
.container{
    max-width: 600px;
    margin: 80px auto;
    background-color: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
}

/* ===== TITLE ===== */
h3{
    margin-top: 0;
    margin-bottom: 30px;
    font-size: 22px;
    background-color: #f1f3ff;
    padding: 15px;
    border-radius: 8px;
}

/* ===== BUTTONS ===== */
button{
    width: 100%;
    max-width: 300px;
    background-color: #2b2ee8;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover{
    background-color: #1f23b8;
    transform: translateY(-2px);
}

/* ===== SECOND BUTTON STYLE ===== */
a:last-child button{
    background-color: #1fa97c;
}

a:last-child button:hover{
    background-color: #168a65;
}

/* ===== FOOTER ===== */
footer{
    background-color: #1f2a8a;
    color: white;
    text-align: center;
    padding: 12px;
    position: fixed;
    bottom: 0;
    width: 100%;
}
</style>
</head>
<body>

<header>
    <h2>CastoBiz Online Shop</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Back</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h3>Choose How You Want to Place Your Order</h3>

    <br>

    <a href="order_no_payment.php">
        <button>Order Without Payment</button>
    </a>

    <br><br>

    <a href="order_with_payment.php">
        <button>Order With Payment</button>
    </a>

</div>

<footer>
    <p>© 2025 CastoBiz</p>
</footer>

</body>
</html>
