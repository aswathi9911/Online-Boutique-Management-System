<?php
// admin_selected_items.php

include("db.php");

// View Selected Items
$sql = "SELECT * FROM selected_items";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Selected Items</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Booking ID</th><th>Items</th><th>Sizes</th><th>Action</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['selected_items_id']}</td><td>{$row['booking_id']}</td><td>{$row['selected_items']}</td><td>{$row['selected_sizes']}</td><td><a href='delete.php?table=selected_items&id={$row['selected_items_id']}'>Delete</a></td></tr>";
    }

    echo "</table>";
} else {
    echo "No records found";
}

// Close connection
$conn->close();
?>
