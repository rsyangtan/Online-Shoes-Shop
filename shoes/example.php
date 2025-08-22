  <!-- font awesome cdn link  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['add_to_wishlist'])){

   $product_id = $_POST['product_id'] ?? '';

   if ($product_id !== '') {
      $product_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$product_id' LIMIT 1") or die('query failed');

      if(mysqli_num_rows($product_query) > 0){
         $product = mysqli_fetch_assoc($product_query);
         $product_name = $product['name'];
         $product_price = $product['price'];
         $product_image = $product['image'];

         $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
         $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

         if(mysqli_num_rows($check_wishlist_numbers) > 0){
            $message[] = 'already added to wishlist';
         }elseif(mysqli_num_rows($check_cart_numbers) > 0){
            $message[] = 'already added to cart';
         }else{
            mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
            $message[] = 'product added to wishlist';
         }
      } else {
         $message[] = 'Product not found';
      }
   }
}



if(isset($_POST['add_to_cart'])){

   $product_id = $_POST['product_id'] ?? '';
   $product_quantity = $_POST['product_quantity'] ?? 1;

   if ($product_id !== '') {
      $product_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$product_id' LIMIT 1") or die('query failed');

      if(mysqli_num_rows($product_query) > 0){
         $product = mysqli_fetch_assoc($product_query);
         $product_name = $product['name'];
         $product_price = $product['price'];
         $product_image = $product['image'];

         $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

         if(mysqli_num_rows($check_cart_numbers) > 0){
            $message[] = 'already added to cart';
         } else {

            $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

            if(mysqli_num_rows($check_wishlist_numbers) > 0){
               mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
            }

            mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
            $message[] = 'product added to cart';
         }
      } else {
         $message[] = 'Product not found';
      }
   }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="home">

   <div class="content">
      <h3>Welcome to Walkora </h3>
      <p>Walkora is a distinctive name that combines "walk" and "aura," symbolizing an app that offers more than just shoes—it delivers an experience. The name conveys the idea of shoes that not only support movement but also enhance the wearer’s presence and style. With its focus on comfort, energy, and confidence, Walkora stands out as the perfect platform for discovering shoes that match both your lifestyle and personality, making every step a reflection of your unique vibe.</p>
      <a href="about.php" class="btn">discover more</a>
   </div>

</section>

<section class="products">

   <h1 class="title">latest products</h1>

   <div class="box-container">

      <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products` LIMIT 6") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
   <form action="" method="POST" class="box">
   <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fas fa-eye"></a>
   <div class="price">Rs.<?php echo $fetch_products['price']; ?>/-</div>
   <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="" class="image">
   <div class="name"><?php echo $fetch_products['name']; ?></div>
   <div class="description" ><?php echo $fetch_products['details']; ?></div>

   <input type="number" name="product_quantity" value="1" min="0" class="qty">
   <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
   <input type="submit" value="add to wishlist" name="add_to_wishlist" class="option-btn">
   <input type="submit" value="add to cart" name="add_to_cart" class="btn">
</form>

      <?php
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>

   </div>

   <div class="more-btn">
      <a href="shop.php" class="option-btn">load more</a>
   </div>

</section>

<section class="home-contact">

   <div class="content">
      <h3>Have Any questions?</h3>
      <a href="contact.php" class="btn">contact us</a>
   </div>

</section>




<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>





























<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

    <div class="flex">

        <a href="home.php" class="logo" style="font-family: 'Fontdiner Swanky';font-size: 30px; color: brown;">Walkora </a>

        <nav class="navbar">
            <ul>
                <li><a href="home.php">home</a></li>
                <li><a href="#">pages +</a>
                    <ul>
                        <li><a href="about.php">about</a></li>
                        <li><a href="contact.php">contact</a></li>
                    </ul>
                </li>
                <li><a href="shop.php">shop</a></li>
                <li><a href="orders.php">orders</a></li>
                <li><a href="#">account +</a>
                    <ul>
                        <li><a href="login.php">login</a></li>
                        <li><a href="register.php">register</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <a href="search_page.php" class="fas fa-search"></a>
            <div id="user-btn" class="fas fa-user"></div>
            <?php
                $select_wishlist_count = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
                $wishlist_num_rows = mysqli_num_rows($select_wishlist_count);
            ?>
            <a href="wishlist.php"><i class="fas fa-heart"></i><span>(<?php echo $wishlist_num_rows; ?>)</span></a>
            <?php
                $select_cart_count = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
                $cart_num_rows = mysqli_num_rows($select_cart_count);
            ?>
            <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?php echo $cart_num_rows; ?>)</span></a>
        </div>

        <div class="account-box">
            <p>username : <span><?php echo $_SESSION['user_name']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['user_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
        </div>

    </div>

</header>


























/* style.css - USER PANEL MODERN LOOK */

:root {
   --primary-color: #0600b8;
   --secondary-color: #d0e8f2; /* changed from #dfe6e9 to a lighter pastel blue */
   --accent-color: #0984e3;
   --bg-color: #e6f0fa; /* changed from #f9f9f9 to soft pastel blue */
   --text-color: #2d3436;
   --white: #fff;
   --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

* {
   margin: 0;
   padding: 0;
   box-sizing: border-box;
   font-family: 'Poppins', sans-serif;
}z
body {
   background-color: var(--bg-color);
   color: var(--text-color);
   line-height: 1.6;
}


a {
   text-decoration: none;
   color: var(--accent-color);
}

.container {
   max-width: 1200px;
   margin: 2rem auto;
   padding: 1rem;
}

/* Header */
.header {
   background-color: var(--primary-color);
   color: var(--white);
   padding: 1rem 2rem;
   display: flex;
   justify-content: space-between;
   align-items: center;
   box-shadow: var(--shadow);
   border-bottom: 3px solid var(--accent-color);
}

.header a {
   color: var(--white);
   margin-left: 1.5rem;
   font-weight: bold;
}

/* Hero / Heading */
.heading {
   background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
   padding: 2rem;
   text-align: center;
   color: var(--white);
   font-size: 1.8rem;
   font-weight: 600;
   border-radius: 0 0 20px 20px;
   margin-bottom: 2rem;
}

/* Search Bar */
.search-form {
   display: flex;
   justify-content: center;
   margin-bottom: 2rem;
}

.search-form input[type="text"] {
   padding: 0.7rem 1rem;
   width: 300px;
   border: 2px solid var(--primary-color);
   border-radius: 8px 0 0 8px;
   outline: none;
}

.search-form input[type="submit"] {
   padding: 0.7rem 1.2rem;
   background-color: var(--accent-color);
   border: none;
   color: white;
   border-radius: 0 8px 8px 0;
   cursor: pointer;
}

/* Product Section */
.products .box-container {
   display: grid;
   grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
   gap: 2rem;
   padding: 0 1rem;
}


.products .box {
   height: 400px; /* adjust to fit your image + text */
   overflow: hidden;
   display: flex;
   flex-direction: column;
   justify-content: space-between;
}

.products .description {
   max-height: 60px;
   overflow: hidden;
   text-overflow: ellipsis;
   font-size: 14px;
   color: #555;
   line-height: 1.4em;
}

.products .box:hover {
   transform: translateY(-5px);
}

.products .box .image {
   height: 180px;
   width: 100%;
   object-fit: cover;
   border-radius: 5px;
}


.products .name {
   font-size: 1.1rem;
   font-weight: 600;
   margin-bottom: 0.5rem;
}

.products .price {
   color: var(--primary-color);
   font-weight: bold;
   margin-bottom: 0.7rem;
}

.qty {
   width: 60px;
   padding: 0.4rem;
   margin: 0.5rem 0;
}

/* Buttons */
.btn, .option-btn {
   display: inline-block;
   padding: 0.5rem 1rem;
   margin: 0.3rem;
   border-radius: 6px;
   border: none;
   cursor: pointer;
   transition: background 0.3s;
   font-size: 0.9rem;
}

.btn {
   background-color: var(--primary-color);
   color: white;
}

.option-btn {
   background-color: var(--accent-color);
   color: white;
}

.btn:hover, .option-btn:hover {
   opacity: 0.9;
}

/* Empty Message */
.empty {
   text-align: center;
   font-size: 1.1rem;
   color: #999;
   margin: 2rem 0;
}

/* Footer */

.footer {
   background-color: var(--secondary-color);
   color: #636e72;
   font-size: 0.9rem;
   text-align: center;
   padding: 1.2rem;
   margin-top: 3rem;
}




















