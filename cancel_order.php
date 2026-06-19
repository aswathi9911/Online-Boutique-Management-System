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
    echo "You are not logged in. Please log in to cancel a booking.";
    exit;
}

// Check if the booking ID is provided in the URL
if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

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

    // Check if the booking belongs to the logged-in user
    $check_booking_query = $conn->prepare("SELECT user_id, email FROM bookings WHERE booking_id = ?");
    $check_booking_query->bind_param("i", $booking_id);
    $check_booking_query->execute();
    $check_booking_query->bind_result($booking_user_id, $to);
    $check_booking_query->fetch();
    $check_booking_query->close();

    if ($booking_user_id === $_SESSION['user_id']) {
        // Update the booking status to 'Cancelled'
        $cancel_booking_query = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE booking_id = ?");
        $cancel_booking_query->bind_param("i", $booking_id);

        if ($cancel_booking_query->execute()) {
            // Notify the user about the cancellation (you can use PHPMailer for this)
            $subject = "Booking Cancellation - Liza Boutique";
            $message .= "Your booking with Booking ID $booking_id has been successfully cancelled.\n\n"; // Information about the cancelled booking
            $message .= "We appreciate your understanding. The refund for your cancelled booking will be processed shortly.\n\n"; // Acknowledgment and information about the refund
            $message .= "If you have any further questions or concerns, please feel free to contact our customer support.\n\n"; // Customer support information
            $message .= "Thank you for choosing Liza Boutique.\n\n"; // Thank you message
            $message .= "Best regards,\nLIZA BOUTIQUE"; // Closing and signature
            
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
                echo "Booking cancellation email sent!";
                
                // Redirect to confirmation page with success message
                header("Location: confirmation.php?booking_id=$booking_id&message=success");
                exit;
            } else {
                echo "Error sending email: " . $mail->ErrorInfo;
            }
        } else {
            echo "Error cancelling booking: " . $cancel_booking_query->error;
        }

        // Close the prepared statement for cancelling booking
        $cancel_booking_query->close();
    } else {
        echo "You don't have permission to cancel this booking.";
    }

    // Close the database connection
    $conn->close();
} else {
    echo "Booking ID not provided in the URL.";
}
?>
