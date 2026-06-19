<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the session
session_start();

// Include the database connection file
require 'connection.php';

// Include PHPMailerAutoload.php
// (Make sure to include the PHPMailer library appropriately)

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "boutique_db";

// Create a new database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if (isset($_POST['submit_booking'])) {
    // Retrieve customer details
    $customer_name = isset($_POST['customer_name']) ? $_POST['customer_name'] : '';
    $phone_number = isset($_POST['phone_number']) ? $_POST['phone_number'] : '';
    $email = isset($_POST['customer_email']) ? $_POST['customer_email'] : '';

    // Retrieve billing details
    $billing_full_name = isset($_POST['billing_full_name']) ? $_POST['billing_full_name'] : '';
    $billing_address = isset($_POST['billing_address']) ? $_POST['billing_address'] : '';
    $billing_city = isset($_POST['billing_city']) ? $_POST['billing_city'] : '';
    $billing_state = isset($_POST['billing_state']) ? $_POST['billing_state'] : '';
    $billing_zip = isset($_POST['billing_zip']) ? $_POST['billing_zip'] : '';
    $billing_country = isset($_POST['billing_country']) ? $_POST['billing_country'] : '';

    // Check if required fields are not empty
    if (empty($customer_name) || empty($phone_number) || empty($email) || empty($billing_full_name) || empty($billing_address) || empty($billing_city) || empty($billing_state) || empty($billing_zip) || empty($billing_country)) {
        echo "Error: Required fields are missing.";
    } else {
        // Fetch cart name from the session
        $cart_table = isset($_POST['cart_table']) ? $_POST['cart_table'] : '';
        $totalAmount = 0;

        // Fetch details from the cart table
        $fetch_cart_query = "SELECT * FROM `$cart_table`";
        $result = $conn->query($fetch_cart_query);

        if ($result === false) {
            echo "Error fetching cart data: " . $conn->error;
        } else {
            // Insert data into the bookings table using a prepared statement
            $insert_booking_query = $conn->prepare("INSERT INTO bookings (cart_name, customer_name, phone_number, email, user_id) VALUES (?, ?, ?, ?, ?)");
            $insert_booking_query->bind_param("ssssi", $cart_table, $customer_name, $phone_number, $email, $_SESSION['user_id']);

            // Execute the booking query
            if ($insert_booking_query->execute()) {
                $booking_id = $conn->insert_id;

                // Initialize arrays to store selected items and sizes
                $selectedItems = array();
                $selectedSizes = array();

                // Insert details from the cart into the booking details table
                while ($item = $result->fetch_assoc()) {
                    $selected_size = isset($_POST['size'][$item['product_id']]) ? $_POST['size'][$item['product_id']] : null;

                    // Store selected item and size in arrays
                    $selectedItems[] = $item['product_name'];
                    $selectedSizes[] = $selected_size;

                    // Insert details into the booking details table
                    $insert_booking_details_query = $conn->prepare("INSERT INTO booking_details (booking_id, product_id, product_name, product_price, photo_path, quantity, total_amount, selected_size, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $insert_booking_details_query->bind_param("iisdsidsi", $booking_id, $item['product_id'], $item['product_name'], $item['product_price'], $item['photo_path'], $item['quantity'], $item['total_amount'], $selected_size, $_SESSION['user_id']);

                    // Execute the booking details query
                    if (!$insert_booking_details_query->execute()) {
                        echo "Error storing booking details: " . $insert_booking_details_query->error;
                    } else {
                        // Update product quantity in the products table
                        $update_product_quantity_query = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE product_id = ?");
                        $update_product_quantity_query->bind_param("ii", $item['quantity'], $item['product_id']);

                        if (!$update_product_quantity_query->execute()) {
                            echo "Error updating product quantity: " . $update_product_quantity_query->error;
                        }

                        // Close the prepared statement for updating product quantity
                        $update_product_quantity_query->close();
                    }

                    // Close the prepared statement for booking details
                    $insert_booking_details_query->close();
                }

                // Store selected items and sizes in the database
                $selectedItemsString = implode(', ', $selectedItems);
                $selectedSizesString = implode(', ', $selectedSizes);

                $insert_selected_items_query = $conn->prepare("INSERT INTO selected_items (booking_id, selected_items, selected_sizes, user_id) VALUES (?, ?, ?, ?)");
                $insert_selected_items_query->bind_param("issi", $booking_id, $selectedItemsString, $selectedSizesString, $_SESSION['user_id']);

                if (!$insert_selected_items_query->execute()) {
                    echo "Error storing selected items: " . $insert_selected_items_query->error;
                }

                // Calculate total amount (moved this block to calculate totalAmount)
                $result->data_seek(0); // Reset the pointer to fetch cart data again
                while ($item = $result->fetch_assoc()) {
                    $totalAmount += $item['product_price'] * $item['quantity'];
                }

               // Insert billing details into the billing table
                // Insert billing details into the billing table
                $insert_billing_query = $conn->prepare("INSERT INTO billing (booking_id, billing_full_name, billing_address, billing_city, billing_state, billing_zip, billing_country) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $insert_billing_query->bind_param("issssss", $booking_id, $billing_full_name, $billing_address, $billing_city, $billing_state, $billing_zip, $billing_country);



                // Execute the billing query
                if (!$insert_billing_query->execute()) {
                    echo "Error storing billing details: " . $insert_billing_query->error;
                }

                // Close the prepared statement for billing details
                $insert_billing_query->close();

                // Insert payment details
                $payment_status = 'success'; // Adjust this based on your payment flow
                $insert_payment_query = $conn->prepare("INSERT INTO payments (booking_id, payment_amount, payment_status, payment_date, user_id) VALUES (?, ?, ?, NOW(), ?)");
                $insert_payment_query->bind_param("idsi", $booking_id, $totalAmount, $payment_status, $_SESSION['user_id']);
                
                if (!$insert_payment_query->execute()) {
                    echo "Error storing payment details: " . $insert_payment_query->error;
                } else {
                    // Set up the sender and recipient email addresses
                    $to = $email;
                    $subject = "Booking Confirmation - Liza Boutique";

                    // Create the email body
                    $message = "<html><body>";
                    $message .= "<h2>Booking Confirmation - Liza Boutique</h2>";
                    $message .= "<p>Dear $customer_name,</p>";
                    $message .= "<p>Thank you for your booking with Liza Boutique. Below are the details of your booking:</p>";
                    $message .= "<p><strong>Booking ID:</strong> $booking_id</p>";
                    $message .= "<p><strong>Customer Name:</strong> $customer_name</p>";
                    $message .= "<p><strong>Email:</strong> $email</p>";
                    $message .= "<h2>Selected Items and Sizes</h2>";
                    $message .= "<ul>";

                    // Display selected items and sizes in the email
                    foreach ($selectedItems as $key => $item) {
                        $message .= "<li><strong>$item:</strong> {$selectedSizes[$key]}</li>";
                    }
                    $message .= "</ul>";
                    $message .= "<h2>Billing Information</h2>";
                    $message .= "<p><strong>Billing Full Name:</strong> $billing_full_name</p>";
                    $message .= "<p><strong>Billing Address:</strong> $billing_address</p>";
                    $message .= "<p><strong>Billing City:</strong> $billing_city</p>";
                    $message .= "<p><strong>Billing State/Region:</strong> $billing_state</p>";
                    $message .= "<p><strong>Billing ZIP/Postal Code:</strong> $billing_zip</p>";
                    $message .= "<p><strong>Billing Country:</strong> $billing_country</p>";
                    $message .= "<h2>Payment Information</h2>";
                    $message .= "<p><strong>Total Amount:</strong> $totalAmount</p>";
                    $message .= "<p>Thank you for choosing Liza Boutique!</p>";
                    $message .= "</body></html>";

                    $smtpHost = 'smtp.gmail.com';
                    $smtpPort = 587;
                    $smtpUsername = 'lizaboutiqueindia@gmail.com';
                    $smtpPassword = 'brum adud oblh ulwv';

                    // PHPMailer Configuration
                    require 'PHPMailer.php';
                    require 'SMTP.php';

                    $mail = new PHPMailer\PHPMailer\PHPMailer();
                    $mail->isSMTP();
                    $mail->Host = $smtpHost;
                    $mail->SMTPAuth = true;
                    $mail->Username = $smtpUsername;
                    $mail->Password = $smtpPassword;
                    $mail->SMTPSecure = 'tls';
                    $mail->Port = $smtpPort;

                    $mail->setFrom('lizaboutiqueindia@gmail.com', 'LIZA BOUTIQUE');
                    $mail->addAddress($to);

                    $mail->isHTML(true);
                    $mail->Subject = $subject;
                    $mail->Body = $message;

                    // Send mail using PHPMailer
                    if ($mail->send()) {
                        echo "Booking confirmation email sent!";
                    } else {
                        echo "Error sending email: " . $mail->ErrorInfo;
                    }

                   
                    header("Location: confirm.php?booking_id=$booking_id&user_id=" . $_SESSION['user_id']);
                    $insert_payment_query->close();
                    $insert_selected_items_query->close();
                    $insert_booking_query->close();
                }
            } else {
                echo "Error storing booking details: " . $insert_booking_query->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style3.css" />
    <title>Booking Form - Liza Boutique</title>
<style>
    body {
    font-family: 'Arial', sans-serif;
    background-color:papayawhip;
    color: #333;
}

</style>
</head>


<body>
    <form method="post" action="booking.php">
        <!-- Customer details -->
        <h2>Customer Information</h2>
        <label for="customer_name">Full Name:</label>
        <input type="text" id="customer_name" name="customer_name" required>

        <label for="customer_email">Email:</label>
        <input type="email" id="customer_email" name="customer_email" required>

        <label for="phone_number">Phone Number:</label>
        <input type="tel" id="phone_number" name="phone_number" required>

        <!-- Billing details -->
        <h2>Billing Information</h2>
        <label for="billing_full_name">Billing Full Name:</label>
        <input type="text" id="billing_full_name" name="billing_full_name" required>

        <label for="billing_address">Billing Address:</label>
        <input type="text" id="billing_address" name="billing_address" required>

        <label for="billing_city">Billing City:</label>
        <input type="text" id="billing_city" name="billing_city" required>

        <label for="billing_state">Billing State/Region:</label>
        <input type="text" id="billing_state" name="billing_state" required>

        <label for="billing_zip">Billing ZIP/Postal Code:</label>
        <input type="text" id="billing_zip" name="billing_zip" required>

        <label for="billing_country">Billing Country:</label>
        <input type="text" id="billing_country" name="billing_country" required>

        <!-- Iterate through each product in the cart -->
        <?php
        $totalAmount = 0;
        $cart_table = isset($_POST['cart_table']) ? $_POST['cart_table'] : '';
        $fetch_cart_query = "SELECT * FROM `$cart_table`";
        $result = $conn->query($fetch_cart_query);

        if ($result === false) {
            echo "Error fetching cart data: " . $conn->error;
        } else {
            while ($item = $result->fetch_assoc()) {
                // Fetch available sizes for the product from the products table
                $product_id = $item['product_id'];
                $fetch_sizes_query = "SELECT SizeOptions FROM products WHERE product_id = $product_id";
                $sizes_result = $conn->query($fetch_sizes_query);
                $sizes_row = $sizes_result->fetch_assoc();
                $available_sizes = explode(',', $sizes_row['SizeOptions']);

                // Display product name
                echo "<h2>{$item['product_name']}</h2>";

                // Display dropdown for selecting size
                echo "<label for='size[$product_id]'>Select Size:</label>";
                echo "<select id='size[$product_id]' name='size[$product_id]'>";
                foreach ($available_sizes as $size) {
                    echo "<option value='$size'>$size</option>";
                }
                echo "</select>";
            }
        }
        ?>
        <!-- Hidden input fields to pass cart_table and totalAmount to the payment processing page -->

        <input type="hidden" name="cart_table" value="<?php echo $cart_table; ?>">
        <input type="hidden" name="total_amount" value="<?php
        echo $totalAmount; ?>">

        <!-- Payment details -->
        <h2>Credit/Debit Card Information</h2>
        <label for="cardholder_name">Cardholder Name:</label>
        <input type="text" id="cardholder_name" name="cardholder_name" required>

        <label for="card_number">Card Number:</label>
        <input type="text" id="card_number" name="card_number" required>

        <label for="expiry_date">Expiry Date:</label>
        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" required>

        <label for="cvv">CVV:</label>
        <input type="password" id="cvv" name="cvv" required>

        <!-- Button for both submitting the booking and making the payment -->
        <button type="submit" name="submit_booking">Submit Booking</button>
    </form>
</body>
<script src= "order.js"></script>
</html>