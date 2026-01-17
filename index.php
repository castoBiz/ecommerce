<?php
session_start();
include "db/connection.php";
$products = mysqli_query($conn, "SELECT * FROM products");

$inactive = 60;

if(isset($_SESSION['timeout'])) {
    $session_life = time() - $_SESSION['timeout'];
    if($session_life > $inactive) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
$_SESSION['timeout'] = time();
?>
<!DOCTYPE html>
<html>
<head>
    <title>CastoBiz Online Shop</title>
    <link rel="stylesheet" href="css/style.css">
                 <style>
        header{
                 margin-bottom: 50px;
                background: #161414;
               font-size:  20px;

         }
         
         nav{
             margin: 0 400px 20px auto;
             margin-bottom: 0;
             margin-top: 80px;
             width: 1000px;
             height: 50px;
             background: #33314e;
             border-radius: 12px;
             position: relative;
             left: 20%;
             font-size: 25px;
             display: flex
             align-items: center;
                 justify-content: center;
              gap: 20px;
            
}

        nav a {
  line-height: 50px;
  font-size: 20px;
  display: inline-block;
  position: relative;
  z-index: 3;
  color: white;
  text-align: center;
  cursor: pointer;
  text-decoration: none;
  margin-right: 20px;
  

}


         </style> 


</head>
<body>

<?php if(isset($_SESSION['user']) || isset($_SESSION['admin'])): ?>
<div id="countdown" style="position:fixed; top:10px; right:10px; background:#222; color:#fff; padding:8px 12px; border-radius:5px; font-weight:bold;">
    Logout in: 60s
</div>
<?php endif; ?>

<header>
    <h2>CastoBiz Online Shop</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="#">Products</a>

        <?php if(!isset($_SESSION['user_id'])){ ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php } else { ?>

            <?php
            $count = 0;
            $uid = $_SESSION['user_id'];
            $res = mysqli_query($conn, "SELECT SUM(quantity) AS total FROM cart WHERE user_id='$uid'");
            $rowCount = mysqli_fetch_assoc($res);
            $count = $rowCount['total'] ?? 0;
            ?>

            <a href="#">Product Count <span><?php echo $count; ?></span></a>
            <a href="cart.php">View Your Product</a>
            <a href="logout.php">Logout</a>

        <?php } ?>
    </nav>

    <div class="owner-pic">
        <img src="images/owner.jpg" alt="Owner">
    </div>
</header>

<div class="container">
    <h3>Our Products</h3>

    <div class="products">

        <?php while($row = mysqli_fetch_assoc($products)) { ?>

            <div class="product-card">

                <img src="uploads/<?php echo !empty($row['product_image']) ? $row['product_image'] : 'default.png'; ?>" alt="Product">

                <h4><?php echo $row['name']; ?></h4>

                <p>Price: TZS <?php echo number_format($row['price']); ?></p>

                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <button type="submit">Add</button>
                </form>

            </div>

        <?php } ?>

    </div>
</div>

<footer>
    <p>© 2025 CastoBiz. All rights reserved.</p>
    <a href="privacy_policy.php">Privacy Policy</a> |
    <a href="terms.php">Terms & Conditions</a>
</footer>


<script>
var timer;
function resetTimer() {
    clearTimeout(timer);
    timer = setTimeout(logout, 60000);
}
function logout() {
    alert("You have been inactive for 1 minute. You will be logged out.");
    window.location.href = '<?php echo isset($_SESSION["admin"]) ? "admin_logout.php" : "logout.php"; ?>';
}
window.onload = resetTimer;
window.onmousemove = resetTimer;
window.onkeypress = resetTimer;
</script>

<script>
var countdown = 60;
var countdownElement = document.getElementById('countdown');

if(countdownElement){
    setInterval(function(){
        countdown--;
        countdownElement.innerText = "Logout in: " + countdown + "s";
        if(countdown <= 0){
            window.location.href = '<?php echo isset($_SESSION["admin"]) ? "admin_logout.php" : "logout.php"; ?>';
        }
    },1000);
}
</script>

</body>
</html>
