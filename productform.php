<!DOCTYPE html>
<html>
<head>
    <title>Insert Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<style>
    body{
            padding: 0%;
            margin: 0%;
            background-color: rgba(221, 178, 216, 0.686);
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
        .show{
            padding-top: 70px;
        }
        .login{
            margin-left: 2px;
        }
        
        .show {
        margin-top: 100px;
        width: 80%;
        margin: 50px auto;
        background-color: rgba(183, 147, 179, 0.48);
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-top: 100px;
        font-size: 23px;
        padding-bottom: 40px;
        }
        
        
        .show input {
        margin: 5px;
        padding: 5px;
        }
        input{
            border-radius: 7px;
            width: 240px;
        }
        h2{
            color: #4a148c;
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
    <center>
       <div class="show">
         <h2><big>Enter the product to add </big></h2>
        <form action="insertproduct.php" method="POST" enctype="multipart/form-data">
            Product Name:
            <input name="product_name" required type="text"/>
            <br/><br/>
            Product Price:
            <input name="product_price" required type="number"/>
            <br/><br/>
            P_description:
            <input name="p_description" required type="text"/>
            <br/><br/>
            P_image:
            <input name="file" required type="file"/>
            <br/><br/>
            <input class="btn" style="background-color: #FDE295;" type="submit" value="Submit"/>
        </form>
       </div>
    </center>

    
</body>
</html>
