<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "boutique_db";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $product_id_to_delete = $_POST['delete'];

    // Construct the DELETE query
    $delete_sql = "DELETE FROM products WHERE product_id = $product_id_to_delete";

    // Execute the query
    if ($conn->query($delete_sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

// Query to select data from the table
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Check if there are rows in the result
if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Product ID</th>
                <th>Product Type</th>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Photo Path</th>
                <th>Quantity</th>
                <th>Size Options</th>
                <th>Action</th>
            </tr>";

    // Output data from each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['product_id']}</td>
                <td>{$row['product_type']}</td>
                <td>{$row['name']}</td>
                <td>{$row['price']}</td>
                <td>{$row['description']}</td>
                <td>{$row['photo_path']}</td>
                <td>{$row['quantity']}</td>
                <td>{$row['SizeOptions']}</td>
                <td>
                    <form method='post' action='{$_SERVER["PHP_SELF"]}'>
                        <input type='hidden' name='delete' value='{$row['product_id']}'>
                        <button type='submit'>Delete</button>
                    </form>
                </td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "0 results";
}

// Close the connection
$conn->close();
?>
