<?php
session_start();
include "../db/connection.php";
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); }

if(isset($_POST['add_product'])){
  $image = $_FILES['product_image']['name'];
$tmp = $_FILES['product_image']['tmp_name'];

if($image != ""){
    move_uploaded_file($tmp, "../uploads/".$image);
}else{
    $image = "default.png";
}

    mysqli_query($conn, "INSERT INTO products (name, price, product_image)
VALUES ('$name', '$price', '$image')
");
}
?>
<link rel="stylesheet" href="admin.css">
<body>

<div class="admin-wrapper">
  <div class="admin-card wide">


<h3>Manage Products</h3>
<?php
if(isset($_SESSION['msg'])){
    echo '<p style="color:green; font-weight:bold;">'.$_SESSION['msg'].'</p>';
    unset($_SESSION['msg']);
}
?>


<form method="POST" action="add_product.php" enctype="multipart/form-data">
    <label>Product Name</label>
    <input type="text" name="name" required>

    <label>Price</label>
    <input type="number" name="price" required>

    <label>Product Image</label>
    <input type="file" name="product_image" required>

    <button type="submit" name="add_product">Add Product</button>
</form>


<hr>

<?php
$res = mysqli_query($conn, "SELECT * FROM products");
while($row = mysqli_fetch_assoc($res)){
    echo $row['name']." - ".$row['price']." TZS 
    <a href='delete_product.php?id=".$row['id']."'>Delete</a><br>";
}
?>
<a href="dashboard.php">Back</a>

  </div>
</div>

</body>
