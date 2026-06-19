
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

// Get the ID to delete
$id = $_GET['id'];

// Delete the record
$sql = "DELETE FROM feedback_data WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();

// Redirect back to the main page after deletion
header("Location: view_feedback.php");
exit();
?>
