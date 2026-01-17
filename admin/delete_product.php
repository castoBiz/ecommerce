<?php
include "../db/connection.php";
mysqli_query($conn, "DELETE FROM products WHERE id=".$_GET['id']);
header("Location: manage_products.php");
?>
