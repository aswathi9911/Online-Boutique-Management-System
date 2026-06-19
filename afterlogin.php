<!DOCTYPE html>
<html lang="en">

<head>
<link rel="shortcut icon" href="img/lifestyleStore.png" />
    <title>LIZA BOUTIQUE</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style2.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- jQuery library -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <!-- Popper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <!-- Latest compiled and minified JavaScript -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #343a40;
        }

        .navbar-brand,
        .nav-link {
            color: #ffffff !important;
        }

        #bannerImage {
            background: url('your_banner_image.jpg') center/cover no-repeat;
            color: #ffffff;
            text-align: center;
            padding: 100px 0;
        }

        #bannerContent h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }

        #bannerContent p {
            font-size: 1.2em;
            margin-bottom: 40px;
        }

        .btn-danger {
            background-color: #dc3545;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 1.2em;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
        }

        .product-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin: 20px 0;
        }

        .product-card {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 10px;
            padding-bottom: 450px;
            text-align: center;
            transition: transform 0.3s ease-in-out;

        }

        .product-card:hover {
            transform: scale(1.05);
        }

        .product-image {
            width: 100%;
            border-radius: 5px;
        }

        .product-card h2 {
            margin-top: 10px;
            font-size: 1.5em;
        }

        .product-card p {
            color: #6c757d;
            font-size: 1.2em;
        }
        .cart-icon {
    padding: 4px;
    width: 55px;
    height: 55px;
    margin-right: 5px;
}
        .footer {
            background-color: #343a40;
            color: #ffffff;
            padding: 20px 0;
        }

        .footer h3 {
            margin-bottom: 20px;
        }

        .footer p,
        .footer ul {
            font-size: 1.1em;
            list-style: none;
            padding: 0;
        }

        .footer a {
            color: #ffffff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="#">LIZA BOUTIQUE</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar"
                    aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbar">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item active"><a class="nav-link" href="index.php">HOME</a></li>
                        <li class="nav-item"><a class="nav-link" href="products.php">PRODUCTS</a></li>
                        <?php
                        $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
                        ?>
                        <li class="nav-item"><a class="nav-link"href="orders.php?user_id=<?php echo $user_id; ?>">MY ORDERS</a></li>
                        <li class="nav-item"><a class="nav-link" href="contactus.html">CONTACT US</a></li>
                        <li class="nav-item"><a class="nav-link" href="feedback.html">FEEDBACK</a></li>
                        <?php
                        $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
                        ?>
                        <li class="nav-item"><a href="cart.php?user_id=<?php echo $user_id; ?>" class="bn29"><img src="./img/icon.png" alt="Cart Icon" class="cart-icon"></a></li>
                        <li class="nav-item"><a href="logout.php" class="cta-button">LOGOUT</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div id="bannerImage">
            <div class="container">
                <div id="bannerContent" class="animated fadeInDown">
                    <h1>WELCOME TO LIZA BOUTIQUE</h1>
                    <p>Your One-Stop Shop for Luxury Fashion</p>
                    <a href="products.php" class="btn btn-danger animated zoomIn">Shop Now</a>
                </div>
            </div>
        </div>

        <section id="productsSection">
            <div class="container">
                <div class="product-container">
                    <?php
                    // Include the PHP code to fetch and display products here...
                    ?>
                </div>
            </div>
            <div class="product-section">
    <?php
    // Example products array with category names
    $products = array(
        array('category_name' => 'Casuals', 'image_path' => 'img/kurti3.jpg', 'description' => 'Explore our casual collection'),
        array('category_name' => 'Wedding', 'image_path' => 'img/wedding saree.webp', 'description' => 'Discover our wedding attire'),
        array('category_name' => 'Western', 'image_path' => 'img/western1.webp', 'description' => 'Check out our western-style products'),
    );

    foreach ($products as $product) {
    ?>
        <div class="product-card" onclick="redirectToProducts('<?php echo $product['category_name']; ?>')">
            <img src="<?php echo $product['image_path']; ?>" alt="<?php echo $product['category_name']; ?>" class="product-image">
            <h2><?php echo $product['category_name']; ?></h2>
        </div>
    <?php
    }
    ?>
</div>


            <script>
            function redirectToProducts(productType) {
                window.location.href = "product_cat.php?type=" + productType;
            }
            </script>

            <footer class="footer">
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <h3>Contact Us</h3>
                            <p>Email:lizaboutiqueindia@gmail.com</p>
                            <p>Phone:9746169293</p>
                        </div>
                        <div class="col-md-4">
                            <h3>Follow Us</h3>
                            <p>Connect with us on social media:</p>
                            <!-- Add social media icons/links here -->
                        </div>
                        <div class="col-md-4">
                            <h3>Quick Links</h3>
                            <ul>
                                <li><a href="#">Shop</a></li>
                                <li><a href="aboutus.html">About Us</a></li>
                                <li><a href="contactus.html">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
    </div>

    <!-- Add some additional scripts for animations -->
    <script>
    $(document).ready(function() {
        // Add your custom JavaScript here...
    });
    </script>
</body>

</html>