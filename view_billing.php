<?php
// admin_billing.php

include("db.php");

// View Billing
$sql = "SELECT * FROM billing";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Billing</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Booking ID</th><th>Full Name</th><th>Address</th><th>Action</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['billing_id']}</td><td>{$row['booking_id']}</td><td>{$row['billing_full_name']}</td><td>{$row['billing_address']}</td><td><a href='delete.php?table=billing&id={$row['billing_id']}'>Delete</a></td></tr>";
    }

    echo "</table>";
} else {
    echo "No records found";
}

// Close connection
$conn->close();
?>
