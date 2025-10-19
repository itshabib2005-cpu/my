<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecommerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['edit'];
$product_name = $_POST['product_name'];
$product_price = $_POST['product_price'];
$p_description = $_POST['p_description'];
$image = $_FILES['file']['name'];

// ✅ If a new image is uploaded, move it to "uploads" folder
if (!empty($image)) {
    move_uploaded_file($_FILES['file']['tmp_name'], __DIR__ . "/uploads/" . $_FILES['file']['name']);

    // Update record with new image
    $sql = "UPDATE product 
            SET productname='$product_name', 
                productprice='$product_price', 
                pdescription='$p_description', 
                image='$image'
            WHERE id=$id";
} else {
    // ✅ If no new image uploaded, keep the old image
    $sql = "UPDATE product 
            SET productname='$product_name', 
                productprice='$product_price', 
                pdescription='$p_description'
            WHERE id=$id";
}

if ($conn->query($sql) === TRUE) {
    echo "Product updated successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
header("Location: home.php");
exit();
?>
