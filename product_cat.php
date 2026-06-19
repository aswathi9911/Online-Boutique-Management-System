<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="product.css" />
</head>

<body>
    <?php
    session_start();
    require 'connection.php';

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "boutique_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (isset($_GET['type'])) {
        $productType = $_GET['type'];

        $stmt = $conn->prepare("SELECT * FROM products WHERE product_type = ?");
        $stmt->bind_param("s", $productType);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<div class='product-container'>";
            while ($row = $result->fetch_assoc()) {
                echo "<div class='product-card'>";
                echo "<form action='cart.php' method='post'>";
                echo "<img src='" . $row['photo_path'] . "' alt='" . $row['name'] . "' class='product-image'>";
                echo "<h3>" . $row['name'] . "</h3>";
                echo "<p>" . $row['description'] . "</p>";
                echo "<p>SizeOptions: " . $row['SizeOptions'] . "</p>";
                echo "<p>Price: $" . $row['price'] . "</p>";

                if ($row['quantity'] <= 0) {
                    echo "<p>Out of Stock</p>";
                } else {
                    echo "<p>In Stock: " . $row['quantity'] . "</p>";
                    echo "<input type='hidden' name='product_id' value='" . $row['product_id'] . "'>";
                    echo "<input type='hidden' name='product_name' value='" . $row['name'] . "'>";
                    echo "<input type='hidden' name='product_price' value='" . $row['price'] . "'>";
                    echo "<input type='hidden' name='photo_path' value='" . $row['photo_path'] . "'>";
                    if (isset($_SESSION['user_id'])) {
                        echo "<input type='hidden' name='user_id' value='" . $_SESSION['user_id'] . "'>";
                    }

                    echo "<button type='submit' name='add_to_cart' class='add-to-cart-button'>Add to Cart</button>";
                }

                echo "</form>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p>No products found for the specified type.</p>";
        }

        $stmt->close();
    } else {
        header("Location: index.php");
        exit();
    }

    $conn->close();
    ?>
</body>

</html>
