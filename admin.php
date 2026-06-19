<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('bg1.jpg');
            background-size: cover;
            background-repeat: no-repeat;
        }

        .dashboard-container {
            max-width: 600px;
            width: 80%;
            margin: 30px auto;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #343a40;
            text-align: center;
        }

        h3 {
            color: black;
            margin-top: 20px;
        }

        a {
            color: #007bff;
            text-decoration: none;
            display: block;
            margin-top: 5px;
            transition: color 0.3s ease-in-out;
        }

        a:hover {
            color: #0056b3;
        }

        .logout-btn {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #ffffff;
            background-color: #007bff;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease-in-out;
        }

        .logout-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>WELCOME TO THE ADMIN DASHBOARD</h2>

        <h3>BOOKING DETAILS</h3>
        <a href="view_booking_details.php">View Booking Details</a>

        <h3>BOOKINGS</h3>
        <a href="view_bookings.php">View Bookings</a>

        <h3>BILLING</h3>
        <a href="view_billing.php">View Billing</a>

        <h3>PAYMENTS</h3>
        <a href="view_payments.php">View Payments</a>

        <h3>LOGIN TABLE</h3>
        <a href="view_login.php">View Login Table Entries</a>

        <h3>SELECTED ITEMS</h3>
        <a href="view_selected_items.php">View Selected Items</a>
       
        <h3>SELECTED ITEMS</h3>
        <a href="data_entry.php">Product entry</a>

        <h3>DATA ENTRY</h3>
        <a href="data_entry.php">Product Entry</a>

        <h3>VIEW PRODUCT</h3>
        <a href="view_products.php">Product View</a>
        <h3>VIEW FEEDBACK</h3>
        <a href="view_feedback.php">FEEDBACK View</a>


        <!-- Logout Button -->
        <a href="logout.php" class="logout-btn">LOGOUT</a>
    </div>
</body>
</html>
