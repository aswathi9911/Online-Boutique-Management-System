<?php
// Replace these values with your actual database connection details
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

// Fetch products from the database using prepared statement
$sql = "SELECT product_id, product_type, size, name, price, description, photo_path FROM products";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error in the prepared statement: " . $conn->error);
}

// Execute the statement
$stmt->execute();

// Bind the result variables
$stmt->bind_result($product_id, $product_type, $size, $name, $price, $description, $photo_path);

// Fetch the results into an associative array
$products = array();
while ($stmt->fetch()) {
    $product = array(
        'product_id' => $product_id,
        'product_type' => $product_type,
        'size' => $size,
        'name' => $name,
        'price' => $price,
        'description' => $description,
        'photo_path' => $photo_path
    );
    $products[] = $product;
}

// Close the statement and connection
$stmt->close();
$conn->close();

// Return the result as JSON
echo json_encode(['products' => $products]);
?>
