<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Habib's TechNest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        body {
            /* font-family: Arial, sans-serif; */
            background-color: rgba(221, 178, 216, 0.686);
            margin: 0;
            padding: 0;
        }
        nav{
            height: 45px;
            width: 100%;
            background-color: rgb(111, 68, 107);
            padding-top: 16px ;
            position: fixed;
            z-index: 1000; 
            margin-top: -100px;
            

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
        .container {
            margin-top: 100px;
            width: 80%;
            margin: 50px auto;
            background-color: rgba(183, 147, 179, 0.48);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 100px;
        }
        h1 {
            text-align: center;
            color: #4a148c;
        }
        h2 {
            color: #333;
        }
        p {
            color: black;
            line-height: 1.6;
        }
        ul {
            color: black;
        }
        footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
        }
    </style>
</head>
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
    <div class="container">
        <h1><big>About Habib's TechNest</big></h1>
        <p>Welcome to <strong>Habib's TechNest</strong> — your one-stop shop for the latest and most useful gadgets. We bring you quality tech products that make your life easier, smarter, and more fun.</p>

        <h2>Our Vision</h2>
        <p>To make technology accessible for everyone and to build a community of gadget lovers who enjoy innovation and creativity.</p>

        <h2>Our Mission</h2>
        <p>To deliver top-quality gadgets with affordable prices, fast delivery, and excellent customer service.</p>

        <h2>Why Choose Us?</h2>
        <ul>
            <li>100% Original Products</li>
            <li>Fast and Secure Delivery</li>
            <li>Friendly Customer Support</li>
            <li>Affordable Prices</li>
        </ul>

        <footer>
            <p>© 2025 Habib's TechNest. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>