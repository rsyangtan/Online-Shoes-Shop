<?php
@include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
   header('location:login.php');
}

if(isset($_POST['add_to_wishlist'])){

    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];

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

}

if(isset($_POST['add_to_cart'])){

    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    }else{

        $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

        if(mysqli_num_rows($check_wishlist_numbers) > 0){
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }

        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
        $message[] = 'product added to cart';
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>search page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>search page</h3>
    <p> <a href="home.php">home</a> / search </p>
</section>

<section class="search-form">
    <form action="" method="POST">
        <input type="text" class="box" placeholder="search products..." name="search_box">
        <input type="submit" class="btn" value="search" name="search_btn">
    </form>
</section>

<section class="products" style="padding-top: 0;">

   <div class="box-container">

      <?php
        if(isset($_POST['search_btn'])){
         $search_box = mysqli_real_escape_string($conn, $_POST['search_box']);
         $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE name LIKE '%{$search_box}%'") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <form action="" method="POST" class="box">
         <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fas fa-eye"></a>
         <div class="price">Rs.<?php echo $fetch_products['price']; ?>/-</div>
         <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="" class="image">
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <input type="number" name="product_quantity" value="1" min="0" class="qty">
         <input type="text" name="product_id" value="<?php echo $fetch_products['id']; ?>">
         <input type="text" name="product_name" value="<?php echo $fetch_products['name']; ?>">
         <input type="number" name="product_price" value="<?php echo $fetch_products['price']; ?>">
         <input type="text" name="product_image" value="<?php echo $fetch_products['image']; ?>">
         <input type="submit" value="add to wishlist" name="add_to_wishlist" class="option-btn">
         <input type="submit" value="add to cart" name="add_to_cart" class="btn">
      </form>
      <?php
         }
            }else{
                echo '<p class="empty">no result found!</p>';
            }
        }else{
            echo '<p class="empty">search something!</p>';
        }
      ?>

   </div>

</section>

<section class="products" style="padding-top: 2rem;">
   <h3 class="title">Recommended for you</h3>
   <div class="box-container">
   <?php
      // Step 1: Get product IDs the current user interacted with
      $user_products = [];

      $get_user_products = mysqli_query($conn, "SELECT pid FROM wishlist WHERE user_id = '$user_id'
                                                UNION
                                                SELECT pid FROM cart WHERE user_id = '$user_id'") or die(mysqli_error($conn));

      while ($row = mysqli_fetch_assoc($get_user_products)) {
         $user_products[] = $row['pid'];
      }

      if (!empty($user_products)) {
         $user_products_str = implode(",", $user_products);

         // Step 2: Find other users who have interacted with same products
         $get_similar_users = mysqli_query($conn, "SELECT DISTINCT user_id FROM wishlist WHERE pid IN ($user_products_str) AND user_id != '$user_id'
                                                   UNION
                                                   SELECT DISTINCT user_id FROM cart WHERE pid IN ($user_products_str) AND user_id != '$user_id'") or die(mysqli_error($conn));

         $similar_users = [];
         while ($row = mysqli_fetch_assoc($get_similar_users)) {
            $similar_users[] = $row['user_id'];
         }

         if (!empty($similar_users)) {
            $similar_users_str = implode(",", $similar_users);

            // Step 3: Get other products those similar users interacted with (excluding already seen)
            $get_recommended = mysqli_query($conn, "SELECT DISTINCT pid FROM wishlist WHERE user_id IN ($similar_users_str)
                                                    UNION
                                                    SELECT DISTINCT pid FROM cart WHERE user_id IN ($similar_users_str)") or die(mysqli_error($conn));

            $recommended_pids = [];
            while ($row = mysqli_fetch_assoc($get_recommended)) {
               if (!in_array($row['pid'], $user_products)) {
                  $recommended_pids[] = $row['pid'];
               }
            }

            if (!empty($recommended_pids)) {
               $recommended_str = implode(",", $recommended_pids);
               $get_products = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($recommended_str)") or die(mysqli_error($conn));

               while ($fetch_products = mysqli_fetch_assoc($get_products)) {
   ?>
   <form action="" method="POST" class="box">
      <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fas fa-eye"></a>
      <div class="price">Rs.<?php echo $fetch_products['price']; ?>/-</div>
      <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="" class="image">
      <div class="name"><?php echo $fetch_products['name']; ?></div>
      <input type="number" name="product_quantity" value="1" min="0" class="qty">
      <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
      <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
      <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
      <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
      <input type="submit" value="add to wishlist" name="add_to_wishlist" class="option-btn">
      <input type="submit" value="add to cart" name="add_to_cart" class="btn">
   </form>
   <?php
               }
            } else {
               echo '<p class="empty">No recommended products found.</p>';
            }
         } else {
            echo '<p class="empty">No similar users found.</p>';
         }
      } else {
         echo '<p class="empty">Add items to wishlist or cart to get recommendations!</p>';
      }
   ?>
   </div>
</section>




<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>