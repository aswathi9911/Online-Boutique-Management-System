<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Management</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Feedback Management</h2>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "boutique_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the database
$sql = "SELECT id, name, email, feedback FROM feedback_data";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Display the data in a table
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Feedback</th><th>Action</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['feedback']}</td><td><a href='del_feed.php?id={$row['id']}'>Delete</a></td></tr>";
    }
    echo "</table>";
} else {
    echo "No feedback data available.";
}

$conn->close();
?>

</body>
</html>
