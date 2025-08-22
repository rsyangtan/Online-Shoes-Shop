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


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <style>
   :root {
      --primary: #8B4513;
      --light-bg: #fffdf8;
      --light-orange: #fff4e3;
      --text-dark: #222;
      --text-muted: #555;
      --white: #fff;
      --radius: 10px;
      --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
   }

   body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: var(--light-bg);
      color: var(--text-dark);
   }

   a {
      color: var(--primary);
      text-decoration: none;
   }

   a:hover {
      text-decoration: underline;
   }

   .page-header {
      background: var(--light-orange);
      padding: 2rem;
      text-align: center;
   }

   .page-header h1 {
      font-size: 2.5rem;
      margin: 0;
      color: var(--primary);
   }

   .page-header p {
      margin-top: 0.5rem;
      color: var(--text-muted);
   }

   .about-section {
      padding: 3rem 5%;
   }

   .about-block {
      display: flex;
      align-items: center;
      gap: 2rem;
      margin-bottom: 3rem;
   }

   .about-block.reverse {
      flex-direction: row-reverse;
   }

   .about-image img {
      width: 100%;
      max-width: 400px;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
   }

   .about-content {
      flex: 1;
   }

   .about-content h2 {
      font-size: 1.8rem;
      margin-bottom: 1rem;
      color: var(--primary);
   }

   .about-content p {
      color: var(--text-muted);
      margin-bottom: 1rem;
   }

   .btn {
      display: inline-block;
      padding: 0.5rem 1.3rem;
      background: var(--primary);
      color: var(--white);
      border-radius: var(--radius);
      transition: 0.3s ease;
   }

   .btn:hover {
      background: #5c3317;
   }

   .reviews {
      background: var(--light-orange);
      padding: 3rem 5%;
      text-align: center;
   }

   .reviews h2 {
      font-size: 2rem;
      color: var(--primary);
      margin-bottom: 2rem;
   }

   .review-container {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      justify-content: center;
   }

   .review-box {
      background: var(--white);
      padding: 1.2rem;
      width: 260px;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      transition: transform 0.3s ease;
   }

   .review-box:hover {
      transform: translateY(-5px);
   }

   .review-box img {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 0.8rem;
   }

   .review-box p {
      font-size: 0.95rem;
      color: var(--text-muted);
      margin-bottom: 0.5rem;
   }

   .stars {
      color: #f4b400;
      margin-bottom: 0.5rem;
   }

   .review-box h3 {
      font-size: 1rem;
      margin-top: 0;
      color: var(--text-dark);
   }

   @media (max-width: 768px) {
      .about-block,
      .about-block.reverse {
         flex-direction: column;
         text-align: center;
      }

      .about-image img {
         margin: 0 auto;
      }
   }
   </style>

</head>
<body>
   

<section class="page-header">
   <h1>About Us</h1>
   <p><a href="home.php">Home</a> / About</p>
</section>

<section class="about-section">
   <div class="about-block">
      <div class="about-image">
         <img src="images/bg-2.jpg" alt="Why Choose Us">
      </div>
      <div class="about-content">
         <h2>Why Choose Us?</h2>
         <p>At WALKORA, the perfect pair of shoes does more than just fit—it enhances your journey. Our curated collection blends comfort, style, and quality.</p>
         <a href="shop.php" class="btn">Shop Now</a>
      </div>
   </div>

   <div class="about-block reverse">
      <div class="about-content">
         <h2>What We Provide?</h2>
         <p>We offer a wide variety of shoes that combine style, comfort, and quality. With personalized recommendations, secure payment, and fast delivery, your shoe shopping is seamless.</p>
         <a href="contact.php" class="btn">Contact Us</a>
      </div>
      <div class="about-image">
         <img src="images/bg-3.jpg" alt="What We Provide">
      </div>
   </div>

   <div class="about-block">
      <div class="about-image">
         <img src="images/bg-1.jpg" alt="Who We Are">
      </div>
      <div class="about-content">
         <h2>Who We Are?</h2>
         <p>We are a passionate team dedicated to redefining how you shop for shoes. WALKORA is more than a brand—we’re your trusted partner for every step.</p>
         <a href="#reviews" class="btn">Client Reviews</a>
      </div>
   </div>
</section>

<section class="reviews" id="reviews">
   <h2>Client's Reviews</h2>
   <div class="review-container">
      <?php
      $reviews = [
         ["allu.jpg", "I found the perfect pair of shoes with ease.", "Ravi Varma"],
         ["salu.jpg", "The quality and style are fantastic! Highly recommend!", "Prem Mallik"],
         ["sahid.jpg", "I found the perfect pair for my workout, and they’re so comfortable.", "Aditya Kashyap"],
         ["ironBhai.jpg", "The shoes I bought from Walkora are stylish and incredibly comfortable.", "Robert Downey Jr."],
         ["kareena.jpg", "Competitive prices for the quality offered—great value!", "Geet Kashyap"]
      ];

      foreach ($reviews as $review) {
         echo '
         <div class="review-box">
            <img src="images/' . $review[0] . '" alt="">
            <p>' . $review[1] . '</p>
            <div class="stars">
               <i class="fas fa-star"></i><i class="fas fa-star"></i>
               <i class="fas fa-star"></i><i class="fas fa-star"></i>
               <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>' . $review[2] . '</h3>
         </div>';
      }
      ?>
   </div>
</section>





<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>