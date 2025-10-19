<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./assets/t.png">
    <title>Habib’s TechNest</title>
   <link rel="stylesheet" href="">

   <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Audiowide">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+TAS&display=swap" rel="stylesheet">



</head>
    <style>
        
        body{
            padding: 0%;
            margin: 0%;
        }
        nav{
            height: 45px;
            width: 100%;
            background-color: rgb(111, 68, 107);
            padding-top: 16px ;
            position: fixed;
            z-index: 1000; 
            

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

        img{
            height: 80px;
            margin-top: -15px;
        }
        .login{
            margin-left: 2px;
        }
        
        .main{
            height: 1900px;
            background-color:  rgba(221, 178, 216, 0.686);
        }
        .ban {
            padding-top: 78px;
            width: 100%;
            height: 350px;
            overflow: hidden;

        }
        .banner {
            width: 100%;
            height: 400px;
            object-fit: cover;
            height: 100%;
        }

        
        footer {
            color: white;
            background-color:  rgb(111, 68, 107);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 50px;
        }
        
        .banner-container {
        position:-ms-page;
        width: 100%;
        height: 350px; 
        overflow: hidden;
        }



       
        .banner-heading {
        position: absolute;
        top: 28%;
        left: 20%;
        transform: translate(-50%, -50%);
        color: #ffffff;
        font-size: 58px;
        /* font-family: 'Orbitron', sans-serif;  */
        font-family: "Audiowide", sans-serif;
        letter-spacing: 3px;
        text-transform: uppercase;
        text-shadow: 3px 3px 12px rgba(0, 0, 0, 0.7);
        z-index: 1;
        transition: all 0.5s ease-in-out;
    }

        .banner-heading:hover {
        color: #FDE295; 
        transform: translate(-50%, -50%) scale(1.1);
        text-shadow: 4px 4px 15px rgba(253, 226, 149, 0.5);
    }

    .showall{
        padding: 10px 60px 0px 85px;
        /* border: 1px solid black; */
    }
    .product {
    width: 300px;
    height: 450px;
    border: 1.5px solid #ccc;
    display: inline-block;
    margin: 15px;
    border-radius: 10px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    overflow: hidden;
    background: #fff;
    text-align: center;
    }

    .product:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    }

    .product img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-bottom: 1px solid #ddd;
    
    }

    .item {
  font-family: "Playwrite AU TAS", cursive;
  font-optical-sizing: auto;
  font-weight: 400;
  font-style: normal;
    
    padding: 10px;
    }

    .item h3 {
    margin: 10px 0 5px;
    font-size: 20px;
    color: #222;
    }

    .item h4 {
    margin: 0;
    font-weight: 500;
    color: #555;
}
.buttons{
    display: flex;
    
}


.edit-btn, .del-btn{
    background-color: rgba(221, 178, 216, 0.686);
    border: none;
    border-radius: 8px;
    padding: 8px 12px;
    /* margin: 5px; */
    margin: -10px 10px 5px 28px;
    cursor: pointer;
    font-weight: bold;
    width: 100px;
}
.edit-btn:hover, .del-btn:hover{
    background-color: #f1a6c2ff;
    

}

 
    </style>
</head>
<body>
    <nav> 
        
        <a href="">Home</a>
        <a href="productform.php">Add Product</a>
        <a href=""><icon> <i class="fa-solid fa-cart-shopping"></i>  My Cart</icon></a>
        <a href="about.php">About Us</a>
        <input class="search" id="s1" type="search" placeholder="     Search your item here"> 
        <button class="b1" id="s1"> Search</button>
        <a class="login" href="">Login</a>
        <a class="login" href="">/ Sign up</a>
    </nav>
    <div class="main">

        <div class="ban">
            <div style="margin-top: -10px;" class="banner-container">
            <img src="./assets/baner.JPG" class="banner" alt="Banner 1">
            <h1 class="banner-heading">Habib’s <br> TechNest</h1>
        </div>
        </div>

  <div class="showall">
<?php
$servername = "localhost";
$username = "root";
$password = "";
$db = "ecommerce";

$conn = new mysqli($servername, $username, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fetchData = "SELECT * FROM product";
$fetchResult = $conn->query($fetchData);

if (!$fetchResult) {
    die("Query Failed: " . $conn->error);
}
?>

<div class="container">
<?php while ($product = $fetchResult->fetch_assoc()) { ?>
    <div class="product">
        <img src="./uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['productname']; ?>">

        <div class="item">
            <h3><?php echo $product['productname']; ?></h3>
            <h4>Rs. <?php echo $product['productprice']; ?></h4>
            <h5><?php echo $product['pdescription']; ?></h5>

            <div class="buttons">
                <form method="POST" action="edit.php">
                    <input type="hidden" name="edit" value="<?php echo $product['id']; ?>">
                    <button class="edit-btn" type="submit">Edit item</button>
                </form>

                <form method="POST" action="delete.php">
                    <input type="hidden" name="delete" value="<?php echo $product['id']; ?>">
                    <button class="del-btn" type="submit">Delete item</button>
                </form>
            </div>
        </div>
    </div>
<?php } ?>
</div>
</div>







         <!-- dummy product

    //     <div class="product">
    //         <img src="./assets/watch.jpg" alt="">
    //         <div class="item">
    //             <h3>Wrist Watch</h3>
    //             <h4> Price: 1200/-</h4>
    //             <h5>Description: writst watxh</h5>
                
    //         </div>
    //    </div>

    //    <div class="product">
    //         <img src="./assets/earpod.jpg" alt="">
    //         <div class="item">
    //             <h3>Gaming earpod</h3>
    //             <h4> Price: 2500/-</h4>
    //             <h5>Description: writst watxh</h5>
                
    //         </div>
    //    </div>

    //    <div class="product">
    //         <img src="./assets/camera.jpg" alt="">
    //         <div class="item">
    //             <h3>Vloging camera</h3>
    //             <h4> Price: 6000/-</h4>
    //             <h5>Description:  camera</h5>
                
    //         </div>
    //    </div>

    -->
        




        </div>
          
       
        


    </div>
    
    <footer>
        <div style=" margin-left: 650px;">Made with &hearts; by Habib's TechNest <br>
        &#169; 2020-2025, technest.com </div>
        <div style="margin-left: 400px; margin-top: 1px;"> Contact: +923195949820 <br> Email: habibtech@gmail.com</div>

    </footer>
</body>
</html>