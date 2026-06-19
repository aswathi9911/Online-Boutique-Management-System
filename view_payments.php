<?php
// admin_payments.php

include("db.php");

// View Payments
$sql = "SELECT * FROM payments";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Payments</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Booking ID</th><th>Amount</th><th>Status</th><th>Action</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['payment_id']}</td><td>{$row['booking_id']}</td><td>{$row['payment_amount']}</td><td>{$row['payment_status']}</td><td><a href='delete.php?table=payments&id={$row['payment_id']}'>Delete</a></td></tr>";
    }

    echo "</table>";
} else {
    echo "No records found";
}

// Close connection
$conn->close();
?>
