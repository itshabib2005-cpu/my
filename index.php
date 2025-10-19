<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//create db
    $db = "CREATE DATABASE IF NOT EXISTS ecommerce";

    if ($conn->query($db) === TRUE) {
        echo "New database created <br>";
        } else {
            echo "Error: " . $db . "<br>" . $conn->error;
        }
    $conn->select_db('ecommerce');

    // create user table
   
    $user_sql = "CREATE TABLE IF NOT EXISTS product (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    productname VARCHAR(30) NOT NULL,
    productprice VARCHAR(30) NOT NULL,
    pdescription VARCHAR(50),
    image VARCHAR(255)
)";

    if ($conn->query($user_sql) === TRUE) {
        echo "product table created successfully <br>";
    } else {
        echo "Error: " . $user_sql . "<br>" . $conn->error;
}
