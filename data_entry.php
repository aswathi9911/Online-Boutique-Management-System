<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #333;
        }

        form {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #4caf50;
            color: #fff;
            cursor: pointer;
            padding: 10px;
            border: none;
            border-radius: 4px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h1>Add a New Product</h1>
    <form action="add_product.php" method="post" enctype="multipart/form-data">
        <label for="product_type">Product Type:</label>
        <input type="text" name="product_type" required><br><br>
        
        <label for="size">Size:</label>
        <input type="text" name="size" required><br><br>
        
        <label for="name">Name:</label>
        <input type="text" name="name" required><br><br>
        
        <label for="price">Price:</label>
        <input type="number" name="price" step="0.01" required><br><br>
        
        <label for="description">Description:</label><br>
        <textarea name="description" rows="4" required></textarea><br><br>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" required><br><br>

        <label for="photo">Product Photo:</label>
        <input type="file" name="photo" accept="image/*" required>

        <input type="submit" value="Add Product">
    </form>
</body>
</html>
