<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection settings
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'boutique_db';

    try {
        $pdo = new PDO("mysql:host=$hostname;dbname=$database", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }

    // Retrieve form data
    $product_type = $_POST['product_type'];
    $SizeOptions = $_POST['SizeOptions'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity']; // New line to retrieve quantity

    // Handle file upload (product photo)
    $photo_path = "./img/" . $_FILES["photo"]["name"];
    move_uploaded_file($_FILES["photo"]["tmp_name"], $photo_path);

    // Insert data into the database using prepared statement
    $stmt = $pdo->prepare("INSERT INTO products (product_type, SizeOptions, name, price, description, quantity, photo_path) VALUES (:product_type, :SizeOptions, :name, :price, :description, :quantity, :photo_path)");

    // Bind parameters
    $stmt->bindParam(':product_type', $product_type);
    $stmt->bindParam(':SizeOptions', $SizeOptions);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':photo_path', $photo_path);

    // Execute the statement
    $stmt->execute();

    // Redirect to a success page or back to the form
    header("Location: products.php"); // Create a success page or use your preferred URL
    exit();
}
?>
