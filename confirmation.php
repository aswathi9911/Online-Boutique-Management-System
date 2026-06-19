<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancellation Confirmation</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .confirmation-container {
            text-align: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        p {
            color: #555;
        }

        .error-message {
            color: #ff0000;
        }

        .back-to-home a {
            color: #3498db;
            text-decoration: none;
        }

        .back-to-home a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="confirmation-container">
    <?php
    $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
    // Check if booking ID and message parameters are set in the URL
    if (isset($_GET['booking_id']) && isset($_GET['message'])) {
        $booking_id = $_GET['booking_id'];
        $message = $_GET['message'];

        // Display a message based on the cancellation result
        if ($message === 'success') {
            echo "<h1>Booking Cancellation Successful</h1>";
            echo "<p>Your booking with Booking ID $booking_id has been successfully cancelled.</p>";
            echo '<div class="back-to-home">';
        echo "<p>Return to <a href='afterlogin.php?user_id=$user_id'>Liza Boutique</a></p>";
        echo '</div>';
        } elseif ($message === 'error') {
            echo "<h1 class='error-message'>Booking Cancellation Failed</h1>";
            echo "<p>There was an error cancelling your booking. Please try again later.</p>";

            // If an error message is provided, display it
            if (isset($_GET['error_info'])) {
                $error_info = urldecode($_GET['error_info']);
                echo "<p class='error-message'>Error Details: $error_info</p>";
            }
        }
    } else {
        echo "<h1 class='error-message'>Error</h1>";
        echo "<p class='error-message'>Invalid URL. Booking ID or message parameter is missing.</p>";
    }
    ?>
</div>

</body>
</html>
