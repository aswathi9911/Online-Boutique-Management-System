<?php
// admin_bookings.php

include("db.php");

// View Bookings
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Bookings</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Cart Name</th><th>Customer Name</th><th>Email</th><th>Action</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['booking_id']}</td><td>{$row['cart_name']}</td><td>{$row['customer_name']}</td><td>{$row['email']}</td><td><a href='delete.php?table=bookings&id={$row['booking_id']}'>Delete</a></td></tr>";
    }

    echo "</table>";
} else {
    echo "No records found";
}

// Close connection
$conn->close();
?>
