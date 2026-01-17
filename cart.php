<?php
session_start();
include "db/connection.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT products.name, products.price, cart.quantity 
        FROM cart 
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        *{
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
    max-width: 900px;
    margin: 60px auto;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

/* ===== TITLE ===== */
h3{
    margin-top: 0;
    margin-bottom: 25px;
    text-align: center;
    font-size: 22px;
    background-color: #f1f3ff;
    padding: 12px;
    border-radius: 6px;
}

/* ===== TABLE ===== */
table{
    width: 100%;
    border-collapse: collapse;
}

th{
    background-color: #2b2ee8;
    color: white;
    padding: 12px;
    text-align: left;
}

td{
    padding: 12px;
    background-color: #f9f9f9;
    border-bottom: 1px solid #ddd;
}

tr:hover td{
    background-color: #eef0ff;
}

/* ===== TOTAL ROW ===== */
tr:last-child td{
    background-color: #e3e6ff;
    font-weight: bold;
}

/* ===== BUTTON ===== */
button{
    background-color: #2b2ee8;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s ease;
}

button:hover{
    background-color: #1f23b8;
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
        <a href="cart.php">View Your Product</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h3>Your Selected Products</h3>

<?php
if(mysqli_num_rows($result) == 0){
    echo "<p>Your cart is empty.</p>";
} else {
    $total = 0;
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
          </tr>";

    while($row = mysqli_fetch_assoc($result)){
        $sub = $row['price'] * $row['quantity'];
        $total += $sub;

        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['price']}</td>
                <td>{$row['quantity']}</td>
                <td>{$sub}</td>
              </tr>";
    }

    echo "<tr>
            <td colspan='3'><strong>Grand Total</strong></td>
            <td><strong>{$total}</strong></td>
          </tr>";
    echo "</table><br>";

    echo "<a href='order_options.php'>
            <button>Place Order</button>
          </a>";
}
?>
</div>

<footer>
    <p>© 2025 CastoBiz</p>
</footer>

</body>
</html>
