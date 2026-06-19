<?php
// admin_booking_details.php

include("db.php");

// View Booking Details
$sql = "SELECT * FROM booking_details";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Booking Details</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Booking ID</th><th>Product Name</th><th>Quantity</th><th>Action</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['booking_detail_id']}</td><td>{$row['booking_id']}</td><td>{$row['product_name']}</td><td>{$row['quantity']}</td><td><a href='delete.php?table=booking_details&id={$row['booking_detail_id']}'>Delete</a></td></tr>";
    }

    echo "</table>";
} else {
    echo "No records found";
}

// Close connection
$conn->close();
?>
