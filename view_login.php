<?php
// admin_login_tb.php

include("db.php");

// View Users
$sql = "SELECT * FROM login_tb";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Users</h2>";
    echo "<table border='1'><tr><th>ID</th><th>Role</th><th>Username</th><th>Email</th><th>Action</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['user_id']}</td><td>{$row['role']}</td><td>{$row['username']}</td><td>{$row['email']}</td><td><a href='delete.php?table=login_tb&id={$row['user_id']}'>Delete</a></td></tr>";
    }

    echo "</table>";
} else {
    echo "No records found";
}

// Close connection
$conn->close();
?>
