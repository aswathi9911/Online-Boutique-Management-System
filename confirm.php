<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require 'connection.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "boutique_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['booking_id']) && isset($_GET['user_id'])) {
    $booking_id = $_GET['booking_id'];
    $user_id = $_GET['user_id'];

    // Fetch booking details
    $fetch_booking_query = "SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?";
    $fetch_booking_stmt = $conn->prepare($fetch_booking_query);
    $fetch_booking_stmt->bind_param("ii", $booking_id, $user_id);

    if (!$fetch_booking_stmt->execute()) {
        die("Error fetching booking details: " . $fetch_booking_stmt->error);
    }

    $booking_result = $fetch_booking_stmt->get_result();
    $booking = $booking_result->fetch_assoc();

    // Fetch selected items and sizes
    $fetch_selected_items_query = "SELECT * FROM selected_items WHERE booking_id = ?";
    $fetch_selected_items_stmt = $conn->prepare($fetch_selected_items_query);
    $fetch_selected_items_stmt->bind_param("i", $booking_id);

    if (!$fetch_selected_items_stmt->execute()) {
        die("Error fetching selected items: " . $fetch_selected_items_stmt->error);
    }

    $selected_items_result = $fetch_selected_items_stmt->get_result();
    $selected_items = $selected_items_result->fetch_assoc();

    // Fetch billing information
    $fetch_billing_query = "SELECT * FROM booking_details WHERE booking_id = ? LIMIT 1";
    $fetch_billing_stmt = $conn->prepare($fetch_billing_query);
    $fetch_billing_stmt->bind_param("i", $booking_id);

    if (!$fetch_billing_stmt->execute()) {
        die("Error fetching billing details: " . $fetch_billing_stmt->error);
    }

    $billing_result = $fetch_billing_stmt->get_result();
    $billing = $billing_result->fetch_assoc();

    // Fetch payment information
    $fetch_payment_query = "SELECT * FROM payments WHERE booking_id = ? LIMIT 1";
    $fetch_payment_stmt = $conn->prepare($fetch_payment_query);
    $fetch_payment_stmt->bind_param("i", $booking_id);

    if (!$fetch_payment_stmt->execute()) {
        die("Error fetching payment details: " . $fetch_payment_stmt->error);
    }

    $payment_result = $fetch_payment_stmt->get_result();
    $payment = $payment_result->fetch_assoc();
} else {
    header("Location: error.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - Liza Boutique</title>
    <link rel="stylesheet" href="style4.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>
<style>
    body {
    font-family: 'Arial', sans-serif;
    background-color: papayawhip;
    color: #333;
    line-height: 1.6;
}
</style>

<body>
    <div class="container">
        <h1>Booking Confirmation</h1>

        <h2>Booking Details</h2>
        <p><strong>Booking ID:</strong> <?php echo htmlspecialchars($booking['booking_id']); ?></p>
        <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($booking['customer_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>

        <h2>Selected Items and Sizes</h2>
        <ul>
            <?php
            $items = explode(', ', htmlspecialchars($selected_items['selected_items']));
            $sizes = explode(', ', htmlspecialchars($selected_items['selected_sizes']));

            foreach ($items as $key => $item) {
                echo "<li><strong>$item:</strong> {$sizes[$key]}</li>";
            }
            ?>
        </ul>
        <h2>Payment Information</h2>
        <p><strong>Total Amount:</strong> <?php echo htmlspecialchars($payment['payment_amount']); ?></p>
        <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($payment['payment_status']); ?></p>

        <div class="back-to-home">
            <p>Return to <a href="afterlogin.php?user_id=<?php echo $_SESSION['user_id']; ?>">Liza Boutique</a></p>
        </div>

    </div>
    <script>
        $(document).ready(function() {
            // Disable back button functionality
            window.history.pushState(null, null, window.location.href);
            window.onpopstate = function(event) {
                window.history.go(1);
            };
        });
    </script>
</body>

</html>
