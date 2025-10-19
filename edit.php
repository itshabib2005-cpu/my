<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<style>
    body {
        padding: 0;
        margin: 0;
        background-color: rgba(221, 178, 216, 0.686);
    }
        nav{
            height: 45px;
            width: 100%;
            background-color: rgb(111, 68, 107);
            padding-top: 16px ;
            position: fixed;
            z-index: 1000; 
            margin-top: -70px;
        }
        a{
            color: white;
            text-decoration: none;
            font-size: 22px;
            
            margin: 100px 0px 10px 35px;
           
        }
        .search{
            
            width: 350px;
            border-radius: 5px;
            margin-left: 350px;
            
        }
        .search:hover{
            border:5px solid #FDE295;
        }
        
        #s1{
            height: 30px;
            margin-top: -5px;
            border: none;
            cursor: pointer;
        }
        
        .b1{
            border-radius: 5px;
            width: 60px;
            font-size: 14px;
            /* color: white; */
            background-color: #FDE295;
            margin-right: 45px;
        }
        a:hover{
            color: #FDE295;
            
        }
        .login{
            margin-left: 2px;
        }
    
     .show {
    width: 80%;
    margin: 50px auto;
    background-color: rgba(183, 147, 179, 0.48);
    border-radius: 8px;
    font-size: 23px;
    text-align: center;
    margin-top: 70px;
    padding: 20px 0;
    padding-top: 1px;
}

input {
    padding: 10px;
    margin: 5px 0;
    border: 1px solid grey;
    border-radius: 4px;
    width: 300px;
}

h2 {
    color: #4a148c;
    margin-bottom: 10px;
}

form {
    margin: 0 auto;
    padding: 0;
    line-height: 1.1;
}
.btn{
    font-weight: 600;
    font-size: 18px;
    cursor: pointer;

}
.btn:hover{
    color: green;

}

</style>
<body>
   <nav> 
        
        <a href="home.php">Home</a>
        <a href="productform.php">Add Product</a>
        <a href=""><icon> <i class="fa-solid fa-cart-shopping"></i>  My Cart</icon></a>
        <a href="about.php">About Us</a>
        <input class="search" id="s1" type="search" placeholder="     Search your item here"> 
        <button class="b1" id="s1"> Search</button>
        <a class="login" href="">Login</a>
        <a class="login" href="">/ Sign up</a>
    </nav>

    <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $db= "ecommerce";

        $conn = new mysqli($servername, $username, $password, $db);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        if (!isset($_POST["edit"])) {
            die("No product selected for editing.");
        }

        $id = $_POST["edit"];
        $fetchData = "SELECT * FROM product WHERE id='$id'";
        $fetchResult = $conn->query($fetchData);

        if ($fetchResult->num_rows > 0) {
            $userarray = $fetchResult->fetch_assoc();
        } else {
            die("Product not found.");
        }
    ?>

    <center>
        <div class="show">
            <h2><big>Edit Product</big></h2>
            <form action="update.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit" value="<?php echo $userarray['id']; ?>">

                Product Name:<br>
                <input name="product_name" type="text" required value="<?php echo $userarray['productname']; ?>"/>
                <br><br>

                Product Price:<br>
                <input name="product_price" type="number" required value="<?php echo $userarray['productprice']; ?>"/>
                <br><br>

                Description:<br>
                <input name="p_description" type="text" required value="<?php echo $userarray['pdescription']; ?>"/>
                <br><br>

                Product Image:<br>
                
                <input name="file" type="file"/><br>
                Current:
                <br>
                
                <small> <img src="./uploads/<?php echo $userarray['image']; ?>" width="150"></small>
                <br><br>

                <input class="btn" style="background-color: #FDE295;" type="submit" value="Update"/>
            </form>
        </div>
    </center>

</body>
</html>
