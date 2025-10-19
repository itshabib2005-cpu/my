<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecommerce";

// Database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$product_name = $_POST['product_name'];
$product_price = $_POST['product_price'];
$p_description = $_POST['p_description'];
$image = $_FILES['file']['name'];

// Move uploaded file
$upload_path = __DIR__ . "/uploads/" . $image;
move_uploaded_file($_FILES['file']['tmp_name'], $upload_path);

// Insert data into database
$sql = "INSERT INTO product (productname, productprice, pdescription, image)
        VALUES ('$product_name', '$product_price', '$p_description', '$image')";

if ($conn->query($sql) === TRUE) {
    // Redirect without printing anything (to avoid header error)
    header("Location: home.php");
    exit();
} else {
    // Show SQL error if something goes wrong
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
