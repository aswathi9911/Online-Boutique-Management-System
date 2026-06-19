<?php
    session_start();
    require 'connection.php';

    if(!isset($_SESSION['email'])){
        header('location: login.php');
    }

    if(isset($_GET['id'])) {
        $product_id = $_GET['id'];
        
        $remove_query = "DELETE FROM users_items WHERE user_id = '$user_id' AND item_id = '$product_id'";
        mysqli_query($con, $remove_query) or die(mysqli_error($con));

        // Redirect back to the cart page
        header('Location: cart.php');
        exit();
    } else {
        // Handle the case when 'id' is not set in the URL.
        echo "Product ID is not specified.";
    }
?>
