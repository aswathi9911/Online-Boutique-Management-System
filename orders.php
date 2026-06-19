<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the session
session_start();

// Include the database connection file
require 'connection.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page if the user is not logged in
    header("Location: login.php");
    exit();
}

// Fetch user information
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM login_tb WHERE user_id = ?";
$user_stmt = $conn->prepare($user_query);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_row = $user_result->fetch_assoc();

// Fetch orders for the logged-in user
$order_query = "SELECT bd.*, p.photo_path, b.status
          FROM booking_details bd
          JOIN products p ON bd.product_id = p.product_id
          JOIN bookings b ON bd.booking_id = b.booking_id
          WHERE bd.booking_id IN (SELECT booking_id FROM bookings WHERE user_id = ?)
          ORDER BY bd.booking_detail_id DESC";

$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("i", $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<style>

body {
            
            font-family: Arial, sans-serif;
            background-color:papayawhip;
            margin: 0;
            padding-left: 600px;
            box-sizing: border-box;
        }

        h1 {
            padding-left: 10pc;
            
            color: #333;
        }

        .user-info {
           
    width: 500px;
    margin-top: 1px;
    padding-top: 20px;
    padding-left: 29px;
    padding-bottom: 30px;
    padding-right: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .order-details {
            padding:20px;
            width: 500px;
            margin-bottom: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .order-details img {
            max-width: 100%;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .order-details a {
            display: <?php echo $row['status'] === 'Cancelled' ? 'none' : 'block'; ?>;
            margin-top: 10px;
            color: #fff;
            background-color: #e74c3c;
            padding: 8px 16px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
        }

        .order-details a:hover {
            background-color: #c0392b;
        }

        .no-orders {
            text-align: center;
            color: #555;
        }

        .order-cancelled {
            text-align: center;
            color: #e74c3c; /* Red color */
            font-weight: bold;


        }
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css" /> <!-- Include your stylesheet if you have one -->
    <title>Order Details</title>
    <h1>Order Details</h1>
    <div class="user-info">
        <p><strong>User ID:</strong> <?php echo $user_row['user_id']; ?></p>
        <p><strong>User Name:</strong> <?php echo $user_row['username']; ?></p>
        <!-- Add other user information as needed -->
    </div>

</head>

<body>
    


    <?php
// Check if there are orders
if ($order_result->num_rows > 0) {
    while ($row = $order_result->fetch_assoc()) {
        ?>
        <div class="order-details">
            <?php if ($row['status'] === 'Cancelled') : ?>
                <p class="order-cancelled">Order Cancelled</p>
            <?php endif; ?>
            <img src="<?php echo $row['photo_path']; ?>" alt="Product Image">
            <p><strong>Product Name:</strong> <?php echo $row['product_name']; ?></p>
            <p><strong>Product Price:</strong> $<?php echo $row['product_price']; ?></p>
            <p><strong>Quantity:</strong> <?php echo $row['quantity']; ?></p>
            <p><strong>Total Amount:</strong> $<?php echo $row['total_amount']; ?></p>
            <p><strong>Selected Size:</strong> <?php echo $row['selected_size']; ?></p>

            <p class="cancel-order-btn">
                <?php if ($row['status'] !== 'Cancelled') : ?>
                    <a href="cancel_order.php?booking_detail_id=<?php echo $row['booking_detail_id']; ?>&booking_id=<?php echo $row['booking_id']; ?>&user_id=<?php echo $user_id; ?>">Cancel Order</a>
                <?php endif; ?>
            </p>
        </div>
        <?php
    }
} else {
    echo "<p class='no-orders'>No orders found.</p>";
}
?>


</body>

</html>

<?php
// Close the prepared statements and database connection
$user_stmt->close();
$order_stmt->close();
$conn->close();
?>
