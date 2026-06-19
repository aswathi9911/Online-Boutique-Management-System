<?php
function registerUser($db, $username, $email, $password) {
    if (empty($username) || empty($email) || empty($password)) {
        return "All fields are required.";
    }

    $query = "INSERT INTO login_tb (username, email, password) VALUES (?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bind_param("sss", $username, $email, $password);
    $result = $stmt->execute();

    if ($result) {
        header('location: loginnew.html');
    } else {
        return "Error while inserting data into the login_tb table.";
    }
}

$servername="localhost";
    $username="root";
    $password="";
    $dbname="boutique_db";
    $conn=mysqli_connect($servername,$username,$password,$dbname);
    if(!$conn){
        die("Connection failed:".mysqli_connect_error());
    }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $result = registerUser($conn, $username, $email, $password);
    echo $result;
}


$conn->close();
?>
