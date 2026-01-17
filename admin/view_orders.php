<?php
session_start();
include "../db/connection.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_GET['delete_id'])){
    mysqli_query($conn,"DELETE FROM orders WHERE id='".intval($_GET['delete_id'])."'");
}

if(isset($_GET['complete_id'])){
    mysqli_query($conn,"UPDATE orders SET order_status='Completed' WHERE id='".intval($_GET['complete_id'])."'");
}

$orders = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Orders</title>
<style>
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border:1px solid #ccc;text-align:center}
th{background:#007bff;color:#fff}
a.btn{padding:5px 10px;color:#fff;text-decoration:none;border-radius:4px}
.del{background:#dc3545}
.done{background:#28a745}
</style>
</head>
<body>

<h2>All Orders</h2>

<table>
<tr>
<th>ID</th>
<th>User ID</th>
<th>Products</th>
<th>Total</th>
<th>Payment</th>
<th>Phone</th>
<th>Card</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($orders)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['user_id'] ?></td>
<td><?= $row['products'] ?></td>
<td><?= number_format($row['total']) ?></td>
<td><?= $row['payment_method'] ?></td>
<td><?= $row['phone_number'] ?></td>
<td><?= $row['card_number'] ?></td>
<td><?= $row['order_status'] ?></td>
<td>
<a class="btn done" href="?complete_id=<?= $row['id'] ?>">Complete</a>
<a class="btn del" href="?delete_id=<?= $row['id'] ?>" onclick="return confirm('Delete order?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>
