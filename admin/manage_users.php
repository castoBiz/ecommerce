<?php
session_start();
include "../db/connection.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// Change role
if(isset($_GET['make_admin'])){
    $id = $_GET['make_admin'];
    mysqli_query($conn, "UPDATE users SET role='admin' WHERE id='$id'");
}

// Delete user
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="admin-container">
    <h2>Manage Users</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "SELECT * FROM users");
        while($row = mysqli_fetch_assoc($res)){
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['role']}</td>
                <td>
                    <a href='manage_users.php?make_admin={$row['id']}'>Make Admin</a> |
                    <a href='manage_users.php?delete={$row['id']}' onclick='return confirm(\"Delete user?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>

    <br>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

</body>
</html>
