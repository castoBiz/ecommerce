<?php
session_start();
include "../db/connection.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['add_product'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    /* ========== HANDLE FILE ========== */
    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0){
        $filename = time().'_'.basename($_FILES['product_image']['name']);
        $target_dir = "../uploads/";
        $target_file = $target_dir . $filename;

        if(move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)){
            $image_path = $filename; // Hii inahifadhi jina la file kwenye DB
        } else {
            $image_path = 'default.png';
        }
    } else {
        $image_path = 'default.png';
    }

    // INSERT INTO DATABASE
    $sql = "INSERT INTO products (name, price, product_image) VALUES ('$name', '$price', '$image_path')";

    if(mysqli_query($conn, $sql)){
        // SUCCESS MESSAGE
        $_SESSION['msg'] = "Product added successfully!";
        header("Location: manage_products.php");
        exit();
    } else {
        $_SESSION['msg'] = "Error: " . mysqli_error($conn);
        header("Location: manage_products.php");
        exit();
    }
}
?>
