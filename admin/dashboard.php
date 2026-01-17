<?php
session_start();
include "../db/connection.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'"));
$orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));


// inactivity limit in seconds
$inactive = 60;

if(isset($_SESSION['timeout'])) {
    $session_life = time() - $_SESSION['timeout'];
    if($session_life > $inactive) {
        session_destroy();
        if(isset($_SESSION['admin'])) {
            header("Location: admin_login.php");
        } else {
            header("Location: login.php");
        }
        exit();
    }
}

// update session timeout
$_SESSION['timeout'] = time();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">

</head>
<body>

    <div id="countdown" style="position:fixed; top:10px; right:10px; background:#222; color:#fff; padding:8px 12px; border-radius:5px; font-weight:bold;">
    Logout in: 60s
</div>


<div class="admin-wrapper">
    <div class="admin-card">

        <h2>Admin Dashboard</h2>

        <p>Total Users: <?php echo $users; ?></p>
        <p>Total Orders: <?php echo $orders; ?></p>
        <p>Total Products: <?php echo $products; ?></p>

        <div class="admin-links">
            <a href="manage_products.php">Manage Products</a>
            <a href="view_orders.php">View Orders</a>
            <a href="manage_users.php">Manage Users</a>
        </div>

        <a href="admin_logout.php" class="logout-btn">Logout</a>

    </div>
</div>

<script>
// set countdown in seconds (match PHP inactivity)
var countdown = 60;

// update countdown every second
var countdownElement = document.getElementById('countdown');
var interval = setInterval(function() {
    countdown--;
    countdownElement.innerText = 'Logout in: ' + countdown + 's';

    if(countdown <= 0) {
        clearInterval(interval);
        alert('You have been inactive for 1 minute. You will be logged out.');
        window.location.href = '<?php echo isset($_SESSION["admin"]) ? "admin_logout.php" : "logout.php"; ?>';
    }
}, 1000);

// reset countdown on user activity
function resetCountdown() {
    countdown = 60;
}

window.onload = resetCountdown;
window.onmousemove = resetCountdown;
window.onkeypress = resetCountdown;
</script>


</body>
</html>
